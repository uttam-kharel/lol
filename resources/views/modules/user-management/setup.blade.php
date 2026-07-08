@extends('layouts.module', ['moduleName' => $moduleConfig->name ?? 'User Management'])

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'user-management'])">User Management</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>{{ ucwords(str_replace('-', ' ', $submodule ?? '')) }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="h-full overflow-hidden">
    @if($submodule === 'user-setup')
        <livewire:user-management.user-setup />
    @elseif($submodule === 'role-setup')
        <div class="p-20 text-center opacity-40 italic">Role Setup coming soon...</div>
    @elseif($submodule === 'setup')
         <div class="p-20 text-center opacity-40 italic">Advanced Setup coming soon...</div>
    @else
        <div class="hero min-h-full bg-base-200/30">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold opacity-40 italic">Select Submodule</h1>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
