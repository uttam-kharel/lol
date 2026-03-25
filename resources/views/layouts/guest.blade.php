@extends('layouts.base')

@section('base-content')
    <div class="min-h-screen flex items-center justify-center bg-base-200">
        <div class="max-w-md w-full p-6">
            <div class="card bg-base-100 shadow-xl border border-base-300">
                <div class="card-body">
                    <div class="flex justify-center mb-6">
                         <h1 class="text-3xl font-bold text-primary">{{ config('app.name') }}</h1>
                    </div>
                    @yield('guest-content')
                </div>
            </div>
        </div>
    </div>
@endsection
