<?php

namespace Tests\Feature;

use App\Models\LabOrder;
use App\Models\Patient;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    use RefreshDatabase;

    private function patient(): Patient
    {
        return Patient::create([
            'uhid' => 'UHID' . rand(1000, 9999),
            'name' => 'Payment Patient',
            'age' => '30',
            'gender' => 'M',
            'phone' => '9841000000',
        ]);
    }

    private function order(): LabOrder
    {
        return LabOrder::create([
            'lab_no' => 'L' . rand(10000000, 99999999),
            'patient_id' => $this->patient()->id,
            'bill_no' => 'BL-' . rand(10000, 99999),
            'bill_date' => now(),
            'payment_method' => 'Cash',
            'payment_status' => 'Pending',
        ]);
    }

    public function test_cash_is_always_available(): void
    {
        $methods = app(PaymentService::class)->methods();
        $this->assertContains('Cash', $methods);
    }

    public function test_khalti_initiate_redirects_and_persists_pidx(): void
    {
        config([
            'services.payment.khalti.enabled' => true,
            'services.payment.khalti.secret_key' => 'test-secret',
        ]);

        Http::fake(['*' => Http::response([
            'pidx' => 'PIDX123',
            'payment_url' => 'https://khalti.com/pay/PIDX123',
        ], 200)]);

        $order = $this->order();
        $result = app(PaymentService::class)->initiate($order, PaymentService::KHALTI, 500);

        $this->assertTrue($result['success']);
        $this->assertSame('https://khalti.com/pay/PIDX123', $result['redirect_url']);
        $this->assertSame('Pending', $order->fresh()->payment_status);
        $this->assertSame('PIDX123', $order->fresh()->payment_ref);
    }

    public function test_imepay_initiate_passes_callback_urls(): void
    {
        config([
            'services.payment.imepay.enabled' => true,
            'services.payment.imepay.merchant_code' => 'IMETEST',
            'services.payment.imepay.module_id' => 'MOD1',
        ]);

        Http::fake(['*api/WebPayment/Token*' => Http::response(['TokenId' => 'TOK-ABC'])]);

        $order = $this->order();
        $result = app(PaymentService::class)->initiate($order, PaymentService::IMEPAY, 500);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('TOK-ABC', $result['redirect_url']);
        $this->assertSame('TOK-ABC', $order->fresh()->payment_ref);

        // The Token request must carry both return URLs so the customer is
        // redirected back after payment instead of dead-ending.
        Http::assertSent(function ($request) use ($order) {
            return str_contains($request->url(), 'api/WebPayment/Token')
                && $request['MerchantCode'] === 'IMETEST'
                && $request['RefId'] === $order->bill_no
                && str_contains($request['SuccessUrl'], 'payment/callback')
                && str_contains($request['FailureUrl'], 'payment/failure');
        });
    }

    public function test_imepay_verify_confirms_payment(): void
    {
        $order = $this->order();
        $order->update([
            'payment_method' => 'IME Pay',
            'payment_status' => 'Pending',
            'payment_ref' => 'TOKEN123',
            'paid_amount' => 500,
        ]);

        $result = app(PaymentService::class)->verify($order, PaymentService::IMEPAY);

        $this->assertTrue($result['paid']);
        $this->assertSame('Paid', $order->fresh()->payment_status);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    public function test_imepay_verify_requires_reference(): void
    {
        $order = $this->order();
        $order->update(['payment_method' => 'IME Pay', 'payment_status' => 'Pending']);

        $result = app(PaymentService::class)->verify($order, PaymentService::IMEPAY);

        $this->assertFalse($result['paid']);
        $this->assertSame('Pending', $order->fresh()->payment_status);
    }

    public function test_disabled_gateway_is_rejected_gracefully(): void
    {
        $order = $this->order();

        $result = app(PaymentService::class)->initiate($order, PaymentService::IMEPAY, 500);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('not enabled', $result['message']);
    }

    public function test_imepay_callback_without_transaction_id_does_not_mark_paid(): void
    {
        $order = $this->order();
        $order->update([
            'payment_method' => 'IME Pay',
            'payment_status' => 'Pending',
            'payment_ref' => 'TOKEN-FROM-INITIATE',
            'paid_amount' => 500,
        ]);

        // Bare GET (refresh / forgery) with no gateway TransactionId.
        $this->get(route('billing.payment.callback', [$order->id, 'IME Pay']))
            ->assertOk();

        $this->assertSame('Pending', $order->fresh()->payment_status);
        $this->assertSame('TOKEN-FROM-INITIATE', $order->fresh()->payment_ref);

        // A genuine callback carrying the TransactionId confirms the payment.
        $this->get(route('billing.payment.callback', [$order->id, 'IME Pay']) . '?TransactionId=TRX-999&RefId=' . $order->bill_no)
            ->assertOk();

        $this->assertSame('Paid', $order->fresh()->payment_status);
        $this->assertSame('TRX-999', $order->fresh()->payment_ref);
    }

}
