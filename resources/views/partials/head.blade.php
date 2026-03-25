<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">

    <title>{{ config('app.name', 'LIS') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    {{-- Livewire 3 bundles Alpine.js automatically --}}
    @livewireStyles

    {{-- Hide Alpine-controlled elements until Alpine boots (prevents flash) --}}
    <style>[x-cloak]{display:none!important}</style>
    @livewireScripts

    <script>
        // Use a flag on window to ensure this listener is only attached once 
        // across persistent head navigations (Livewire wire:navigate)
        if (!window.toastListenerAttached) {
            window.addEventListener('show-toast', event => {
                const rawData = event.detail;
                const data = Array.isArray(rawData) ? rawData[0] : rawData;
                
                const type = data.type || 'success';
                const message = data.message || '';
                const duration = data.duration || 4000;
                
                const alertMap = {
                    'success': 'alert-success',
                    'error': 'alert-error',
                    'warning': 'alert-warning',
                    'info': 'alert-info'
                };

                const container = document.getElementById('toast-container');
                if (!container) return; // Should be in the body

                const toast = document.createElement('div');
                toast.className = `alert ${alertMap[type] || 'alert-info'} border-none shadow-2xl pr-3 flex items-center justify-between min-w-[300px] animate-fade-in`;
                toast.style.transition = 'all 0.4s ease';
                
                toast.innerHTML = `
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-black text-white">${message}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="btn btn-ghost btn-circle btn-xs text-white/50 hover:text-white hover:bg-white/10 transition-colors">✕</button>
                `;
                
                container.appendChild(toast);
                
                setTimeout(() => {
                    if (toast && toast.parentElement) {
                        toast.style.opacity = '0';
                        toast.style.transform = 'translateY(10px)';
                        setTimeout(() => toast.remove(), 400);
                    }
                }, duration);
            });
            window.toastListenerAttached = true;
        }
    </script>
</head>
