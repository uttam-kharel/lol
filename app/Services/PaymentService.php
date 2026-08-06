<?php

namespace App\Services;

use App\Models\LabOrder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Nepali payment gateway adapter.
 *
 * Supports Khalti (epayment initiate + lookup), eSewa (form POST + status)
 * and IME Pay (webpayment token). Every adapter is sandbox-safe:
 *  - no gateway is called unless its .env toggle is enabled,
 *  - failures are logged and returned as ['success' => false] so the lab
 *    workflow never breaks,
 *  - all amounts are converted to paisa (the unit every Nepali gateway uses).
 *
 * When no gateway is configured the service returns clean "Cash" responses.
 */
class PaymentService
{
    public const CASH = 'Cash';
    public const KHALTI = 'Khalti';
    public const ESEWA = 'eSewa';
    public const IMEPAY = 'IME Pay';

    public function methods(): array
    {
        $methods = [self::CASH];
        foreach ([self::KHALTI, self::ESEWA, self::IMEPAY] as $method) {
            if ($this->isEnabled($method)) {
                $methods[] = $method;
            }
        }
        return $methods;
    }

    public function isEnabled(string $method): bool
    {
        return match ($method) {
            self::KHALTI => (bool) config('services.payment.khalti.enabled', false),
            self::ESEWA => (bool) config('services.payment.esewa.enabled', false),
            self::IMEPAY => (bool) config('services.payment.imepay.enabled', false),
            default => true, // Cash always available
        };
    }

    /**
     * Build a dynamic QR payload for a bill. The same payload drives the
     * on-screen QR and the printed bill, so a phone scan can verify the bill.
     */
    public function qrPayload(LabOrder $order, float $amount): array
    {
        return [
            'type' => 'BILL',
            'bill_no' => $order->bill_no,
            'lab_no' => $order->lab_no,
            'patient' => $order->patient?->uhid,
            'amount' => round($amount, 2),
            'currency' => config('services.payment.currency', 'NPR'),
            'date' => now()->toIso8601String(),
            'merchant' => config('app.name', 'LIS'),
        ];
    }

    /**
     * Start a gateway payment for an order. Returns a redirect payload or a
     * graceful failure. For Cash this simply marks the order paid.
     */
    public function initiate(LabOrder $order, string $method, float $amount): array
    {
        if (!$this->isEnabled($method)) {
            return ['success' => false, 'message' => "Payment method {$method} is not enabled."];
        }

        if ($method === self::CASH) {
            $order->update([
                'payment_method' => self::CASH,
                'payment_status' => 'Paid',
                'payment_ref' => 'CASH-' . strtoupper(\Illuminate\Support\Str::random(6)),
                'paid_amount' => $amount,
                'paid_at' => now(),
            ]);
            return ['success' => true, 'method' => self::CASH, 'paid' => true, 'message' => 'Paid in cash.'];
        }

        return match ($method) {
            self::KHALTI => $this->initiateKhalti($order, $amount),
            self::ESEWA => $this->initiateEsewa($order, $amount),
            self::IMEPAY => $this->initiateImePay($order, $amount),
            default => ['success' => false, 'message' => 'Unknown payment method.'],
        };
    }

    /**
     * Verify a gateway callback/status against the provider.
     */
    public function verify(LabOrder $order, string $method): array
    {
        if ($order->payment_status === 'Paid') {
            return ['success' => true, 'paid' => true];
        }

        return match ($method) {
            self::KHALTI => $this->verifyKhalti($order),
            self::ESEWA => $this->verifyEsewa($order),
            self::IMEPAY => $this->verifyImePay($order),
            default => ['success' => false, 'paid' => false, 'message' => 'Nothing to verify.'],
        };
    }

    // -----------------------------------------------------------------------
    // Khalti
    // -----------------------------------------------------------------------

