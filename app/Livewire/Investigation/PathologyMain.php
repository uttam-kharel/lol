<?php

namespace App\Livewire\Investigation;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Finding;
use App\Models\Test;
use App\Models\TestDepartment;
use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

class PathologyMain extends Component
{
    use WithPagination;

    public string $activeTab = 'Patient List';
    public array $activePills = ['All'];
    public string $searchQuery = '';
    
    // Filters
    public string $fromDate = '';
    public string $toDate = '';
    public int $dateRangeDays = 0;
    public string $patientFrom = 'All'; // All, OP, IP, ER
    public string $searchTerm = '';
    public string $department = '';
    public string $testName = '';
    public string $scheme = '';
    public string $referredBy = '';
    public int $perPage = 15;

    public array $tabs = [
        'Patient List',
        'Sample Collection',
        'Findings Entry',
        'Verification',
        'Dispatch',
    ];

    public array $pillMap = [
        'Patient List'     => ['All', 'Pending', 'Collected', 'Findings Entered', 'Verified', 'Dispatched'],
        'Sample Collection'=> ['All', 'Pending', 'Collected'],
        'Findings Entry'   => ['All', 'Collected', 'Entered'],
        'Verification'     => ['All', 'Entered', 'Verified'],
        'Dispatch'         => ['All', 'Pending', 'Dispatched', 'Hold'],
    ];

    public function mount()
    {
        $this->fromDate = date('Y-m-d');
        $this->toDate   = date('Y-m-d');
        $this->dateRangeDays = 0;
    }

    // Called by the Search button (via Alpine $wire.call)
    public function search()
    {
        // Properties (fromDate, toDate, dateRangeDays) are already set by Alpine
        // via $wire.set() before this is called. Narrowing the date range can
        // leave the current page beyond the new result set, so jump back to 1.
        $this->resetPage();
    }

    public function clearFilters()
    {
        $today = date('Y-m-d');
        $this->fromDate      = $today;
        $this->toDate        = $today;
        $this->dateRangeDays = 0;
        $this->patientFrom   = 'All';
        $this->searchTerm    = '';
        $this->department    = '';
        $this->testName      = '';
        $this->scheme        = '';
        $this->referredBy    = '';
        $this->activePills   = ['All'];
        $this->resetPage();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->activePills = ['All'];
        $this->resetPage();
    }

    #[On('refreshPathologyTable')]
    public function refreshTable()
    {
        // $this->dispatch('refresh'); or just re-render is triggered automatically.
    }

    public function updatedSearchTerm() { $this->resetPage(); }
    public function updatedDepartment()  { $this->resetPage(); }
    public function updatedTestName()    { $this->resetPage(); }
    public function updatedScheme()      { $this->resetPage(); }
    public function updatedReferredBy()  { $this->resetPage(); }
    public function updatedPatientFrom() { $this->resetPage(); }
    public function updatedPerPage()     { $this->resetPage(); }

    public function togglePill($pill)
    {
        if ($pill === 'All') {
            $this->activePills = ['All'];
        } else {
            // Remove 'All' if it exists
            $this->activePills = array_filter($this->activePills, fn($p) => $p !== 'All');
            
            if (in_array($pill, $this->activePills)) {
                $this->activePills = array_filter($this->activePills, fn($p) => $p !== $pill);
                if (empty($this->activePills)) {
                    $this->activePills = ['All'];
                }
            } else {
                $this->activePills[] = $pill;
            }
        }
        $this->activePills = array_values($this->activePills); // Re-index array for Livewire
        $this->resetPage();
    }

