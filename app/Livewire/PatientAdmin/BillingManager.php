<?php

namespace App\Livewire\PatientAdmin;

use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use App\Models\Test;
use App\Services\PaymentService;
use App\Services\QrCodeService;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Counter-style billing: shows ALL patients (searchable) with a quick Bill
 * action, test selection with live price totals, a Nepali payment gateway
 * (Cash / Khalti / eSewa / IME Pay) and a dynamic QR for the printed bill.
 */
class BillingManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $dateFilter = '';
    public int $perPage = 12;

    // Billing modal state
    public $showBilling = false;
    public $billingPatientId = null;
    public $selectedTests = [];
    public $paymentMethod = 'Cash';
    public $referredBy = 'Self';
    public $patientFromType = 'OP';
    public $specimenType = 'Blood';
    public $billingTotal = 0;
    public $qrDataUri = null;
    public $gatewayResult = null;

    protected $queryString = ['search' => ['except' => '']];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openBilling($patientId)
    {
        $this->billingPatientId = $patientId;
        $this->selectedTests = [];
        $this->billingTotal = 0;
        $this->paymentMethod = config('services.payment.default_method', 'Cash');
        $this->qrDataUri = null;
        $this->gatewayResult = null;
        $this->showBilling = true;
    }

    public function closeBilling()
    {
        $this->showBilling = false;
        $this->billingPatientId = null;
        $this->selectedTests = [];
    }

    public function toggleTest($testId)
    {
        if (in_array($testId, $this->selectedTests)) {
            $this->selectedTests = array_diff($this->selectedTests, [$testId]);
        } else {
            $this->selectedTests[] = $testId;
        }
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->billingTotal = 0;
        foreach (Test::all() as $test) {
            if (in_array($test->id, $this->selectedTests)) {
                $this->billingTotal += $test->default_price ?? 0;
            }
        }
    }

    public function updatedPaymentMethod()
    {
        $this->qrDataUri = null;
        $this->gatewayResult = null;
    }

    /**
     * Create the lab order + samples, then either pay in cash (mark paid +
     * show QR) or hand off to the selected gateway.
     */
    public function saveBill()
    {
        $this->validate([
            'billingPatientId' => 'required',
            'selectedTests' => 'required|array|min:1',
            'paymentMethod' => 'required|string',
        ], [
            'selectedTests.required' => 'Select at least one test.',
        ]);

        $patient = Patient::findOrFail($this->billingPatientId);
        $payment = app(PaymentService::class);

        // 1. Persist the order + samples in a short transaction (no HTTP inside).
        $order = null;
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $labNo = app(\App\Services\LabNumberService::class)->next('lab_order');
            $nextId = (LabOrder::max('id') ?? 1000) + 1;
            $billNo = 'BL-' . (10000 + $nextId);

            $order = LabOrder::create([
                'lab_no' => $labNo,
                'patient_id' => $patient->id,
                'bill_no' => $billNo,
                'bill_date' => now(),
                'referred_by' => $this->referredBy ?: 'Self',
                'patient_type' => $this->patientFromType ?: 'OP',
                'patient_from' => $this->patientFromType ?: 'OP',
                'payment_method' => $this->paymentMethod,
                'payment_status' => 'Pending',
            ]);

            foreach ($this->selectedTests as $testId) {
                Sample::create([
                    'lab_order_id' => $order->id,
                    'test_id' => $testId,
                    'specimen_type' => $this->specimenType ?: 'Blood',
                    'status' => 'Pending',
                ]);
            }

            \Illuminate\Support\Facades\DB::commit();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $this->dispatch('show-toast', type: 'error', message: 'Billing failed: ' . $e->getMessage());
            return;
        }

        // 2. AFTER commit: run the gateway handshake (HTTP), build the QR.
        $order->load('samples.test');
        $total = $order->samples->sum(fn ($s) => $s->test->default_price ?? 0);

        $result = $payment->initiate($order, $this->paymentMethod, $total);
        $this->gatewayResult = $result;
        $this->qrDataUri = app(QrCodeService::class)->dataUri($payment->qrPayload($order, $total));

        $this->dispatch('print-bill', url: route('billing.print', $order->id));
        $this->dispatch('billing-created', order: $order->lab_no);
    }

    public function render()
    {
        $query = Patient::query()
            ->withCount('labOrders')
            ->when($this->search, fn ($q) => $q
                ->where('name', 'ilike', '%' . $this->search . '%')
                ->orWhere('uhid', 'ilike', '%' . $this->search . '%')
                ->orWhere('phone', 'ilike', '%' . $this->search . '%'))
            ->orderBy('id', 'desc');

        $patients = $query->paginate($this->perPage);

        $tests = Test::with('department')->orderBy('name')->get();

        $billingPatient = $this->billingPatientId ? Patient::find($this->billingPatientId) : null;

        return view('livewire.patient-admin.billing-manager', [
            'patients' => $patients,
            'tests' => $tests,
            'billingPatient' => $billingPatient,
            'paymentMethods' => app(PaymentService::class)->methods(),
            'stats' => [
                'todayBills' => LabOrder::whereDate('created_at', today())->count(),
                'todayRevenue' => LabOrder::whereDate('created_at', today())->sum('paid_amount'),
                'pending' => LabOrder::where('payment_status', 'Pending')->count(),
                'totalPatients' => Patient::count(),
            ],
        ]);
    }
}
