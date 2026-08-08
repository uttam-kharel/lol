<?php

namespace App\Services;

use App\Models\Finding;
use App\Models\LabOrder;
use App\Models\Patient;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Bridges the LIS with the public lab-reports portal.
 *
 *  - syncPatient():      creates/updates the patient's portal account (user_name +
 *                        password) when a patient is registered in the LIS.
 *  - renderPdf():        renders a verified LabOrder into a PDF (the portal stores
 *                        PDFs and converts them to images for patient viewing).
 *  - pushVerifiedReport(): sends the verified order to the portal's /api/report so
 *                        the patient can see their results on the public site.
 *
 * All calls are fire-and-forget safe: failures are logged and reported back in the
 * returned array instead of throwing, so the LIS workflow never breaks.
 */
class PortalSyncService
{
    /** Last connection error, used when every candidate URL is unreachable. */
    private string $lastError = '';

    /** Base URL that actually answered the last request (for building links). */
    private string $lastBaseUrl = '';

    private function baseUrl(): string
    {
        return rtrim((string) config('services.lab_report.base_url', ''), '/');
    }

    private function token(): string
    {
        return (string) config('services.lab_report.api_token', '');
    }

    public function isConfigured(): bool
    {
        // Requires an explicit base URL (or explicit fallback) — an unconfigured
        // install must not silently start hitting docker-internal addresses.
        return $this->token() !== ''
            && ($this->baseUrl() !== '' || rtrim((string) config('services.lab_report.fallback_url', ''), '/') !== '');
    }

    /**
     * Base URLs tried in order when talking to the public portal. The
     * configured URL always wins; the side-by-side fallbacks (host.docker.
     * internal + the Docker bridge gateways) keep sync working when the LIS
     * and the portal run on the same machine, even if the configured LAN IP
     * has gone stale. The fallbacks are only added when something is
     * explicitly configured, so a bare install stays "not configured".
     */
    private function candidateBaseUrls(): array
    {
        $candidates = [];
        $primary = $this->baseUrl();
        if ($primary !== '') {
            $candidates[] = $primary;
        }
        $explicitFallback = rtrim((string) config('services.lab_report.fallback_url', ''), '/');
        if ($explicitFallback !== '') {
            $candidates[] = $explicitFallback;
        }

        if ($candidates !== []) {
            foreach ([
                'http://host.docker.internal:8000',
                'http://172.18.0.1:8000',
                'http://172.17.0.1:8000',
            ] as $fb) {
                if (!in_array($fb, $candidates, true)) {
                    $candidates[] = $fb;
                }
            }
        }

        return $candidates;
    }

    private function lastError(): string
    {
        return $this->lastError !== '' ? $this->lastError : 'portal unreachable';
    }

    /**
     * Send a request to the portal. Tries every candidate base URL and returns
     * the first actual response (any HTTP status means the portal was reached).
     * Only connection-level failures fall through to the next candidate.
     * Fallback attempts get a short timeout so a hanging primary can never
     * stall a synchronous registration save for long. Returns null when every
     * candidate is unreachable.
     */
    private function requestToPortal(string $method, string $path, array $payload = [], int $timeout = 15): ?\Illuminate\Http\Client\Response
    {
        $this->lastError = '';
        $this->lastBaseUrl = '';

        foreach ($this->candidateBaseUrls() as $index => $base) {
            // The primary gets the full timeout; fallbacks get at most 5s so
            // the whole chain can never block for more than ~15s.
            $attemptTimeout = $index === 0 ? $timeout : min($timeout, 5);
            try {
                $request = Http::timeout($attemptTimeout)->withHeaders(['token' => $this->token()]);
                $response = $method === 'GET'
                    ? $request->get($base.'/'.$path)
                    : $request->post($base.'/'.$path, $payload);
                $this->lastBaseUrl = $base;
                return $response;
            } catch (\Throwable $e) {
                $this->lastError = $e->getMessage();
            }
        }
        return null;
    }

    /** Base URL that answered the most recent request (for public links). */
    private function answeredBaseUrl(): string
    {
        return $this->lastBaseUrl !== '' ? $this->lastBaseUrl : $this->baseUrl();
    }

    // -----------------------------------------------------------------------
    // Patient account sync
    // -----------------------------------------------------------------------

