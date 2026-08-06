@extends('layouts.module')

@section('module-title', 'Investigation')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/><path d="M3 20h18"/>
    </svg>
@endsection

@php $moduleName = 'Investigation'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation'])">Investigation</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Analytics</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
@livewire('investigation.analytics-dashboard')
@endsection
