<?php

namespace App\Livewire\Opd;

use App\Models\Doctor;
use Livewire\Component;

class DoctorManager extends Component
{
    public $doctorId = null;
    public $name = '';
    public $specialization = '';
    public $department = '';
    public $consultationFee = 0;
    public $slotMinutes = 15;
    public $workStart = '09:00';
    public $workEnd = '17:00';
    public $workDays = [1, 2, 3, 4, 5];
    public $phone = '';
    public $email = '';
    public $active = true;
    public $editMode = false;
    public $showForm = false;

    public function openCreate()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showForm = true;
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        $this->doctorId = $doctor->id;
        $this->name = $doctor->name;
        $this->specialization = $doctor->specialization ?? '';
        $this->department = $doctor->department ?? '';
        $this->consultationFee = $doctor->consultation_fee;
        $this->slotMinutes = $doctor->slot_minutes;
        $this->workStart = substr($doctor->work_start, 0, 5);
        $this->workEnd = substr($doctor->work_end, 0, 5);
        $this->workDays = $doctor->work_days ?? [];
        $this->phone = $doctor->phone ?? '';
        $this->email = $doctor->email ?? '';
        $this->active = (bool) $doctor->active;
        $this->editMode = true;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'consultationFee' => 'required|numeric|min:0',
            'slotMinutes' => 'required|integer|min:5|max:120',
            'workStart' => 'required',
            'workEnd' => 'required',
            'workDays' => 'array',
        ]);

        Doctor::updateOrCreate(['id' => $this->doctorId], [
            'name' => $this->name,
            'specialization' => $this->specialization ?: null,
            'department' => $this->department ?: null,
            'consultation_fee' => $this->consultationFee,
            'slot_minutes' => $this->slotMinutes,
            'work_start' => $this->workStart . ':00',
            'work_end' => $this->workEnd . ':00',
            'work_days' => array_values(array_map('intval', $this->workDays)),
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'active' => $this->active,
        ]);

        $this->dispatch('show-toast', type: 'success', message: 'Doctor saved successfully.');
        $this->resetForm();
        $this->showForm = false;
    }

    public function toggleActive($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['active' => !$doctor->active]);
    }

    public function resetForm()
    {
        $this->doctorId = null;
        $this->name = '';
        $this->specialization = '';
        $this->department = '';
        $this->consultationFee = 0;
        $this->slotMinutes = 15;
        $this->workStart = '09:00';
        $this->workEnd = '17:00';
        $this->workDays = [1, 2, 3, 4, 5];
        $this->phone = '';
        $this->email = '';
        $this->active = true;
        $this->editMode = false;
    }

    public function render()
    {
        return view('livewire.opd.doctor-manager', [
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }
}
