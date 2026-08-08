<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
class BillingController extends Controller
{
    /**
     * Billing module dashboard: today's revenue stats, payment split and a
     * day-wise bill list (defaults to today, switchable with ?day=today or
     * ?day=all) with a print action per bill.
     */
    public function dashboard(Request $request)
    {
        $today = now()->startOfDay();

        // Selected scope: ?day=today (default) → today's numbers, ?day=all →
        // all-time numbers. Every stat + the method split follows this so the
        // Today / All toggle actually changes what the dashboard shows.
        $day = (string) $request->query('day', 'today');

        // ── Today's scope ──────────────────────────────────────────────────
        $todayBills   = LabOrder::whereRaw('COALESCE(bill_date, created_at) >= ?', [$today])->count();
        $todayRevenue = (float) LabOrder::whereRaw('COALESCE(bill_date, created_at) >= ?', [$today])
            ->where('payment_status', 'Paid')->sum('paid_amount');
        $todayBilled  = (float) LabOrder::with('samples.test')
            ->whereRaw('COALESCE(bill_date, created_at) >= ?', [$today])
            ->get()
            ->sum(fn ($o) => $o->amount);
        $pendingToday = LabOrder::whereRaw('COALESCE(bill_date, created_at) >= ?', [$today])
            ->whereNotIn('payment_status', ['Paid', 'Refunded'])->count();
        $todaySplit   = LabOrder::whereRaw('COALESCE(bill_date, created_at) >= ?', [$today])
            ->where('payment_status', 'Paid')
            ->whereNotNull('payment_method')
            ->where('payment_method', '!=', 'eSewa')
            ->selectRaw('payment_method, COUNT(*) as c, SUM(paid_amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('c')
            ->get();

        // ── All-time scope ─────────────────────────────────────────────────
        $totalBills   = LabOrder::count();
        $totalRevenue = (float) LabOrder::where('payment_status', 'Paid')->sum('paid_amount');
        $totalBilled  = (float) LabOrder::with('samples.test')->get()->sum(fn ($o) => $o->amount);
        $pendingAll   = LabOrder::whereNotIn('payment_status', ['Paid', 'Refunded'])->count();
        $totalSplit   = LabOrder::where('payment_status', 'Paid')
            ->whereNotNull('payment_method')
            ->where('payment_method', '!=', 'eSewa')
            ->selectRaw('payment_method, COUNT(*) as c, SUM(paid_amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('c')
            ->get();

        // Stats shown to the user follow the selected day.
        $isToday = $day === 'today';
        $bills      = $isToday ? $todayBills : $totalBills;
        $revenue    = $isToday ? $todayRevenue : $totalRevenue;
        $billed     = $isToday ? $todayBilled : $totalBilled;
        $pending    = $isToday ? $pendingToday : $pendingAll;
        $methodSplit = $isToday ? $todaySplit : $totalSplit;

        $q = trim((string) $request->query('q', ''));
        // Day-wise list: ?day=today (default) shows today's bills (based on
        // the billing date — falls back to creation date for bills still
        // awaiting a bill date); ?day=all shows everything.
        $orders = LabOrder::with(['patient', 'samples.test'])
            ->when($day === 'today', fn ($query) => $query
                ->whereRaw('COALESCE(bill_date, created_at) >= ?', [$today]))
            ->when($q !== '', fn ($query) => $query->where(function ($b) use ($q) {
                $like = '%' . strtolower($q) . '%';
                $b->whereRaw('LOWER(lab_no) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(bill_no) LIKE ?', [$like])
                  ->orWhereHas('patient', fn ($p) => $p->whereRaw('LOWER(name) LIKE ?', [$like]));
            }))
            ->latest('created_at')
            ->take(100)
            ->get();

        return view('modules.billing.dashboard', [
            'module'        => 'billing',
            'moduleConfig'  => \App\Models\Module::find('billing'),
            'todayBills'    => $bills,
            'todayRevenue'  => $revenue,
            'todayBilled'   => $billed,
            'totalBills'    => $totalBills,
            'totalRevenue'  => $totalRevenue,
            'totalBilled'   => $totalBilled,
            'pendingBills'  => $pending,
            'methodSplit'   => $methodSplit,
            'orders'        => $orders,
            'q'             => $q,
            'day'           => $day,
        ]);
    }

    #[OA\Get(
        path: '/billing/{labOrder}/print',
        summary: 'Print Bill',
        description: 'Generates and returns a printable HTML view of a lab order\'s bill/invoice. Includes patient information, ordered tests, and billing details.',
        tags: ['Billing'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labOrder', in: 'path', required: true, description: 'The Lab Order ID', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'HTML view of the printed bill')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function print(LabOrder $labOrder)
    {
        $total = $labOrder->amount;

        // Portal login printed on the bill so the patient can view their report
        // online. A plaintext copy is generated (and synced) here because the
        // stored password is a bcrypt hash.
        $portal = [];
        if ($labOrder->patient) {
            try {
                $portal = app(\App\Services\PortalSyncService::class)->credentialsForPrint($labOrder->patient);
            } catch (\Throwable $e) {
                // Non-blocking: the bill still prints without the portal login.
            }
        }

        return view('billing.print', compact('labOrder', 'total', 'portal'));
    }

    /**
     * Gateway callback (Khalti return URL / IME Pay success URL). Verifies the
     * payment and marks the order paid when the provider confirms it.
     */
    public function paymentCallback(Request $request, LabOrder $labOrder, string $method)
    {
        $service = app(PaymentService::class);

        // IME Pay returns with ?RefId= / ?TokenId= / ?TransactionId=. The
        // order already holds the initiate-time TokenId, so the callback MUST
        // carry the gateway's TransactionId — otherwise a refresh or a forged
        // GET to this public route would mark an unpaid order as Paid.
        if ($method === 'IME Pay') {
            $txn = $request->query('TransactionId');
            if (!$txn) {
                return $this->statusView($labOrder, $method, false, 'IME Pay did not return a transaction id — payment not confirmed.');
            }
            // The gateway echoes our RefId (= bill no); a mismatch means the
            // callback is for a different order — reject it.
            $refId = $request->query('RefId');
            if ($refId && $refId !== $labOrder->bill_no) {
                return $this->statusView($labOrder, $method, false, 'IME Pay callback does not match this bill — payment not confirmed.');
            }
            $labOrder->update(['payment_ref' => $txn]);
        }

        $result = $service->verify($labOrder, $method);

        return $this->statusView($labOrder, $method, $result['paid'] ?? false, $result['message'] ?? '');
    }

    private function statusView(LabOrder $labOrder, string $method, bool $success, string $message)
    {
        return view('billing.payment-status', [
            'labOrder' => $labOrder,
            'method' => $method,
            'success' => $success,
            'message' => $message,
        ]);
    }

    public function paymentFailure(Request $request, LabOrder $labOrder, string $method)
    {
        $labOrder->update(['payment_status' => 'Failed']);

        return view('billing.payment-status', [
            'labOrder' => $labOrder,
            'method' => $method,
            'success' => false,
            'message' => 'Payment was not completed. You can retry from the billing screen.',
        ]);
    }
}