    /**
     * Ensure a portal account exists for the patient and return the plaintext
     * credentials that were generated ('' if the account already existed).
     */
    public function ensurePortalAccount(Patient $patient): array
    {
        if (!empty($patient->portal_username) && !empty($patient->portal_password)) {
            return ['created' => false, 'username' => $patient->portal_username, 'password' => ''];
        }

        $username = $this->generateUsername($patient);
        $password = Str::password(8, symbols: false);
        $patient->update([
            'portal_username' => $username,
            'portal_password' => bcrypt($password),
        ]);

        return ['created' => true, 'username' => $username, 'password' => $password];
    }

    /**
     * Ensure the patient has a portal account and return the plaintext
     * credentials that are currently valid on the portal. Because the stored
     * password is a bcrypt hash, a fresh password is generated (and synced) any
     * time a plaintext copy is needed — e.g. printing the login on a bill so the
     * patient can view their report online. The printed slip is therefore always
     * a working credential pair.
     */
    public function credentialsForPrint(Patient $patient): array
    {
        if (empty($patient->portal_username) || empty($patient->portal_password)) {
            $generated = $this->ensurePortalAccount($patient);
            $password  = $generated['password'];
        } else {
            $password = Str::password(8, symbols: false);
            $patient->update(['portal_password' => bcrypt($password)]);
        }

        $this->syncPatient($patient, $password);

        return ['username' => $patient->portal_username, 'password' => $password];
    }