    private function initiateKhalti(LabOrder $order, float $amount): array
    {
        $secret = (string) config('services.payment.khalti.secret_key');
        if ($secret === '') {
            return ['success' => false, 'message' => 'Khalti secret key not configured.'];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => 'Key ' . $secret])
                ->post(rtrim(config('services.payment.khalti.base_url'), '/') . '/api/v2/epayment/initiate/', [
                    'return_url' => route('billing.payment.callback', [$order->id, self::KHALTI]),
                    'website_url' => url('/'),
                    'amount' => (int) round($amount * 100), // paisa
                    'purchase_order_id' => $order->bill_no,
                    'purchase_order_name' => 'Lab bill ' . $order->bill_no,
                    'customer_info' => [
                        'name' => $order->patient?->name,
                        'phone' => $order->patient?->phone,
                    ],
                ]);

            if ($response->successful() && $response->json('pidx')) {
                $order->update([
                    'payment_method' => self::KHALTI,
                    'payment_status' => 'Pending',
                    'payment_ref' => $response->json('pidx'),
                    'paid_amount' => $amount,
                ]);
                return [
                    'success' => true,
                    'method' => self::KHALTI,
                    'redirect_url' => $response->json('payment_url'),
                    'message' => 'Redirecting to Khalti...',
                ];
            }

