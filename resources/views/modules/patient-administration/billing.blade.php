@extends('layouts.module')

@php $moduleName = 'Patient Administration'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'patient-administration'])">Patient Admin</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Billing Counter</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="h-full bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden flex flex-col relative overflow-y-auto">
    <livewire:patient-admin.billing-manager />
</div>
@endsection