    /**
     * Push the patient's account (and, when just created, its password) to the
     * portal so the patient can log in on the public site.
     */
    public function syncPatient(Patient $patient, string $password = ''): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Portal not configured.'];
        }

        if (empty($patient->portal_username)) {
            $this->ensurePortalAccount($patient);
        }

        $response = $this->requestToPortal('POST', 'api/patient', [
            'user_name' => $patient->portal_username,
            'name' => $patient->name,
            'email' => $patient->email,
            'mobile' => $patient->phone,
            'password' => $password !== '' ? $password : null,
        ]);

        if ($response === null) {
            Log::warning('Portal patient sync error: '.$this->lastError());
            return ['success' => false, 'message' => 'Portal sync error: '.$this->lastError()];
        }

        if ($response->successful()) {
            $patient->update(['portal_synced_at' => now()]);
            return ['success' => true, 'message' => 'Patient portal account synced.'];
        }

        Log::warning('Portal patient sync failed', ['status' => $response->status(), 'body' => $response->body()]);
        return ['success' => false, 'message' => 'Portal sync failed (HTTP '.$response->status().').'];
    }

    // -----------------------------------------------------------------------
    // Report PDF + push
    // -----------------------------------------------------------------------

    /**
     * Render a verified LabOrder to a PDF (A4).
     */
    public function renderPdf(LabOrder $order): string
    {
        $data = $this->reportData($order);

        $dompdf = new Dompdf($this->pdfOptions());
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml(view('pdf.lab-report', $data)->render());
        $this->registerPoppins($dompdf);
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * dompdf options: widen the chroot so our self-hosted fonts can be read,
     * and keep the parsed-font cache inside storage instead of vendor.
     */
    private function pdfOptions(): \Dompdf\Options
    {
        $fontDir = storage_path('fonts/dompdf');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0775, true);
        }

        $options = new \Dompdf\Options();
        $options->setChroot([resource_path('fonts/poppins/ttf'), public_path()]);
        $options->setFontDir($fontDir);

        return $options;
    }

    /**
     * Register the self-hosted Poppins TTFs so the PDF report uses the same
     * typeface as the rest of the application.
     */
    private function registerPoppins(\Dompdf\Dompdf $dompdf): void
    {
        $dir = resource_path('fonts/poppins/ttf');
        $metrics = $dompdf->getFontMetrics();

        $faces = [
            ['weight' => 'normal', 'file' => 'Poppins-Regular.ttf'],
            ['weight' => 'bold',   'file' => 'Poppins-Bold.ttf'],
        ];
        foreach ($faces as $face) {
            $metrics->registerFont(
                ['family' => 'Poppins', 'weight' => $face['weight'], 'style' => 'normal'],
                $dir.'/'.$face['file']
            );
        }
    }

    /**
     * Send the verified report to the portal so the patient can view it online.
     */
    public function pushVerifiedReport(LabOrder $order): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Portal not configured.'];
        }

        $patient = $order->patient;
        if (!$patient) {
            return ['success' => false, 'message' => 'Lab order has no patient.'];
        }

        try {
            // Legacy patients (registered before portal credentials existed) get an
            // account auto-created here so the report attaches to a real login.
            // Also, if the account was never confirmed synced (registration-time
            // sync failed), regenerate the password and re-sync so the portal
            // account never ends up with the default '123456' fallback.
            $password = '';
            if (empty($patient->portal_username) || empty($patient->portal_synced_at)) {
                $generated = $this->ensurePortalAccount($patient);
                if ($generated['created'] || empty($patient->portal_synced_at)) {
                    $password = $generated['password'] ?: \Illuminate\Support\Str::password(8, symbols: false);
                    $patient->update(['portal_password' => bcrypt($password)]);
                }
                $this->syncPatient($patient, $password);
            }

            $pdf = $this->renderPdf($order);

            $response = $this->requestToPortal('POST', 'api/report', [
                'hospital_no' => (string) $patient->id,   // numeric identity (portal requirement)
                'user_name' => $patient->portal_username, // keep same account for login
                'name' => $patient->name,
                'email' => $patient->email,
                'bill_no' => $order->bill_no,
                'bill_date' => optional($order->bill_date)->format('Y-m-d'),
                'lab_no' => $order->lab_no,
                'report' => base64_encode($pdf),
                'password' => $password !== '' ? $password : null,
                'sms' => config('services.lab_report.sms', 'N'),
            ], 60);

            if ($response === null) {
                Log::warning('Portal report push error: '.$this->lastError());
                return ['success' => false, 'message' => 'Portal push error: '.$this->lastError()];
            }

            if ($response->successful()) {
                $order->update(['portal_pushed_at' => now()]);

                // A regenerated password was just delivered to the portal — mark the
                // account as synced so the password is not rotated again on the next push.
                if ($password !== '') {
                    $patient->update(['portal_synced_at' => now()]);
                }

                $message = 'Report published to patient portal.';
                if ($password !== '') {
                    $message .= ' New portal password: '.$password;
                }
                return ['success' => true, 'message' => $message];
            }

            Log::warning('Portal report push failed', ['status' => $response->status(), 'body' => $response->body()]);
            return ['success' => false, 'message' => 'Portal push failed (HTTP '.$response->status().').'];
        } catch (\Throwable $e) {
            Log::warning('Portal report push error: '.$e->getMessage());
            return ['success' => false, 'message' => 'Portal push error: '.$e->getMessage()];
        }
    }

    /**
     * Fetch a published report back from the portal (by lab number) so staff can
     * view exactly what the patient sees on the public site. The portal returns
     * the stored PDF as base64 plus report metadata.
     */
    public function fetchReport(string $labNo, ?string $hospitalNo = null): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'Portal not configured.'];
        }

        try {
            $path = 'api/report/'.urlencode($labNo);
            if ($hospitalNo !== null && $hospitalNo !== '') {
                $path .= '?hospital_no='.urlencode($hospitalNo);
            }

            $response = $this->requestToPortal('GET', $path);

            if ($response === null) {
                Log::warning('Portal report fetch error: '.$this->lastError());
                return ['success' => false, 'message' => 'Portal fetch error: '.$this->lastError()];
            }

            if ($response->successful()) {
                $data = $response->json();

                return [
                    'success' => true,
                    'report' => [
                        'lab_no' => $data['lab_no'] ?? $labNo,
                        'hospital_no' => $data['hospital_no'] ?? null,
                        'name' => $data['name'] ?? '',
                        'bill_no' => $data['bill_no'] ?? null,
                        'bill_date' => $data['bill_date'] ?? null,
                        'published_at' => $data['published_at'] ?? null,
                        'pdf_base64' => $data['pdf_base64'] ?? null,
                        'public_url' => isset($data['public_url']) ? $this->answeredBaseUrl().$data['public_url'] : null,
                    ],
                ];
            }

            if ($response->status() === 404) {
                return ['success' => false, 'message' => 'Report is not published on the portal yet.'];
            }

            Log::warning('Portal report fetch failed', ['status' => $response->status(), 'body' => $response->body()]);
            return ['success' => false, 'message' => 'Portal fetch failed (HTTP '.$response->status().').'];
        } catch (\Throwable $e) {
            Log::warning('Portal report fetch error: '.$e->getMessage());
            return ['success' => false, 'message' => 'Portal fetch error: '.$e->getMessage()];
        }
    }

    // -----------------------------------------------------------------------
    // Shared report data (used by both the preview modal and the PDF)
    // -----------------------------------------------------------------------

    public function reportData(LabOrder $order): array
    {
        $patient = $order->patient;

        $collectedBy = null;
        $enteredBy = null;
        $groups = [];

        foreach ($order->samples as $sample) {
            if (!$collectedBy && $sample->collectedBy) {
                $collectedBy = $sample->collectedBy->name;
            }

            $deptName = $sample->test->department->name ?? 'MISC';
            if (!isset($groups[$deptName])) {
                $groups[$deptName] = [];
            }

            $findingsMap = $sample->findings->keyBy('test_parameter_id');
            foreach ($sample->test->parameters as $param) {
                $finding = $findingsMap->get($param->id);
                if ($finding && $finding->enteredBy) {
                    $enteredBy = $finding->enteredBy->name;
                }
                $groups[$deptName][] = [
                    'test_name' => $sample->test->name,
                    'param_name' => $param->name,
                    'is_header' => $param->is_header,
                    'result' => $finding ? $finding->result_value : '',
                    'unit' => $param->unit ?? '-',
                    'ref' => $finding?->display_range ?? $param->reference_range ?? '-',
                    'flag' => $finding?->flag ?? null,
                ];
            }
        }

        // Clinical algorithm output for the report footer (risk + outcome)
        $insights = app(\App\Services\ClinicalInsightsService::class);
        $risk = $insights->riskIndex($patient);

        return [
            'patientName' => strtoupper($patient->name ?? 'Unknown'),
            'ageGender' => ($patient->age ?? '-').'Y / '.substr($patient->gender ?? '-', 0, 1),
            'uhid' => $patient->uhid ?? '-',
            'referredBy' => $order->referred_by ?: 'Dr. Self',
            'labNo' => $order->lab_no,
            'billNo' => $order->bill_no ?? '-',
            'collectedDate' => $order->created_at ? $order->created_at->format('d M Y h:i A') : '-',
            'reportedDate' => date('d M Y h:i A'),
            'patientType' => $order->patient_type ?: 'O.P.D.',
            'groups' => $groups,
            'reportedBy' => $enteredBy ?: ($collectedBy ?: 'Medical Lab Technician'),
            'verifiedBy' => auth()->check() ? auth()->user()->name : ($enteredBy ?? 'System Verified'),
            'riskLevel' => $risk['level'] ?? 'No Data',
            'riskScore' => $risk['score'] ?? 0,
            'outcomeText' => $insights->outcomeText($patient),
        ];
    }

    /**
     * Build the inline-HTML version of the results (used by the preview modal).
     */
    public function reportGroupsHtml(array $groups): string
    {
        $html = '';

        foreach ($groups as $deptName => $params) {
            $html .= "<div class='results-title'>".htmlspecialchars($deptName)."</div>";
            $html .= "<table class='results-table'><thead><tr><th>Test</th><th>Result</th><th>Units</th><th>Reference Range</th></tr></thead><tbody>";

            $currentTest = null;
            foreach ($params as $p) {
                if ($currentTest !== $p['test_name']) {
                    $currentTest = $p['test_name'];
                    $html .= "<tr><td colspan='4'><b>".htmlspecialchars($currentTest)."</b></td></tr>";
                }
                if ($p['is_header']) {
                    $html .= "<tr><td colspan='4'><i>".htmlspecialchars($p['param_name'])."</i></td></tr>";
                } else {
                    $html .= "<tr><td style='padding-left: 15px;'>".htmlspecialchars($p['param_name'])."</td><td>".htmlspecialchars($p['result'])."</td><td>".htmlspecialchars($p['unit'])."</td><td>".htmlspecialchars($p['ref'])."</td></tr>";
                }
            }
            $html .= "</tbody></table>";
        }

        return $html;
    }

    // -----------------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------------

    public function generateUsername(Patient $patient): string
    {
        if ($patient->phone) {
            // Keep digits only so the username also works as a numeric login id.
            $digits = preg_replace('/\D/', '', $patient->phone);
            if ($digits !== '') {
                return $digits;
            }
        }
        return 'P'.$patient->id;
    }
}