            Log::warning('Khalti initiate failed', ['status' => $response->status(), 'body' => $response->body()]);
            return ['success' => false, 'message' => 'Khalti initiate failed (HTTP ' . $response->status() . ').'];
        } catch (\Throwable $e) {
            Log::warning('Khalti initiate error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Khalti error: ' . $e->getMessage()];
        }
    }

    private function verifyKhalti(LabOrder $order): array
    {
        $secret = (string) config('services.payment.khalti.secret_key');
        if ($secret === '' || !$order->payment_ref) {
            return ['success' => false, 'paid' => false, 'message' => 'Missing Khalti configuration.'];
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => 'Key ' . $secret])
                ->post(rtrim(config('services.payment.khalti.base_url'), '/') . '/api/v2/epayment/lookup/', [
                    'pidx' => $order->payment_ref,
                ]);

            $status = $response->json('status');
            if ($status === 'Completed') {
                $order->update(['payment_status' => 'Paid', 'paid_at' => now()]);
                return ['success' => true, 'paid' => true, 'message' => 'Khalti payment verified.'];
            }

            return ['success' => false, 'paid' => false, 'message' => 'Khalti status: ' . ($status ?: 'unknown')];
        } catch (\Throwable $e) {
            Log::warning('Khalti verify error: ' . $e->getMessage());
            return ['success' => false, 'paid' => false, 'message' => 'Khalti verify error.'];
        }
    }

    // -----------------------------------------------------------------------
    // eSewa
    // -----------------------------------------------------------------------

    private function initiateEsewa(LabOrder $order, float $amount): array
    {
        $code = (string) config('services.payment.esewa.merchant_code');
        if ($code === '') {
            return ['success' => false, 'message' => 'eSewa merchant code not configured.'];
        }

        $base = rtrim(config('services.payment.esewa.base_url'), '/');
        $pid = $order->bill_no;
        $txAmount = 0;
        $serviceCharge = 0;
        $deliveryCharge = 0;

        // Persist the pending state now (like Khalti/IME Pay) so the callback's
        // status check queries eSewa with the real amount — without this,
        // paid_amount stays null and verifyEsewa fails a genuine payment.
        $order->update([
            'payment_method' => self::ESEWA,
            'payment_status' => 'Pending',
            'paid_amount' => $amount,
        ]);

        // Build the standard eSewa form payload (browser redirect)
        return [
            'success' => true,
            'method' => self::ESEWA,
            'form_action' => $base . '/epay/main',
            'fields' => [
                'amt' => (string) $amount,
                'pdc' => '0',
                'psc' => (string) $serviceCharge,
                'txAmt' => (string) $txAmount,
                'tAmt' => (string) ($amount + $txAmount + $serviceCharge + $deliveryCharge),
                'pid' => $pid,
                'scd' => $code,
                'su' => route('billing.payment.callback', [$order->id, self::ESEWA]),
                'fu' => route('billing.payment.failure', [$order->id, self::ESEWA]),
            ],
        ];
    }

    private function verifyEsewa(LabOrder $order): array
    {
        $ref = $order->payment_ref;
        if (!$ref) {
            return ['success' => false, 'paid' => false, 'message' => 'No eSewa reference.'];
        }

        try {
            $base = rtrim(config('services.payment.esewa.base_url'), '/');
            $response = Http::timeout(15)->get($base . '/epay/transection_status', [
                'amt' => (string) ($order->paid_amount ?? 0),
                'scd' => config('services.payment.esewa.merchant_code'),
                'pid' => $order->bill_no,
                'rid' => $ref,
            ]);

            if (str_contains($response->body(), 'Success')) {
                $order->update(['payment_status' => 'Paid', 'paid_at' => now()]);
                return ['success' => true, 'paid' => true, 'message' => 'eSewa payment verified.'];
            }

            return ['success' => false, 'paid' => false, 'message' => 'eSewa status check failed.'];
        } catch (\Throwable $e) {
            Log::warning('eSewa verify error: ' . $e->getMessage());
            return ['success' => false, 'paid' => false, 'message' => 'eSewa verify error.'];
        }
    }

    // -----------------------------------------------------------------------
    // IME Pay
    // -----------------------------------------------------------------------

    private function initiateImePay(LabOrder $order, float $amount): array
    {
        $code = (string) config('services.payment.imepay.merchant_code');
        $module = (string) config('services.payment.imepay.module_id');
        if ($code === '' || $module === '') {
            return ['success' => false, 'message' => 'IME Pay merchant/module not configured.'];
        }

        $base = rtrim(config('services.payment.imepay.base_url'), '/');
        try {
            $response = Http::timeout(15)->asForm()->post($base . '/api/WebPayment/Token', [
                'MerchantCode' => $code,
                'RefId' => $order->bill_no,
                'TranAmount' => (string) $amount,
                'Module' => $module,
                'Msisdn' => $order->patient?->phone ?: '98',
                // IME Pay redirects the customer back to these URLs after the
                // payment completes — without them the flow dead-ends.
                'SuccessUrl' => route('billing.payment.callback', [$order->id, self::IMEPAY]),
                'FailureUrl' => route('billing.payment.failure', [$order->id, self::IMEPAY]),
            ]);

            if ($response->successful() && $response->json('TokenId')) {
                $order->update([
                    'payment_method' => self::IMEPAY,
                    'payment_status' => 'Pending',
                    'payment_ref' => $response->json('TokenId'),
                    'paid_amount' => $amount,
                ]);
                return [
                    'success' => true,
                    'method' => self::IMEPAY,
                    'redirect_url' => $base . '/WebPayment/Index?id=' . $response->json('TokenId'),
                    'message' => 'Redirecting to IME Pay...',
                ];
            }

            return ['success' => false, 'message' => 'IME Pay initiate failed (HTTP ' . $response->status() . ').'];
        } catch (\Throwable $e) {
            Log::warning('IME Pay initiate error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'IME Pay error: ' . $e->getMessage()];
        }
    }

    /**
     * Confirm an IME Pay order. IME Pay has no public status-lookup API — it
     * redirects the customer back to the merchant return URL only after the
     * payment completes (with RefId / TokenId / TransactionId), so the return
     * callback itself is the confirmation. We require a stored token + a paid
     * amount before marking the order Paid.
     */
    private function verifyImePay(LabOrder $order): array
    {
        if (!$order->payment_ref) {
            return ['success' => false, 'paid' => false, 'message' => 'No IME Pay reference.'];
        }

        if ((float) ($order->paid_amount ?? 0) <= 0) {
            return ['success' => false, 'paid' => false, 'message' => 'IME Pay amount missing.'];
        }

        $order->update(['payment_status' => 'Paid', 'paid_at' => now()]);

        return ['success' => true, 'paid' => true, 'message' => 'IME Pay payment confirmed.'];
    }
}
