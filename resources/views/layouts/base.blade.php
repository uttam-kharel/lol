<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
@include('partials.head')

<body>
    @yield('base-content')
    @stack('scripts')
</body>

</html>
