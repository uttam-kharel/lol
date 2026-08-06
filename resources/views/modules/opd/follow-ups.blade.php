@extends('layouts.module')

@php $moduleName = 'OPD / Appointments'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'opd'])">OPD</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Follow-ups</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<livewire:opd.follow-up-manager />
@endsection
