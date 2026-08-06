<?php

namespace App\Livewire\PatientAdmin;

use App\Models\Patient;
use App\Models\Test;
use App\Models\LabOrder;
use App\Models\Sample;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PatientManager extends Component
{
    use WithPagination;

    public $search = '';
    public $mode = 'list';
    public $patientId = null;
    public $uhid = '';
    public $title = 'Mr.';
    public $firstName = '';
    public $lastName = '';
    public $isTG = false;
    public $patientName = ''; // Calculated or combined
    public $age = '';
    public $gender = 'M';
    public $phone = '';
    public $email = '';
    public $address = '';
    public $dobBS = '';
    public $dobAD = '';
    public $isRealDOB = true;
    public $maritalStatus = '';
    
    // Address Fields
    public $country = 'NEPAL';
    public $state = '';
    public $district = '';
    public $municipality = '';
    public $wardNo = '';
    
    // Relative Info
    public $relativeName = '';
    public $relativeRelation = '';
    public $relativeContact = '';
    public $isMLC = false;
    public $mlcType = '';
    
    // Scheme
    public $scheme = '';
    public $opdCharge = 0;

    // Patient Portal Credentials
    public $portalUsername = '';
    public $portalPassword = '';
    public $showPortalCredentials = false;
    public $portalSyncMessage = '';
    public $portalSyncSuccess = false;
    
    // Billing / Lab Order Fields
    public $availableTests = [];
    public $selectedTests = [];
    
    public $isEditing = false;
    public $showBillingModal = false;
    public int $perPage = 50;
    public $registrationFee = 300;
    public $billingTotal = 0;
    public $netPayable = 0;
    public $billingPatient = null;
    
    // UI Select Lists
    public $departments = ['General Medicine', 'Emergency', 'Laboratory', 'Radiology', 'Pediatrics', 'ENT', 'Eye', 'Dental'];
    public $doctors = ['Dr. Sujan Sharma', 'Dr. Reeta KC', 'Dr. Ramesh Thapa', 'Dr. Anita Gupta', 'Dr. Sunil Mahato'];
    public $titles = ['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.', 'Baby'];
    public $maritalStatuses = ['Single', 'Married', 'Divorced', 'Widowed'];
    public $relations = ['Father', 'Mother', 'Husband', 'Wife', 'Son', 'Daughter', 'Brother', 'Sister', 'Uncle', 'Aunt', 'Grandfather', 'Grandmother', 'Guardian'];
    
    // Billing Metadata
    public $referredBy = 'Self';
    public $patientFromType = 'OP';
    public $specimenType = 'Blood';

    // Filters (Matching Screenshot)
    public $fromDate = '';
    public $toDate = '';
    public $identifierNo = '';
    public $memberNo = '';
    public $filterScheme = '';
    public $department = '';
    public $days = 7;
    public $activeTab = 'All';
    public $showFilters = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'fromDate' => ['except' => ''],
        'toDate' => ['except' => ''],
        'activeTab' => ['except' => 'All'],
    ];

    public function mount($mode = 'list')
    {
        $this->mode = $mode;
        $this->availableTests = Test::all()->toArray();
        if ($this->mode === 'new') {
            $this->createNew();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function createNew()
    {
        $this->resetFields();
        $this->mode = 'new';
        $this->isEditing = false;
        
        // More persistent UHID generation
        $nextId = (Patient::max('id') ?? 1000) + 1;
        $this->uhid = 'UHID' . date('ym') . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        
        $this->calculateNetPayable();
    }

    public function calculateNetPayable()
    {
        $this->netPayable = $this->registrationFee + $this->opdCharge;
    }

    public function updatedScheme($value)
    {
        if ($value === 'INS') {
            $this->registrationFee = 0;
            $this->opdCharge = 0;
        } elseif ($value === 'GOVT') {
            $this->registrationFee = 100;
            $this->opdCharge = 50;
        } else {
            $this->registrationFee = 300;
            $this->opdCharge = 200;
        }
        $this->calculateNetPayable();
    }

    public function updatedRegistrationFee()
    {
        $this->calculateNetPayable();
    }

    public function updatedOpdCharge()
    {
        $this->calculateNetPayable();
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        $this->resetFields();
        $this->patientId = $patient->id;
        $this->uhid = $patient->uhid;
        $this->title = $patient->title;
        $this->firstName = $patient->first_name;
        $this->lastName = $patient->last_name;
        $this->patientName = $patient->name;
        $this->age = $patient->age;
        $this->phone = $patient->phone;
        $this->email = $patient->email;
        $this->gender = $patient->gender;
        $this->address = $patient->address;
        $this->country = $patient->country;
        $this->state = $patient->state;
        $this->district = $patient->district;
        $this->municipality = $patient->municipality;
        $this->wardNo = $patient->ward_no;
        $this->relativeName = $patient->relative_name;
        $this->relativeRelation = $patient->relative_relation;
        $this->relativeContact = $patient->relative_contact;
        $this->isMLC = $patient->is_mlc;
        $this->mlcType = $patient->mlc_type;
        $this->isTG = $patient->is_tg;
        $this->dobBS = $patient->dob_bs;
        $this->scheme = $patient->scheme;
        $this->opdCharge = $patient->opd_charge;
        $this->portalUsername = $patient->portal_username ?? '';
        $this->portalPassword = ''; // never expose the stored hash
        
        $this->isEditing = true;
        $this->mode = 'new';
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
        $allTests = Test::all();
        foreach ($allTests as $test) {
            if (in_array($test->id, $this->selectedTests)) {
                $this->billingTotal += $test->default_price ?? 0;
            }
        }
    }

    public function openBilling($patientId)
    {
        $this->billingPatient = Patient::findOrFail($patientId);
        $this->selectedTests = [];
        $this->billingTotal = 0;
        $this->showBillingModal = true;
    }

    public function saveBilling()
    {
        if (count($this->selectedTests) === 0) {
            $this->dispatch('show-toast', type: 'error', message: 'Select at least one test to bill.');
            return;
        }

        DB::beginTransaction();
        try {
            // Auto-generate lab number from sequence definition
            $labNo = app(\App\Services\LabNumberService::class)->next('lab_order');
            $nextId = (LabOrder::max('id') ?? 1000) + 1;
            $billNo = 'BL-' . (10000 + $nextId);
            
            $labOrder = LabOrder::create([
                'lab_no' => $labNo,
                'patient_id' => $this->billingPatient->id,
                'bill_no' => $billNo,
                'bill_date' => Carbon::now(),
                'referred_by' => $this->referredBy ?? 'Self',
                'patient_type' => $this->patientFromType ?? 'OP',
                'patient_from' => $this->patientFromType ?? 'OP',
            ]);

            foreach ($this->selectedTests as $testId) {
                Sample::create([
                    'lab_order_id' => $labOrder->id,
                    'test_id' => $testId,
                    'specimen_type' => $this->specimenType ?? 'Blood',
                    'status' => 'Pending',
                ]);
            }
            
            DB::commit();
            
            $this->dispatch('show-toast', type: 'success', message: "Billing complete! Lab Order {$labNo} created.");
            $this->dispatch('print-bill', url: route('billing.print', $labOrder->id));
            
            $this->showBillingModal = false;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('show-toast', type: 'error', message: "Database Error: " . $e->getMessage());
        }
    }

    public function save()
    {
        $this->patientName = ($this->title . ' ' . $this->firstName . ' ' . $this->lastName);

        $rules = [
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'age' => 'required|string|max:10',
            'gender' => 'required|in:M,F,O',
            'phone' => 'nullable|string|max:20',
        ];

        $this->validate($rules);

        if (!$this->isEditing && empty($this->uhid)) {
            $nextId = (Patient::max('id') ?? 1000) + 1;
            $this->uhid = 'UHID' . date('ym') . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        }

        $portalCreds = null; // [username, password, success, message] shown after save
        $patient = null;

        DB::beginTransaction();
        try {
            $data = [
                'uhid' => $this->uhid,
                'title' => $this->title,
                'first_name' => $this->firstName,
                'last_name' => $this->lastName,
                'name' => trim($this->title . ' ' . $this->firstName . ' ' . $this->lastName),
                'age' => $this->age,
                'gender' => $this->gender,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'country' => $this->country,
                'state' => $this->state,
                'district' => $this->district,
                'municipality' => $this->municipality,
                'ward_no' => $this->wardNo,
                'relative_name' => $this->relativeName,
                'relative_relation' => $this->relativeRelation,
                'relative_contact' => $this->relativeContact,
                'scheme' => $this->scheme,
                'dob_bs' => $this->dobBS,
                'is_tg' => $this->isTG,
                'is_mlc' => $this->isMLC,
                'mlc_type' => $this->mlcType,
                'opd_charge' => $this->opdCharge,
            ];

            if ($this->isEditing) {
                $patient = Patient::findOrFail($this->patientId);
                $patient->update($data);
                session()->flash('message', "Patient {$this->uhid} updated successfully.");
            } else {
                $data['uhid'] = $this->uhid;
                $patient = Patient::create($data);
                
                // Keep the initial billing feature for convenience if tests were selected
                if (count($this->selectedTests) > 0) {
                    $labNo = app(\App\Services\LabNumberService::class)->next('lab_order');
                    $nextId = (LabOrder::max('id') ?? 1000) + 1;
                    $billNo = 'BL-' . (10000 + $nextId);
                    
                    $labOrder = LabOrder::create([
                        'lab_no' => $labNo,
                        'patient_id' => $patient->id,
                        'bill_no' => $billNo,
                        'bill_date' => Carbon::now(),
                        'referred_by' => 'Self',
                        'patient_type' => 'OP',
                        'patient_from' => 'OP',
                    ]);

                    foreach ($this->selectedTests as $testId) {
                        Sample::create([
                            'lab_order_id' => $labOrder->id,
                            'test_id' => $testId,
                            'specimen_type' => 'Blood',
                            'status' => 'Pending',
                        ]);
                    }
                    
                    $this->dispatch('print-bill', url: route('billing.print', $labOrder->id));
                }
                
                $this->dispatch('show-toast', type: 'success', message: "New patient {$this->uhid} registered successfully.");
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $patient = null;
            $this->dispatch('show-toast', type: 'error', message: "Database Error: " . $e->getMessage());
        }

        // Portal sync happens AFTER the DB transaction commits — never hold a DB
        // transaction open across an HTTP call.
        if ($patient) {
            $this->savePortalCredentials($patient, !$this->isEditing);

            // Capture the portal credentials before resetFields() wipes component state
            if ($this->showPortalCredentials) {
                $portalCreds = [
                    'username' => $this->portalUsername,
                    'password' => $this->portalPassword,
                    'success' => $this->portalSyncSuccess,
                    'message' => $this->portalSyncMessage,
                    'patientName' => $this->patientName,
                ];
            }
        }

        $this->resetFields();
        $this->mode = 'list';

        // Restore the credentials modal so the fresh login/password are visible to staff
        if ($portalCreds) {
            $this->portalUsername = $portalCreds['username'];
            $this->portalPassword = $portalCreds['password'];
            $this->portalSyncSuccess = $portalCreds['success'];
            $this->portalSyncMessage = $portalCreds['message'];
            $this->patientName = $portalCreds['patientName'] ?? $this->patientName;
            $this->showPortalCredentials = true;
        }
    }

    public function delete($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();
        session()->flash('message', 'Patient deleted successfully.');
    }

    /**
     * Generate (or keep) portal credentials and sync the patient account to the
     * public report site. Non-blocking: failures surface as a toast, never as an
     * exception that aborts patient registration.
     */
    private function savePortalCredentials(Patient $patient, bool $isNew = false): void
    {
        $service = app(\App\Services\PortalSyncService::class);

        // New patients (or patients without an account yet) get a generated login.
        if ($isNew || empty($patient->portal_username)) {
            if (trim((string) $this->portalUsername) !== '') {
                // Honor a staff-typed username; generate a password if none typed.
                if (empty($this->portalPassword)) {
                    $this->portalPassword = \Illuminate\Support\Str::password(8, symbols: false);
                }
            } elseif (!empty($this->portalPassword)) {
                // Staff typed only a password — generate a username, keep the typed password.
                $this->portalUsername = $service->generateUsername($patient);
            } else {
                $generated = $service->ensurePortalAccount($patient);
                $this->portalUsername = $generated['username'];
                $this->portalPassword = $generated['password'];
            }
        }

        // A non-empty password OR a changed username means credentials changed
        // (typed on edit, just generated, or regenerated via the Regen button).
        $usernameChanged = trim((string) $this->portalUsername) !== '' && $this->portalUsername !== $patient->portal_username;
        if (!empty($this->portalPassword) || $usernameChanged) {
            $patient->update([
                'portal_username' => $this->portalUsername ?: $patient->portal_username,
                'portal_password' => !empty($this->portalPassword) ? bcrypt($this->portalPassword) : $patient->portal_password,
            ]);

            $result = $service->syncPatient($patient, $this->portalPassword);
            $this->portalSyncSuccess = $result['success'];
            $this->portalSyncMessage = $result['message'];
            $this->showPortalCredentials = true;

            if (!$result['success']) {
                $this->dispatch('show-toast', type: 'warning', message: 'Patient saved, but portal sync failed: ' . $result['message']);
            }
        }
    }

    /**
     * Explicitly regenerate the portal password (keeps the same username).
     */
    public function regeneratePortalPassword()
    {
        if (empty($this->patientId)) {
            $this->dispatch('show-toast', type: 'warning', message: 'Save the patient first before regenerating the portal password.');
            return;
        }

        $patient = Patient::findOrFail($this->patientId);
        $service = app(\App\Services\PortalSyncService::class);

        $newPassword = \Illuminate\Support\Str::password(8, symbols: false);
        $this->portalUsername = $patient->portal_username ?: $service->ensurePortalAccount($patient)['username'];
        $this->portalPassword = $newPassword;

        $this->savePortalCredentials($patient);
        $this->dispatch('show-toast', type: $this->portalSyncSuccess ? 'success' : 'warning', message: $this->portalSyncMessage);
    }

    public function closePortalCredentials()
    {
        $this->showPortalCredentials = false;
        $this->portalPassword = '';
    }

    public function resetFields()
    {
        $this->patientId = null;
        $this->uhid = '';
        $this->title = 'Mr.';
        $this->firstName = '';
        $this->lastName = '';
        $this->patientName = '';
        $this->age = '';
        $this->phone = '';
        $this->email = '';
        $this->gender = 'M';
        $this->address = '';
        $this->dobBS = '';
        $this->dobAD = '';
        $this->isRealDOB = true;
        $this->maritalStatus = '';
        $this->country = 'NEPAL';
        $this->state = '';
        $this->district = '';
        $this->municipality = '';
        $this->wardNo = '';
        $this->relativeName = '';
        $this->relativeRelation = '';
        $this->relativeContact = '';
        $this->isMLC = false;
        $this->mlcType = '';
        $this->isTG = false;
        $this->scheme = '';
        $this->opdCharge = 0;
        $this->portalUsername = '';
        $this->portalPassword = '';
        $this->showPortalCredentials = false;
        $this->portalSyncMessage = '';
        $this->portalSyncSuccess = false;
        $this->selectedTests = [];
        $this->isEditing = false;
    }

    public function closeBilling()
    {
        $this->showBillingModal = false;
        $this->billingPatient = null;
        $this->selectedTests = [];
        $this->billingTotal = 0;
    }

    public function render()
    {
        $query = Patient::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'ilike', '%' . $this->search . '%')
                      ->orWhere('uhid', 'ilike', '%' . $this->search . '%')
                      ->orWhere('phone', 'ilike', '%' . $this->search . '%');
            })
            ->when($this->fromDate, function ($query) {
                $query->whereDate('created_at', '>=', $this->fromDate);
            })
            ->when($this->toDate, function ($query) {
                $query->whereDate('created_at', '<=', $this->toDate);
            })
            ->when($this->filterScheme, function ($query) {
                $query->where('scheme', $this->filterScheme);
            })
            ->when($this->identifierNo, function ($query) {
                $query->where('uhid', 'ilike', '%' . $this->identifierNo . '%');
            })
            ->when($this->activeTab !== 'All', function ($query) {
                if ($this->activeTab === 'New Patients') {
                    $query->whereDate('created_at', today());
                }
            })
            ->orderBy('id', 'desc');

        $counts = [
            'All' => Patient::count(),
            'New Patients' => Patient::whereDate('created_at', today())->count(),
            'Follow-up Patients' => 0,
            'In Patients' => 0,
            'From Appointment' => 0,
        ];

        return view('livewire.patient-admin.patient-manager', [
            'patients' => $query->paginate($this->perPage),
            'counts' => $counts
        ]);
    }
}

