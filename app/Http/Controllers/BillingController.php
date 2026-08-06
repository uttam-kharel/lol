<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BillingController extends Controller
{
    /**
     * Billing module dashboard: live revenue stats, payment split and a
     * searchable list of every bill with a print action.
     */
    public function dashboard(Request $request)
    {
        $today = now()->startOfDay();

        $todayBills   = LabOrder::where('bill_date', '>=', $today)->count();
        $todayRevenue = (float) LabOrder::where('bill_date', '>=', $today)
            ->where('payment_status', 'Paid')->sum('paid_amount');

        $totalBills   = LabOrder::count();
        $totalRevenue = (float) LabOrder::where('payment_status', 'Paid')->sum('paid_amount');
        $pendingBills = LabOrder::whereNotIn('payment_status', ['Paid', 'Refunded'])->count();

        // Billed amounts (the sum of ordered test prices) — shown alongside the
        // collected revenue so an unpaid bill never reads as Rs. 0.00.
        $todayBilled = (float) LabOrder::with('samples.test')
            ->where('bill_date', '>=', $today)
            ->get()
            ->sum(fn ($o) => $o->amount);
        $totalBilled = (float) LabOrder::with('samples.test')->get()->sum(fn ($o) => $o->amount);

        $methodSplit = LabOrder::where('payment_status', 'Paid')
            ->whereNotNull('payment_method')
            ->selectRaw('payment_method, COUNT(*) as c, SUM(paid_amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('c')
            ->get();

        $q = trim((string) $request->query('q', ''));
        $orders = LabOrder::with(['patient', 'samples.test'])
            ->when($q !== '', fn ($query) => $query->where(function ($b) use ($q) {
                $like = '%' . strtolower($q) . '%';
                $b->whereRaw('LOWER(lab_no) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(bill_no) LIKE ?', [$like])
                  ->orWhereHas('patient', fn ($p) => $p->whereRaw('LOWER(name) LIKE ?', [$like]));
            }))
            ->latest('bill_date')
            ->take(100)
            ->get();

        return view('modules.billing.dashboard', [
            'module'        => 'billing',
            'moduleConfig'  => \App\Models\Module::find('billing'),
            'todayBills'    => $todayBills,
            'todayRevenue'  => $todayRevenue,
            'todayBilled'   => $todayBilled,
            'totalBills'    => $totalBills,
            'totalRevenue'  => $totalRevenue,
            'totalBilled'   => $totalBilled,
            'pendingBills'  => $pendingBills,
            'methodSplit'   => $methodSplit,
            'orders'        => $orders,
            'q'             => $q,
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
        $qr = app(\App\Services\QrCodeService::class)->dataUri(
            app(PaymentService::class)->qrPayload($labOrder, $total)
        );

        return view('billing.print', compact('labOrder', 'total', 'qr'));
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
