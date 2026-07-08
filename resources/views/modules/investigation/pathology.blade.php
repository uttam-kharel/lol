@extends('layouts.module')

@section('module-title', 'Investigation')
@section('module-icon')
    <x-heroicon-m-beaker class="w-4 h-4 text-primary" />
@endsection

@php $moduleName = 'Investigation'; @endphp



@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation'])">Investigation</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Pathology</x-navigation.breadcrumb-item>
@endsection

@section('module-content')

<style>
    [x-cloak] { display: none !important; }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    /* Hide scrollbar for IE, Edge and Firefox */
    .no-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>

@livewire('investigation.pathology-main')

{{-- Patient Modals Livewire Component --}}
@livewire('investigation.patient-modals')

@endsection
