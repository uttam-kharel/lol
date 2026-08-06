@extends('layouts.module')

@section('module-title', 'Design Guide')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
@endsection

@php $moduleName = 'Design System'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('design-guide')">Design System</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Guide</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col gap-6 animate-fade-in">

    {{-- ═══ Intro ═══ --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-6 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-accent/10 pointer-events-none"></div>
        <div class="relative z-10 flex flex-wrap items-start justify-between gap-4">
            <div class="max-w-2xl">
                <span class="badge badge-primary/10 text-primary text-[10px] font-bold uppercase tracking-widest border-0 mb-3">Living showcase</span>
                <h1 class="text-2xl font-bold text-base-content tracking-tight">The LIS design system</h1>
                <p class="text-sm text-base-content/50 mt-2 leading-relaxed">
                    One visual language for every screen. Poppins at a single quiet weight scale, soft-tint status
                    chips that encode the lab workflow, tabular numerals so every result lines up, and one shared
                    set of components — tables, cards, buttons, forms. If a screen feels different, it's using
                    something from outside this page.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <div class="text-2xl font-bold text-primary tabular-nums">4</div>
                    <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">status tones</div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-primary tabular-nums">1</div>
                    <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">font · 600 max</div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-primary tabular-nums">2xl</div>
                    <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">max radius</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ 1. Colors ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-primary"></span> Color tokens
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach([
                'primary' => 'Actions & emphasis',
                'secondary' => 'Finding entered · in review',
                'accent' => 'Dispatched · delivered',
                'success' => 'Verified · paid · done',
                'warning' => 'Pending · waiting',
                'error' => 'Rejected · failed',
                'info' => 'Collected · in motion',
                'neutral' => 'Inactive · archived',
                'base-100' => 'Surface',
                'base-200' => 'Canvas & wells',
                'base-300' => 'Borders',
                'base-content' => 'Text',
            ] as $name => $use)
                <div class="bg-base-100 rounded-xl border border-base-200 overflow-hidden shadow-sm">
                    <div class="h-14 {{ $name === 'base-content' ? 'bg-base-content' : 'bg-' . $name }} {{ in_array($name, ['base-100','base-200','base-300','warning']) ? 'border-b border-base-300' : '' }}"></div>
                    <div class="p-2.5">
                        <div class="text-[11px] font-bold text-base-content tabular-nums">{{ $name }}</div>
                        <div class="text-[10px] text-base-content/40 mt-0.5 leading-snug">{{ $use }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-base-content/40 mt-3">Defined once in <code class="font-mono text-[10px] bg-base-200 rounded px-1 py-0.5">resources/css/themes/lis-light.css</code> and <code class="font-mono text-[10px] bg-base-200 rounded px-1 py-0.5">lis-dark.css</code> — OKLCH, light & dark.</p>
    </div>

    {{-- ═══ 2. Typography ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-secondary"></span> Typography — Poppins, one quiet scale
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm divide-y divide-base-100">
            @foreach([
                ['24px', 'text-2xl', 'Metric values', 'text-2xl font-bold'],
                ['18px', 'text-lg', 'Section titles', 'text-lg font-bold'],
                ['14px', 'text-sm', 'Body & page titles', 'text-sm font-medium'],
                ['12px', 'text-xs', 'Table cells · inputs', 'text-xs font-medium'],
                ['10px', 'text-[10px]', 'Labels · captions', 'text-[10px] font-bold uppercase tracking-widest'],
            ] as [$px, $tag, $use, $cls])
                <div class="flex items-center gap-6 px-5 py-3.5">
                    <span class="w-14 text-[10px] font-bold text-base-content/30 tabular-nums shrink-0">{{ $px }}</span>
                    <span class="w-20 text-[10px] font-mono text-primary/70 shrink-0">{{ $tag }}</span>
                    <span class="{{ $cls }} text-base-content flex-1 truncate">The quick brown fox</span>
                    <span class="text-[10px] text-base-content/40 hidden md:block w-44 text-right">{{ $use }}</span>
                </div>
            @endforeach
        </div>
        <div class="grid sm:grid-cols-2 gap-3 mt-3">
            <div class="bg-base-100 rounded-xl border border-base-200 p-4">
                <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mb-2">Weight discipline</div>
                <div class="flex flex-wrap gap-2">
                    <span class="font-medium text-sm">500 medium</span>
                    <span class="font-bold text-sm">600 semibold</span>
                </div>
                <p class="text-[10px] text-base-content/40 mt-2">Nothing heavier than 600 anywhere — <code class="font-mono bg-base-200 rounded px-1">font-black / font-bold / font-semibold</code> are all capped globally.</p>
            </div>
            <div class="bg-base-100 rounded-xl border border-base-200 p-4">
                <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mb-2">Tabular numerals</div>
                <div class="text-sm font-bold text-base-content tabular-nums">Rs. 1,234,567.00</div>
                <p class="text-[10px] text-base-content/40 mt-2">Every table column and metric aligns digits like a printed lab sheet — automatic on all tables.</p>
            </div>
        </div>
    </div>

    {{-- ═══ 3. The lifecycle — signature ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-accent"></span> The sample lifecycle — one status language
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5">
            <p class="text-xs text-base-content/50 mb-4">A sample's place in the workflow is the most important fact on any screen. One component (<code class="font-mono text-[10px] bg-base-200 rounded px-1 py-0.5">&lt;x-feedback.status&gt;</code>) maps every state to one color — amber is waiting, blue is in motion, violet is work done needing review, green is approved, teal is delivered, red is a dead end.</p>
            <div class="flex flex-wrap items-center gap-3">
                @foreach(['Pending', 'Sample Collected', 'Finding Entered', 'Verified', 'Dispatched'] as $i => $s)
                    @if($i > 0)
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                    @endif
                    <x-feedback.status :status="$s" size="md" />
                @endforeach
            </div>
            <div class="flex flex-wrap gap-2 mt-4">
                <x-feedback.status status="Cancelled" />
                <x-feedback.status status="Failed" />
                <x-feedback.status status="Refunded" />
                <x-feedback.status status="Inactive" />
                <x-feedback.status status="Paid" />
                <x-feedback.status status="Booked" />
                <x-feedback.status status="Arrived" />
                <x-feedback.status status="In Consultation" />
                <x-feedback.status status="Completed" />
                <x-feedback.status status="No Show" />
            </div>
            <p class="text-[10px] text-base-content/40 mt-4">Payment & appointment states ride the same map — a status means the same color everywhere in the system.</p>
        </div>
    </div>

    {{-- ═══ 4. Buttons ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-info"></span> Buttons
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 space-y-4">
            <div class="flex flex-wrap gap-2">
                <button class="btn btn-primary">Primary</button>
                <button class="btn btn-secondary">Secondary</button>
                <button class="btn btn-accent">Accent</button>
                <button class="btn">Neutral</button>
                <button class="btn btn-ghost">Ghost</button>
                <button class="btn btn-outline">Outline</button>
                <button class="btn btn-success">Success</button>
                <button class="btn btn-warning">Warning</button>
                <button class="btn btn-error">Error</button>
                <button class="btn btn-info">Info</button>
                <button class="btn btn-link">Link</button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button class="btn btn-primary btn-xs">Extra small</button>
                <button class="btn btn-primary btn-sm">Small</button>
                <button class="btn btn-primary">Medium</button>
                <button class="btn btn-primary btn-lg">Large</button>
                <button class="btn btn-primary"><span class="loading loading-spinner loading-xs"></span>Loading</button>
                <button class="btn btn-ghost btn-sm btn-circle" title="Icon button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                </button>
                <button class="btn btn-sm rounded-lg text-primary font-bold text-[10px] uppercase tracking-widest gap-1">Action chip
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>
            <p class="text-[10px] text-base-content/40">Radius 10px, weight 600, 0.02em tracking — applied globally by the harmony layer.</p>

            <div class="border-t border-base-200 pt-4">
                <p class="text-xs font-bold text-base-content/70 mb-2">Canonical component — <code class="text-[10px] font-mono text-primary">&lt;x-ui.button&gt;</code> (use this everywhere)</p>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.button variant="primary" size="sm">Primary</x-ui.button>
                    <x-ui.button variant="secondary" size="sm">Secondary</x-ui.button>
                    <x-ui.button variant="accent" size="sm">Accent</x-ui.button>
                    <x-ui.button variant="ghost" size="sm">Ghost</x-ui.button>
                    <x-ui.button variant="outline" size="sm">Outline</x-ui.button>
                    <x-ui.button variant="success" size="sm">Success</x-ui.button>
                    <x-ui.button variant="warning" size="sm">Warning</x-ui.button>
                    <x-ui.button variant="error" size="sm">Error</x-ui.button>
                    <x-ui.button variant="info" size="sm">Info</x-ui.button>
                </div>
                <div class="flex flex-wrap items-center gap-2 mt-3">
                    <x-ui.button variant="primary" size="xs">Extra small</x-ui.button>
                    <x-ui.button variant="primary" size="sm">Small</x-ui.button>
                    <x-ui.button variant="primary" size="md">Medium</x-ui.button>
                    <x-ui.button variant="primary" size="lg">Large</x-ui.button>
                    <x-ui.button variant="primary" size="sm" loading>Loading</x-ui.button>
                    <x-ui.button variant="primary" size="sm" icon-only title="Icon button">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                    </x-ui.button>
                    <x-ui.button variant="primary" size="sm" href="{{ route('module.show', ['module' => 'investigation']) }}">As link</x-ui.button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ 5. Badges ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-warning"></span> Badges
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 flex flex-wrap gap-2">
            <span class="badge badge-neutral">Neutral</span>
            <span class="badge badge-primary">Primary</span>
            <span class="badge badge-secondary">Secondary</span>
            <span class="badge badge-accent">Accent</span>
            <span class="badge badge-info">Info</span>
            <span class="badge badge-success">Success</span>
            <span class="badge badge-warning">Warning</span>
            <span class="badge badge-error">Error</span>
            <span class="badge badge-ghost">Ghost</span>
            <span class="badge badge-outline badge-primary">Outline</span>
            <span class="badge badge-success/10 text-success text-[10px] font-bold uppercase tracking-widest border-0">Soft tint</span>
        </div>
    </div>

    {{-- ═══ 6. Table ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-success"></span> Table
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-base-200 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="text-xs font-bold text-base-content uppercase tracking-tight">Orders</div>
                    <div class="text-[10px] font-medium text-base-content/40 mt-0.5">pinned header · hover rows · tabular amounts</div>
                </div>
                <form class="relative w-full max-w-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" placeholder="Search lab no, bill no or patient..." class="input input-bordered h-10 pl-9 pr-16 rounded-xl w-full text-sm" />
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-primary text-[10px] font-bold uppercase tracking-widest">Go</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-sm w-full">
                    <thead>
                        <tr>
                            <th>S.N.</th>
                            <th>Lab No</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Amount</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-100">
                        @foreach([
                            ['L26000001', 'Sita Sharma', '12 Mar 2026', 'Pending', '1,200.00'],
                            ['L26000002', 'Ramesh Adhikari', '12 Mar 2026', 'Sample Collected', '850.00'],
                            ['L26000003', 'Anita Gurung', '11 Mar 2026', 'Finding Entered', '2,450.00'],
                            ['L26000004', 'Bikash Thapa', '11 Mar 2026', 'Verified', '600.00'],
                            ['L26000005', 'Maya Rai', '10 Mar 2026', 'Dispatched', '1,800.00'],
                        ] as [$lab, $name, $date, $status, $amount])
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="text-base-content/40 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="font-bold text-base-content/80 tabular-nums">{{ $lab }}</td>
                                <td>
                                    <div class="font-bold text-base-content">{{ $name }}</div>
                                    <div class="text-[10px] font-medium text-base-content/40 uppercase tracking-wider">UHID-000{{ $loop->iteration }}</div>
                                </td>
                                <td class="text-base-content/60 whitespace-nowrap">{{ $date }}</td>
                                <td class="text-center"><x-feedback.status :status="$status" /></td>
                                <td class="text-right font-bold text-base-content tabular-nums">Rs. {{ $amount }}</td>
                                <td class="text-right">
                                    <button class="btn btn-xs btn-ghost rounded-lg text-primary hover:bg-primary/10 font-bold text-[9px] uppercase tracking-widest gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                        Print
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ═══ 7. Cards & metrics ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-error"></span> Cards & metric cards
        </h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
            <x-ui.metric-card label="Today's Revenue" value="Rs. 12,450.00" tone="success" name="banknote" sub="24 bills today" />
            <x-ui.metric-card label="Total Patients" value="1,284" tone="primary" name="users" sub="+3.2% vs last month" />
            <x-ui.metric-card label="Pending Payment" value="18" tone="warning" name="layers" sub="not yet paid" />
            <x-ui.metric-card label="Dispatched Today" value="42" tone="accent" name="truck" sub="reports handed over" />
        </div>
        <x-layout.card title="A standard card">
            <p class="text-sm text-base-content/60">Cards are <code class="font-mono text-[10px] bg-base-200 rounded px-1">rounded-2xl</code> with a 1px border and a soft shadow. Titles are 600-weight, never heavier.</p>
            <x-slot:actions>
                <button class="btn btn-primary btn-sm">Primary action</button>
            </x-slot:actions>
        </x-layout.card>
    </div>

    {{-- ═══ 8. Forms ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-neutral"></span> Forms
        </h2>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <label class="block">
                <span class="label"><span class="label-text">Patient name</span></span>
                <input type="text" class="input input-bordered w-full" placeholder="e.g. Sita Sharma" />
            </label>
            <label class="block">
                <span class="label"><span class="label-text">Test department</span></span>
                <select class="select select-bordered w-full">
                    <option>Biochemistry</option>
                    <option>Haematology</option>
                    <option>Microbiology</option>
                </select>
            </label>
            <label class="block">
                <span class="label"><span class="label-text">Clinical notes</span></span>
                <textarea class="textarea textarea-bordered w-full" rows="2" placeholder="Optional remarks..."></textarea>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" checked class="checkbox checkbox-primary" />
                <span class="text-xs font-medium text-base-content/70">Urgent / STAT</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="radio" name="demo" checked class="radio radio-primary" />
                <span class="text-xs font-medium text-base-content/70">In-patient</span>
            </label>
            <div class="join">
                <button class="join-item btn btn-sm">15</button>
                <button class="join-item btn btn-sm btn-primary">30</button>
                <button class="join-item btn btn-sm">50</button>
            </div>
        </div>
        <p class="text-[10px] text-base-content/40 mt-3">Inputs: radius 12px, 14px Poppins, 500 weight, one visible focus ring.</p>
    </div>

    {{-- ═══ 9. Alerts & empty states ═══ --}}
    <div>
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="w-1 h-4 rounded-full bg-neutral"></span> Alerts & empty states
        </h2>
        <div class="space-y-2 mb-4">
            <div class="alert alert-success shadow-sm border-none text-sm"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg><span>Findings saved successfully.</span></div>
            <div class="alert alert-warning shadow-sm border-none text-sm"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg><span>No reference range defined for this parameter.</span></div>
            <div class="alert alert-error shadow-sm border-none text-sm"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg><span>Payment verification failed. Please try again.</span></div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-base-200 text-xs font-bold text-base-content uppercase tracking-tight">Empty state</div>
            <x-ui.empty-state name="inbox"
                title="No bills found"
                message="No records match the current filter. Clear the search or register a new bill to get started."
                :action="'<button class=&quot;btn btn-primary btn-sm&quot;>New Bill</button>'" />
        </div>
    </div>

    {{-- ═══ 10. Usage rules ═══ --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5">
        <h2 class="text-sm font-bold text-base-content uppercase tracking-widest mb-3">The rules</h2>
        <div class="grid sm:grid-cols-2 gap-4 text-xs text-base-content/60 leading-relaxed">
            <ul class="space-y-2">
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> One font (Poppins) — never another family, never faux-bold.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Weights capped at 600 — medium 500 for quiet text, 600 for emphasis.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Statuses go through <code class="font-mono text-[10px] bg-base-200 rounded px-1">x-feedback.status</code> — never hand-picked colors.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Cards are <code class="font-mono text-[10px] bg-base-200 rounded px-1">rounded-2xl</code> max; buttons 10px radius.</li>
            </ul>
            <ul class="space-y-2">
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Tables: <code class="font-mono text-[10px] bg-base-200 rounded px-1">table-pin-rows</code> headers, 10px uppercase labels, tabular amounts.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Actions: ghost icon buttons on row hover, primary for the one main action.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Metrics via <code class="font-mono text-[10px] bg-base-200 rounded px-1">x-ui.metric-card</code> — same card everywhere.</li>
                <li class="flex gap-2"><span class="text-success font-bold shrink-0">✓</span> Empty states via <code class="font-mono text-[10px] bg-base-200 rounded px-1">x-ui.empty-state</code> — an invitation to act, never a dead end.</li>
            </ul>
        </div>
    </div>

</div>
@endsection
