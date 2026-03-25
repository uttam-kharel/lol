@extends('layouts.module')

@php $moduleName = 'Patient Administration'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'patient-administration'])">Patient Admin</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>
        {{ match($submodule) {
            'test-setup' => 'Investigation Setup',
            'department-setup' => 'Department Setup',
            default => 'Patient List'
        } }}
    </x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="h-full bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden flex flex-col relative overflow-y-auto">
    @if($submodule === 'test-setup')
        <livewire:patient-admin.setup.test-setup />
    @elseif($submodule === 'department-setup')
        <livewire:patient-admin.setup.department-setup />
    @else
        <livewire:patient-admin.patient-manager :mode="$submodule ?? 'list'" />
    @endif
</div>
@endsection