    /**
     * Base order query with every active filter applied (dates, patient from,
     * free text, department, test, scheme, referred by). Shared by the table
     * and the status counts so pills always reflect the current filter set.
     */
    private function baseOrderQuery()
    {
        $query = LabOrder::with(['patient', 'samples.test', 'samples.findings', 'samples.verifications', 'dispatches'])
            ->orderBy('bill_date', 'desc');

        // Apply date range filter
        if (!empty($this->fromDate)) {
            $query->whereDate('bill_date', '>=', $this->fromDate);
        }
        if (!empty($this->toDate)) {
            $query->whereDate('bill_date', '<=', $this->toDate);
        }

        if ($this->patientFrom !== 'All') {
            $query->where('patient_from', $this->patientFrom);
        }

        if (!empty($this->searchTerm)) {
            $query->where(function($q) {
                 $q->where('lab_no', 'like', '%' . $this->searchTerm . '%')
                   ->orWhere('bill_no', 'like', '%' . $this->searchTerm . '%')
                   ->orWhereHas('patient', function($q2) {
                       $q2->where('uhid', 'like', '%' . $this->searchTerm . '%')
                          ->orWhere('name', 'like', '%' . $this->searchTerm . '%');
                   });
            });
        }

        if (!empty($this->department)) {
            $query->whereHas('samples.test', function($q) {
                $q->where('department_id', $this->department);
            });
        }

        if (!empty($this->testName)) {
            $query->whereHas('samples', function($q) {
                $q->where('test_id', $this->testName);
            });
        }

        if (!empty($this->scheme)) {
            $query->whereHas('patient', function($q) {
                $q->where('scheme', $this->scheme);
            });
        }

        if (!empty($this->referredBy)) {
            $query->where('referred_by', $this->referredBy);
        }

        return $query;
    }

    /**
     * Compute the workflow status of an order from its samples/dispatches.
     */
    private function orderStatus($o): string
    {
        $totalSamples = $o->samples->count();
        $collectedSamples = $o->samples->where('status', 'Collected')->count();
        $hasFindings = $o->samples->filter(function($s) {
            return $s->findings->count() > 0 || $s->status === 'Finding Entered' || $s->status === 'Verified';
        })->isNotEmpty();
        $isVerified = $o->samples->every(fn($s) => $s->status === 'Verified' || $s->status === 'Dispatched');
        $hasDispatches = $o->dispatches->count() > 0 || $o->samples->where('status', 'Dispatched')->isNotEmpty();

        $status = 'Pending';
        if ($totalSamples > 0 && $collectedSamples === $totalSamples) {
            $status = 'Sample Collected';
        }
        if ($hasFindings) {
            $status = 'Finding Entered';
        }
        if ($isVerified) {
            $status = 'Verified';
        }
        if ($hasDispatches) {
            $status = 'Dispatched';
        }
        return $status;
    }

