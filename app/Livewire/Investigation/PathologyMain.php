<?php

namespace App\Livewire\Investigation;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\LabOrder;
use App\Models\Sample;
use App\Models\Finding;
use App\Models\Verification;
use App\Models\Dispatch;
use Illuminate\Support\Facades\DB;

class PathologyMain extends Component
{
    public string $activeTab = 'Patient List';
    public array $activePills = ['All'];
    public string $searchQuery = '';
    
    // Filters
    public string $fromDate = '';
    public string $toDate = '';
    public int $dateRangeDays = 0;
    public string $patientFrom = 'All'; // All, OP, IP, ER
    public string $searchTerm = '';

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
        // via $wire.set() before this is called. Just re-render.
    }

    public function clearFilters()
    {
        $today = date('Y-m-d');
        $this->fromDate      = $today;
        $this->toDate        = $today;
        $this->dateRangeDays = 0;
        $this->patientFrom   = 'All';
        $this->searchTerm    = '';
        $this->activePills   = ['All'];
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->activePills = ['All'];
    }

    #[On('refreshPathologyTable')]
    public function refreshTable()
    {
        // $this->dispatch('refresh'); or just re-render is triggered automatically.
    }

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
    }

    public function getPatientsProperty()
    {
        // Fetch raw order data - in a real large app we'd paginate
        $query = LabOrder::with(['patient', 'samples.test', 'samples.findings', 'samples.verifications', 'dispatches'])
            ->orderBy('created_at', 'desc');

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
                   ->orWhereHas('patient', function($q2) {
                       $q2->where('uhid', 'like', '%' . $this->searchTerm . '%')
                          ->orWhere('name', 'like', '%' . $this->searchTerm . '%');
                   });
            });
        }

        $orders = $query->take(50)->get();
        $patients = collect();

        foreach ($orders as $o) {
            $tests = $o->samples->map(function($s) { return $s->test->name ?? 'Unknown'; })->toArray();
            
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
            
            // Map our calculated internal status to the Pill wording if needed,
            // but for now we will just use it to display in the table.
            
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
                // If any of the active pills matches the patient's state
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

        return $patients->values()->toArray();
    }

    public function getCountsProperty()
    {
        // Counts filtered by the same date range
        $baseQuery = LabOrder::with(['samples.findings']);

        if (!empty($this->fromDate)) {
            $baseQuery->whereDate('bill_date', '>=', $this->fromDate);
        }
        if (!empty($this->toDate)) {
            $baseQuery->whereDate('bill_date', '<=', $this->toDate);
        }

        if ($this->patientFrom !== 'All') {
            $baseQuery->where('patient_from', $this->patientFrom);
        }

        $orders = $baseQuery->get();
        
        $pending = 0;
        $collected = 0;
        $findings = 0;
        $verified = 0;
        $dispatched = 0;
        $all = $orders->count();
        
        foreach ($orders as $o) {
            $totalSamples = $o->samples->count();
            $collectedSamples = $o->samples->where('status', 'Collected')->count();
            $hasFindings = $o->samples->filter(function($s) { 
                return $s->findings->count() > 0 || $s->status === 'Finding Entered' || $s->status === 'Verified'; 
            })->isNotEmpty();
            $isVerified = $o->samples->every(fn($s) => $s->status === 'Verified' || $s->status === 'Dispatched');
            $hasDispatches = $o->dispatches->count() > 0 || $o->samples->where('status', 'Dispatched')->isNotEmpty();
            
            if ($hasDispatches) {
                $dispatched++;
            } elseif ($isVerified) {
                $verified++;
            } elseif ($hasFindings) {
                $findings++;
            } elseif ($totalSamples > 0 && $collectedSamples === $totalSamples) {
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
            // Sample Collected items + Findings Entered items
            $counts['All'] = $counts['Collected'] + $counts['Findings Entered'];
            // Also need to return 'Entered' count for the pill badge if it differs from 'Findings Entered'
            $counts['Entered'] = $counts['Findings Entered'];
        } elseif ($this->activeTab === 'Verification') {
            // Finding Entered items + Verified items
            $counts['All'] = $counts['Findings Entered'] + $counts['Verified'];
            $counts['Entered'] = $counts['Findings Entered'];
        } elseif ($this->activeTab === 'Dispatch') {
            // Verified items + Dispatched items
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
        ]);
    }
}
