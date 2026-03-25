@extends('layouts.module')

@php $moduleName = 'Patient Administration'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'patient-administration'])">Patient Admin</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="space-y-6 pb-10">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-accent flex items-center justify-center shadow-lg shadow-accent/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-accent-content" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-base-content tracking-tight">Dashboard</h1>
                <p class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest leading-none mt-1.5">Overview & Real-time Analytics</p>
            </div>
        </div>
        
        <div class="flex items-center gap-2">
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-sm btn-ghost border border-base-300 gap-2 text-xs font-bold rounded-xl h-9 px-4">
                    {{ ucfirst($filter) }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-xl shadow-xl border border-base-200 w-40 p-1.5 mt-1 z-50">
                    <li><a href="?filter=today" class="text-xs font-bold py-2 {{ $filter === 'today' ? 'bg-primary/10 text-primary' : '' }}">Today</a></li>
                    <li><a href="?filter=week" class="text-xs font-bold py-2 {{ $filter === 'week' ? 'bg-primary/10 text-primary' : '' }}">This Week</a></li>
                    <li><a href="?filter=month" class="text-xs font-bold py-2 {{ $filter === 'month' ? 'bg-primary/10 text-primary' : '' }}">This Month</a></li>
                    <li><a href="?filter=year" class="text-xs font-bold py-2 {{ $filter === 'year' ? 'bg-primary/10 text-primary' : '' }}">This Year</a></li>
                </ul>
            </div>
            <button class="btn btn-sm btn-primary rounded-xl h-9 px-4 font-bold shadow-lg shadow-primary/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download CSV
            </button>
        </div>
    </div>

    {{-- Main Stats Grid (Matching Screenshot Top Row) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Patients Count --}}
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-primary/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Total Patients Count</h4>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-base-content">{{ number_format($totalPatients) }}</span>
                        <span class="text-[11px] font-bold text-error leading-none mb-1">-11.24% <span class="text-base-content/30 lowercase font-medium">vs last month</span></span>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            {{-- Mini Sparkline --}}
            <div class="absolute bottom-0 left-0 right-0 h-16 opacity-40 group-hover:opacity-60 transition-opacity">
                <canvas id="sparkline-total"></canvas>
            </div>
        </div>

        {{-- Patients Summary --}}
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 group hover:border-accent/30 transition-all">
            <div class="flex justify-between items-start">
                <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40">Patients</h4>
                <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-2xl font-black text-base-content">{{ number_format($newPatients) }}</p>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase">In-patient</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-black text-base-content">0</p>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase">Follow-up</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-black text-base-content">0</p>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase">New Patients</p>
                </div>
            </div>
        </div>

        {{-- Bed Count --}}
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 group hover:border-secondary/30 transition-all">
            <div class="flex justify-between items-start">
                <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40">Bed Count</h4>
                <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center text-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4v16"/><path d="M2 11h18"/><path d="M2 17h20"/><path d="M22 4v16"/></svg>
                </div>
            </div>
            <div class="flex items-center gap-10">
                <div>
                    <p class="text-2xl font-black text-secondary">0</p>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase">Available</p>
                </div>
                <div>
                    <p class="text-2xl font-black text-base-content">0</p>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase">Occupied</p>
                </div>
            </div>
        </div>

        {{-- Emergency --}}
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-error/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Emergency</h4>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-black text-error">0</span>
                        <span class="text-[11px] font-bold text-base-content/40">0% <span class="font-medium lowercase">vs last month</span></span>
                    </div>
                </div>
                <div class="w-8 h-8 rounded-lg bg-error/10 flex items-center justify-center text-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
            </div>
            {{-- Mini Sparkline --}}
            <div class="absolute bottom-0 left-0 right-0 h-16 opacity-30 group-hover:opacity-50 transition-opacity">
                <canvas id="sparkline-emergency"></canvas>
            </div>
        </div>
    </div>

    {{-- Main Activity Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Appointments Card (Left Sidebar style) --}}
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-base-100 p-5 rounded-3xl border border-base-200 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xs font-black uppercase tracking-[0.15em] text-base-content/60">Appointments</h3>
                    <div class="w-6 h-6 rounded-lg bg-base-200 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                    </div>
                </div>
                
                <div class="flex items-center gap-6 mb-8">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-success"></div>
                        <div>
                            <p class="text-lg font-black text-base-content leading-none">0</p>
                            <p class="text-[9px] font-bold text-base-content/40 uppercase">Attended</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-error"></div>
                        <div>
                            <p class="text-lg font-black text-base-content leading-none">0</p>
                            <p class="text-[9px] font-bold text-base-content/40 uppercase">Cancelled</p>
                        </div>
                    </div>
                </div>

                <div class="divider opacity-50 my-2"></div>

                <h3 class="text-xs font-black uppercase tracking-[0.15em] text-base-content/60 mb-4">Insurance</h3>
                <div class="flex items-center justify-between mb-4">
                    <div>
                         <p class="text-2xl font-black text-base-content leading-none">0</p>
                         <p class="text-[10px] font-bold text-base-content/40 uppercase mt-1">Total Claims</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-base-content/40 uppercase mb-1">Pending Approval</p>
                        <span class="text-[10px] font-black text-warning">undefined request</span>
                    </div>
                </div>
            </div>

            <div class="bg-base-100 p-5 rounded-3xl border border-base-200 shadow-sm overflow-hidden relative">
                <h3 class="text-xs font-black uppercase tracking-[0.15em] text-base-content/60 mb-4">Recent Actions</h3>
                <div class="space-y-4">
                    @foreach($recent as $p)
                        <div class="flex items-start gap-3 group">
                            <div class="w-1.5 h-1.5 rounded-full bg-accent mt-1.5 group-hover:scale-150 transition-transform"></div>
                            <div>
                                <p class="text-[11px] font-bold text-base-content group-hover:text-accent transition-colors">{{ $p['name'] }}</p>
                                <p class="text-[9px] text-base-content/40 uppercase">{{ $p['gender'] }} · {{ $p['age'] }} yrs · {{ $p['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Main Visualizations (Center-Right) --}}
        <div class="lg:col-span-3 space-y-6">
            {{-- Doctor-Wise Patient Load (Bubble chart dummy) --}}
            <div class="bg-base-100 rounded-3xl border border-base-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-black text-sm text-base-content/70 flex items-center gap-2">
                        <div class="w-1 h-4 bg-primary rounded-full"></div>
                        Doctor-Wise Patient Load
                    </h3>
                    <button class="btn btn-xs btn-ghost btn-square opacity-40 hover:opacity-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6M9 21H3v-6"/></svg>
                    </button>
                </div>
                <div class="h-64 w-full">
                    <canvas id="doctor-load-chart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Patient by Gender --}}
                <div class="bg-base-100 rounded-3xl border border-base-200 shadow-sm p-6">
                    <h3 class="font-black text-sm text-base-content/70 mb-6 flex items-center gap-2">
                        <div class="w-1 h-4 bg-accent rounded-full"></div>
                        Patient By Gender
                    </h3>
                    <div class="flex items-center gap-4">
                        <div class="w-32 h-32 shrink-0">
                            <canvas id="gender-donut"></canvas>
                        </div>
                        <div class="space-y-3 flex-1">
                            @foreach($genderData as $g)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 rounded-full {{ $g->gender === 'M' ? 'bg-primary' : ($g->gender === 'F' ? 'bg-accent' : 'bg-neutral') }}"></div>
                                        <span class="text-xs font-bold text-base-content/60">{{ $g->gender === 'M' ? 'Male' : ($g->gender === 'F' ? 'Female' : 'Other') }}</span>
                                    </div>
                                    <span class="text-xs font-black">{{ $g->count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Patient by Age --}}
                <div class="bg-base-100 rounded-3xl border border-base-200 shadow-sm p-6">
                    <h3 class="font-black text-sm text-base-content/70 mb-6 flex items-center gap-2">
                        <div class="w-1 h-4 bg-secondary rounded-full"></div>
                        Patient By Age
                    </h3>
                    <div class="h-32 w-full">
                        <canvas id="age-bar-chart"></canvas>
                    </div>
                </div>
            </div>

            {{-- Patient Movement (ADT) --}}
            <div class="grid grid-cols-1 bg-base-100 rounded-3xl border border-base-200 shadow-sm p-6 relative">
                 <h3 class="font-black text-sm text-base-content/70 mb-6 flex items-center gap-2">
                    <div class="w-1 h-4 bg-info rounded-full"></div>
                    Patient Movement (ADT)
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                     @foreach(['Admission', 'Discharge', 'Transferred'] as $label)
                        <div class="space-y-3">
                             <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40">{{ $label }}</h4>
                             <div class="flex items-baseline gap-2">
                                <span class="text-2xl font-black text-base-content">0</span>
                                <span class="text-[10px] font-bold text-success">0% <span class="text-base-content/30 lowercase font-medium">vs last month</span></span>
                             </div>
                             <div class="h-12 w-full opacity-40">
                                 <canvas id="sparkline-{{ strtolower($label) }}"></canvas>
                             </div>
                        </div>
                     @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadCharts() {
        if (!window.Chart) {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js';
            script.onload = renderAllCharts;
            document.head.appendChild(script);
        } else {
            renderAllCharts();
        }
    }

    function renderAllCharts() {
        // Sparklines
        const sparklineConfig = {
            type: 'line',
            options: {
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false } },
                elements: { line: { tension: 0.4, borderWidth: 2 }, point: { radius: 0 } },
                maintainAspectRatio: false
            }
        };

        const ctxTotal = document.getElementById('sparkline-total');
        if (ctxTotal) new Chart(ctxTotal, { ...sparklineConfig, data: { labels: [1,2,3,4,5,6,7], datasets: [{ data: {!! json_encode($trends['total']) !!}, borderColor: '#a0bdfa' }] }});

        const ctxEmergency = document.getElementById('sparkline-emergency');
        if (ctxEmergency) new Chart(ctxEmergency, { ...sparklineConfig, data: { labels: [1,2,3,4,5,6,7], datasets: [{ data: {!! json_encode($trends['emergency']) !!}, borderColor: '#ef4444' }] }});

        // Gender Donut
        const ctxGender = document.getElementById('gender-donut');
        if (ctxGender) new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($genderData->pluck('gender')) !!},
                datasets: [{
                    data: {!! json_encode($genderData->pluck('count')) !!},
                    backgroundColor: ['#a0bdfa', '#fad390', '#32d4b4'],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            },
            options: { plugins: { legend: { display: false } }, maintainAspectRatio: false }
        });

        // Age Bar Chart
        const ctxAge = document.getElementById('age-bar-chart');
        if (ctxAge) new Chart(ctxAge, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($ageGroups)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($ageGroups)) !!},
                    backgroundColor: '#fad390',
                    borderRadius: 4
                }]
            },
            options: { 
                plugins: { legend: { display: false } }, 
                scales: { x: { grid: { display : false } }, y: { display: false } },
                maintainAspectRatio: false 
            }
        });

        // Doctor Load (Real Data Bar Chart)
        const ctxDoctor = document.getElementById('doctor-load-chart');
        if (ctxDoctor) new Chart(ctxDoctor, {
            type: 'bar',
            data: {
                labels: {!! json_encode($doctorLoad->pluck('referred_by')) !!},
                datasets: [{
                    label: 'Patients',
                    data: {!! json_encode($doctorLoad->pluck('count')) !!},
                    backgroundColor: '#a0bdfa',
                    borderRadius: 6
                }]
            },
            options: { 
                plugins: { legend: { display: false } }, 
                scales: { 
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } }
                },
                maintainAspectRatio: false 
            }
        });
        
        // ADT Sparklines
        ['admission', 'discharge', 'transferred'].forEach(id => {
            const ctx = document.getElementById('sparkline-' + id);
            if (ctx) new Chart(ctx, { ...sparklineConfig, data: { labels: [1,2,3,4,5,6,7], datasets: [{ data: [0,0,0,0,0,0,0], borderColor: '#60a5fa' }] }});
        });
    }

    document.addEventListener('DOMContentLoaded', loadCharts);
    document.addEventListener('livewire:navigated', loadCharts);
</script>
@endpush
