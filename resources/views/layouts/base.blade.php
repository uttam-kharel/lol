<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root" data-theme="lis-light">
@include('partials.head')

<body class="min-h-screen bg-base-200">
    @yield('base-content')
    {{ $slot ?? '' }}
    @stack('scripts')
    {{-- Global Toast Container --}}
    <div id="toast-container" class="toast toast-bottom toast-end z-[9999] flex flex-col gap-2 p-4"></div>

</body>
</html>