    public function getPatientsProperty()
    {
        $orders = $this->baseOrderQuery()->get();
        $patients = collect();

        foreach ($orders as $o) {
            $tests = $o->samples->map(function($s) { return $s->test->name ?? 'Unknown'; })->toArray();
            $status = $this->orderStatus($o);
            
            $patients->push([
                'labNo' => $o->lab_no,
                'uhid' => $o->patient->uhid ?? '',
                'billNo' => $o->bill_no,
                'billDate' => $o->bill_date ? $o->bill_date->format('Y-m-d H:i:s') : '',
                'name' => $o->patient->name ?? '',
                'age' => $o->patient->age ?? '',
                'gender' => $o->patient->gender ?? '',
                'referredBy' => $o->referred_by,
                'patientFrom' => $o->patient_from,
                'barcode' => substr($o->lab_no, 1),
                'investigations' => $tests,
                'status' => $status,
                // Add exact match statuses for filtering
                '_isPending' => $status === 'Pending',
                '_isCollected' => $status === 'Sample Collected',
                '_isFound' => $status === 'Finding Entered',
                '_isVerified' => $status === 'Verified',
                '_isDispatched' => $status === 'Dispatched',
            ]);
        }

        // Apply Pill Filtering
        if (in_array('All', $this->activePills)) {
            if ($this->activeTab === 'Sample Collection') {
                $patients = $patients->filter(fn($p) => $p['_isPending'] || $p['_isCollected']);
            } elseif ($this->activeTab === 'Findings Entry') {
                $patients = $patients->filter(fn($p) => $p['_isCollected'] || $p['_isFound']);
            } elseif ($this->activeTab === 'Verification') {
                $patients = $patients->filter(fn($p) => $p['_isFound'] || $p['_isVerified']);
            } elseif ($this->activeTab === 'Dispatch') {
                $patients = $patients->filter(fn($p) => $p['_isVerified'] || $p['_isDispatched']);
            }
        } else {
            $patients = $patients->filter(function($p) {
                foreach ($this->activePills as $pill) {
                    if ($pill === 'Pending' && $this->activeTab === 'Dispatch') {
                        if ($p['_isVerified']) return true;
                        continue;
                    }
                    if ($pill === 'Pending' && $p['_isPending']) return true;
                    if ($pill === 'Collected' && $p['_isCollected']) return true;
                    if ($pill === 'Findings Entered' && $p['_isFound']) return true;
                    if ($pill === 'Entered' && $p['_isFound']) return true; // Mapping 'Entered' pill to '_isFound'
                    if (str_starts_with($pill, 'Verified') && $p['_isVerified']) return true;
                    if ($pill === 'Dispatched' && $p['_isDispatched']) return true;
                }
                return false;
            });
        }

        $patients = $patients->values();

        // Real pagination over the (already filtered) result set
        $total = $patients->count();
        $page = max(1, (int) $this->getPage());
        $perPage = max(1, (int) $this->perPage);
        $items = $patients->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => request()->url(),
        ]);
    }

    public function getCountsProperty()
    {
        $orders = $this->baseOrderQuery()->get();
        
        $pending = 0;
        $collected = 0;
        $findings = 0;
        $verified = 0;
        $dispatched = 0;
        $all = $orders->count();
        
        foreach ($orders as $o) {
            $status = $this->orderStatus($o);
            
            if ($status === 'Dispatched') {
                $dispatched++;
            } elseif ($status === 'Verified') {
                $verified++;
            } elseif ($status === 'Finding Entered') {
                $findings++;
            } elseif ($status === 'Sample Collected') {
                $collected++;
            } else {
                $pending++;
            }
        }
        
        $counts = [
            'All'             => $all,
            'Pending'         => $pending,
            'Collected'       => $collected,
            'Findings Entered'=> $findings,
            'Verified'        => $verified,
            'Dispatched'      => $dispatched,
            'Partial'         => 0,
            'Hold'            => Sample::where('status', 'Hold')->count(),
            'Entered'         => Finding::whereNotNull('entered_at')->count(),
            'Partial Entry'   => 0,
            'Re-test'         => 0,
            'Rejected'        => Sample::where('status', 'Rejected')->count(),
        ];

        if ($this->activeTab === 'Sample Collection') {
            $counts['All'] = $counts['Pending'] + $counts['Collected'];
        } elseif ($this->activeTab === 'Findings Entry') {
            $counts['All'] = $counts['Collected'] + $counts['Findings Entered'];
            $counts['Entered'] = $counts['Findings Entered'];
        } elseif ($this->activeTab === 'Verification') {
            $counts['All'] = $counts['Findings Entered'] + $counts['Verified'];
            $counts['Entered'] = $counts['Findings Entered'];
        } elseif ($this->activeTab === 'Dispatch') {
            $counts['All'] = $counts['Verified'] + $counts['Dispatched'];
            $counts['Pending'] = $counts['Verified'];
        }

        return $counts;
    }

    public function render()
    {
        return view('livewire.investigation.pathology-main', [
            'patients' => $this->patients,
            'counts' => $this->counts,
            'currentPills' => $this->pillMap[$this->activeTab] ?? ['All'],
            'departments' => TestDepartment::orderBy('name')->pluck('name', 'id'),
            'tests' => Test::orderBy('name')->pluck('name', 'id'),
            'schemes' => Patient::whereNotNull('scheme')->where('scheme', '!=', '')
                ->distinct()->orderBy('scheme')->pluck('scheme'),
            'referredBys' => LabOrder::whereNotNull('referred_by')->where('referred_by', '!=', '')
                ->distinct()->orderBy('referred_by')->pluck('referred_by'),
        ]);
    }
}
