{{-- =========================================================================
     Patient Modals Livewire Component View
     Livewire 3 requires a SINGLE root element — everything is wrapped in this div.
     The div is invisible/empty when no modal is open.
     ========================================================================= --}}
<div>

{{-- ───────────────────────────────────────────────────────────────────────────
     1. DETAILS MODAL  (eye icon)
     ─────────────────────────────────────────────────────────────────────────── --}}
@if($showDetailsModal)
<div class="fixed inset-0 z-[200] flex items-center justify-center p-4"
     x-data x-init
     @keydown.escape.window="$wire.closeDetailsModal()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"
         wire:click="closeDetailsModal"></div>

    {{-- Modal Card --}}
    <div class="relative z-10 bg-base-100 rounded-2xl shadow-2xl w-full max-w-lg border border-base-200
                animate-fade-in overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-base-200 bg-base-50">
            <div class="flex items-center gap-2">
                <div class="p-1.5 bg-primary/10 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-base-content">
                        {{ $detailsData['uhid'] ?? '' }}-{{ $detailsData['patientName'] ?? '' }}
                    </h3>
                    @if(!empty($detailsData['testName']))
                        <p class="text-[11px] text-primary font-semibold underline">{{ $detailsData['testName'] }}</p>
                    @endif
                </div>
            </div>
            <button wire:click="closeDetailsModal"
                    class="btn btn-sm btn-circle btn-ghost text-base-content/50 hover:text-base-content hover:bg-base-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        {{-- Body --}}
        @if($loading)
            <div class="flex items-center justify-center py-16">
                <div class="loading loading-spinner loading-md text-primary"></div>
            </div>
        @else
            <div class="divide-y divide-base-200">
                <div class="grid grid-cols-2">
                    <span class="px-5 py-3 text-xs font-bold text-base-content/50 uppercase tracking-wide">Title</span>
                    <span class="px-5 py-3 text-xs font-bold text-base-content/50 uppercase tracking-wide text-right">Information</span>
                </div>
                @php
                    $rows = [
                        'Master Department'   => $detailsData['details']['masterDepartment']   ?? '—',
                        'Department'          => $detailsData['details']['department']          ?? '—',
                        'Method'              => $detailsData['details']['method']              ?? '—',
                        'Barcode No.'         => $detailsData['details']['barcodeNo']           ?? '—',
                        'Bill No.'            => $detailsData['details']['billNo']              ?? '—',
                        'Billed'              => $detailsData['details']['billed']              ?? '—',
                        'Sample Collected'    => $detailsData['details']['sampleCollected']     ?? '—',
                        'Department Received' => $detailsData['details']['departmentReceived']  ?? '—',
                    ];
                @endphp
                @foreach($rows as $label => $value)
                    <div class="grid grid-cols-2 hover:bg-base-50 transition-colors">
                        <span class="px-5 py-3 text-xs font-semibold text-base-content/70">{{ $label }}</span>
                        <span class="px-5 py-3 text-xs font-semibold text-base-content text-right">{{ $value }}</span>
                    </div>
                @endforeach

                {{-- Uploaded File --}}
                <div class="px-5 py-3">
                    <span class="text-xs font-semibold text-base-content/70">Uploaded File:</span>
                    @if(!empty($detailsData['details']['uploadedFile']))
                        <a href="{{ $detailsData['details']['uploadedFile'] }}"
                           class="ml-2 text-xs text-primary underline" target="_blank">View File</a>
                    @else
                        <span class="ml-2 text-xs text-base-content/30 italic">None</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endif


{{-- ───────────────────────────────────────────────────────────────────────────
     2. LAB-NO TABBED MODAL
     ─────────────────────────────────────────────────────────────────────────── --}}
@if($showLabModal)
<div class="fixed inset-0 z-[200] flex items-center justify-center p-4"
     x-data @keydown.escape.window="$wire.closeLabModal()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"
         wire:click="closeLabModal"></div>

    {{-- Modal Card --}}
    <div class="relative z-10 bg-base-100 rounded-2xl shadow-2xl w-full max-w-5xl border border-base-200
                animate-fade-in flex flex-col"
         style="max-height: 90vh;">

        {{-- ── Top Toolbar (matches screenshots) ── --}}
        <div class="flex items-center justify-between px-4 py-3 border-b border-base-200 bg-base-50 shrink-0">
            {{-- Left: icon + title + barcode search --}}
            <div class="flex items-center gap-3">
                <div class="p-1.5 bg-primary/10 rounded-lg hidden sm:flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>
                    </svg>
                </div>
                <span class="font-bold text-sm text-base-content">
                    @if($activeLabTab === 'sample-collection') Sample Collection
                    @elseif($activeLabTab === 'findings-entry') Findings Entry
                    @elseif($activeLabTab === 'verification')   Verification
                    @elseif($activeLabTab === 'dispatch')       Report Dispatch
                    @endif
                </span>

                {{-- Barcode input --}}
                <div class="relative hidden md:flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 absolute left-2.5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="4" height="16"/><rect x="7" y="4" width="2" height="16"/><rect x="11" y="4" width="4" height="16"/><rect x="17" y="4" width="2" height="16"/><rect x="21" y="4" width="2" height="16"/>
                    </svg>
                    <input type="text" placeholder="Enter Lab ID / Scan Barcode"
                           class="input input-sm input-bordered pl-8 w-60 text-xs font-semibold rounded-lg h-8 border-base-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" />
                </div>
            </div>

            {{-- Right: action buttons + close --}}
            <div class="flex items-center gap-2">
                @if($activeLabTab === 'findings-entry')
                    <button wire:click="saveFindingsEntry" wire:loading.attr="disabled" wire:target="saveFindingsEntry" class="btn btn-sm btn-primary text-xs font-bold h-8 min-h-8 gap-1">
                        <span wire:loading.remove wire:target="saveFindingsEntry" class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save
                        </span>
                        <span wire:loading wire:target="saveFindingsEntry" class="flex items-center gap-1">
                            <span class="loading loading-spinner loading-xs"></span>
                            Saving...
                        </span>
                    </button>
                @endif
                @if($activeLabTab === 'verification')
                    @php
                        $allVerified = !empty($verificationData['testGroups']) &&
                                      collect($verificationData['testGroups'])->every(fn($g) => ($g['status'] ?? '') === 'Verified');
                    @endphp

                    @if(!$allVerified)
                    <button wire:click="saveFindingsEntry" wire:loading.attr="disabled" wire:target="saveFindingsEntry" class="btn btn-sm bg-[#f05216] border-[#f05216] hover:bg-[#d84a14] text-white text-xs font-bold h-8 min-h-8 gap-1 shadow-sm">
                        <span wire:loading.remove wire:target="saveFindingsEntry" class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save
                        </span>
                        <span wire:loading wire:target="saveFindingsEntry" class="flex items-center gap-1">
                            <span class="loading loading-spinner loading-xs"></span>
                            Saving...
                        </span>
                    </button>
                    <button wire:click="verifyFindings" wire:loading.attr="disabled" wire:target="verifyFindings" class="btn btn-sm btn-info text-white text-xs font-bold h-8 min-h-8 gap-1 shadow-sm px-3">
                        <span wire:loading.remove wire:target="verifyFindings" class="flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Verify
                        </span>
                        <span wire:loading wire:target="verifyFindings" class="flex items-center gap-1">
                            <span class="loading loading-spinner loading-xs"></span>
                            Verifying...
                        </span>
                    </button>
                    @endif

                    <button @click="window.previewReportActionWithData($wire, 'preview')" class="btn btn-sm btn-info text-white text-xs font-bold h-8 min-h-8 gap-1 shadow-sm px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        Preview
                    </button>

                    @if(!$allVerified)
                    <button class="btn btn-sm btn-error text-white text-xs font-bold h-8 min-h-8 gap-1 shadow-sm px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Hold
                    </button>
                    @endif
                @endif
                @if($activeLabTab === 'dispatch')
                    <button wire:click="dispatchSelected" wire:loading.attr="disabled" wire:target="dispatchSelected" class="btn btn-sm bg-[#f05216] hover:bg-[#d84a14] border-none text-white text-xs font-bold h-8 min-h-8 px-4 shadow-sm">
                        <span wire:loading.remove wire:target="dispatchSelected" class="flex items-center gap-1">
                            Dispatch
                        </span>
                        <span wire:loading wire:target="dispatchSelected" class="flex items-center gap-1">
                            <span class="loading loading-spinner loading-xs"></span>
                            Dispatching...
                        </span>
                    </button>
                @endif

                <button class="btn btn-sm btn-circle btn-ghost text-base-content/40 hover:text-base-content hover:bg-base-200 ml-1"
                        title="Fullscreen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/>
                    </svg>
                </button>
                <button wire:click="closeLabModal"
                        class="btn btn-sm btn-circle btn-ghost text-base-content/50 hover:text-base-content hover:bg-base-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>


        {{-- ── Patient Header Card ── --}}
        @if(!empty($patientHeader))
        <div class="px-4 py-3 bg-base-100 border-b border-base-200 shrink-0">
            <div class="bg-base-50 border border-base-200 rounded-xl p-3">
                {{-- Row 1 --}}
                <div class="flex flex-wrap gap-x-6 gap-y-1 mb-2">
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Lab Id</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['labNo'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">UHID</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['uhid'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Patient Name</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['patientName'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Age / Gender</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['age'] }} / {{ $patientHeader['gender'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Phone No.</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['phoneNo'] ?: '—' }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Address</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['address'] ?: '—' }}</p>
                    </div>
                </div>
                {{-- Row 2 --}}
                <div class="flex flex-wrap gap-x-6 gap-y-1 items-end">
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Bill No.</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['billNo'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Bill Date</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['billDate'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Patient From</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['patientFrom'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Patient Type</span>
                        <p class="text-xs font-bold text-base-content">{{ $patientHeader['patientType'] }}</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wide">Referred By</span>
                        <p class="text-xs font-bold text-primary">{{ $patientHeader['referredBy'] }}</p>
                    </div>

                    {{-- Action buttons on the right --}}
                    @if($activeLabTab === 'sample-collection')
                    <div class="ml-auto flex gap-2">
                        <button class="btn btn-sm btn-primary btn-outline h-8 min-h-8 text-xs font-bold gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            Edit
                        </button>
                        <button class="btn btn-sm btn-primary h-8 min-h-8 text-xs font-bold gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Upload Files
                        </button>
                    </div>
                    @endif

                </div>
            </div>
        </div>
        @endif

        {{-- ── Tab Content ── --}}
        <div class="flex-1 overflow-y-auto min-h-0">
            @if($loading)
                <div class="flex items-center justify-center py-20">
                    <div class="loading loading-spinner loading-md text-primary"></div>
                </div>
            @else

                {{-- ══════════════════ SAMPLE COLLECTION ══════════════════ --}}
                @if($activeLabTab === 'sample-collection')
                    <div class="p-4 space-y-4">
                        {{-- Toolbar: Search and Barcode --}}
                        <div class="flex items-center gap-3">
                            <div class="relative w-[280px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                <input type="text" placeholder="Search for Test" class="input input-sm input-bordered pl-8 w-full text-xs font-semibold rounded-lg h-8 border-base-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" />
                            </div>
                            
                            @if(count($selectedPendingGroups) > 0)
                                <button wire:click="printAndCollect" wire:loading.attr="disabled" wire:target="printAndCollect" class="btn btn-sm bg-[#00bda6] hover:bg-[#00a38f] text-white border-none h-8 min-h-8 text-[11px] font-bold gap-1.5 rounded-lg px-3 shadow-sm animate-fade-in">
                                    <span wire:loading.remove wire:target="printAndCollect" class="flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                        Print Barcode Sticker
                                    </span>
                                    <span wire:loading wire:target="printAndCollect" class="flex items-center gap-1.5">
                                        <span class="loading loading-spinner loading-xs"></span>
                                        Printing...
                                    </span>
                                </button>
                            @endif
                            @if(!empty($sampleCollectionData['complete']) || !empty($sampleCollectionData['pending']))
                                <button onclick="printWorklistAction('{{ $labNo ?? '' }}', '{{ date('Y-m-d') }}')" class="btn btn-sm btn-outline border-base-300 h-8 min-h-8 text-[11px] font-bold gap-1.5 rounded-lg shadow-sm ml-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    Worklist
                                </button>
                            @endif
                        </div>

                        {{-- Pending Section --}}
                        @if(!empty($sampleCollectionData['pending']))
                        <div class="border border-warning/20 rounded-xl overflow-hidden shadow-sm">
                            <div class="bg-warning/10 px-4 py-2.5 flex items-center gap-2 border-b border-warning/20 text-warning-content">
                                <div class="w-1 h-3.5 bg-warning rounded-full"></div>
                                <span class="text-[13px] font-bold">Pending</span>
                            </div>
                            <table class="w-full text-xs bg-[#fefdfb]">
                                <thead>
                                    <tr class="bg-[#faf7f3] text-base-content/60 border-b border-warning/10">
                                        <th class="w-10 px-3 py-2 text-center"><input type="checkbox" disabled class="checkbox checkbox-xs rounded-sm opacity-50" /></th>
                                        <th class="px-3 py-2 text-left font-bold w-48">Department</th>
                                        <th class="px-3 py-2 text-left font-bold">Test Name</th>
                                        <th class="px-3 py-2 text-left font-bold w-64">Remarks</th>
                                        <th class="w-16 px-3 py-2 text-center font-bold relative group">Stat <div class="absolute inset-0 bg-base-content/5 opacity-0 group-hover:opacity-100 rounded-full scale-150 transition-all"></div></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-200/60">
                                    @foreach($sampleCollectionData['pending'] as $index => $group)
                                    <tr class="hover:bg-warning/5 transition-colors group/row" x-data="{ expanded: false }">
                                        <td class="px-3 py-2 text-center align-top">
                                            <input type="checkbox" wire:model.live="selectedPendingGroups" value="{{ $index }}" class="checkbox checkbox-xs rounded-sm checkbox-warning mt-1" />
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="font-bold text-base-content">{{ $group['department'] }}</span>
                                                <button @click="expanded = !expanded" class="btn btn-xs btn-circle btn-ghost text-base-content/30 hover:text-base-content/60 hover:bg-base-200/50 w-[18px] h-[18px] min-h-0 border border-base-200/70 p-0">
                                                    <svg x-show="!expanded" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                    <svg x-show="expanded" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="display: none;"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <div class="flex items-start gap-2 mt-1">
                                                <div class="w-3.5 h-3.5 rounded-sm bg-[#e2e8f0] border border-[#cbd5e1] shrink-0 mt-0.5"></div>
                                                <div class="flex flex-col gap-1 w-full">
                                                    <span class="text-base-content/80 font-bold uppercase tracking-tight text-[11px] leading-snug">{{ $group['testNames'] }}</span>
                                                    
                                                    {{-- Expanded Sub-tests --}}
                                                    <div x-show="expanded" x-collapse class="mt-1 pb-1 space-y-1.5 w-full">
                                                        @foreach($group['tests'] as $test)
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-3.5 h-3.5 rounded-sm border border-base-300 bg-base-100 flex items-center justify-center"></div>
                                                            <span class="font-semibold text-base-content/90">{{ $test['testName'] }}</span>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <input type="text" wire:model.blur="sampleCollectionData.pending.{{ $index }}.remarks" wire:change="saveGroupRemarks('pending', {{ $index }})" placeholder="Enter remarks"
                                                   class="input input-sm border-base-200 w-full text-[11px] font-semibold rounded-lg h-7 focus:border-warning focus:ring-1 focus:ring-warning/30 transition-all bg-base-100 placeholder:font-normal mt-0.5" />
                                        </td>
                                        <td class="px-3 py-2 text-center align-top">
                                            <div class="flex justify-center mt-1">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" wire:model.live="sampleCollectionData.pending.{{ $index }}.stat" wire:change="saveGroupRemarks('pending', {{ $index }})" class="sr-only peer">
                                                    <div class="w-7 h-4 bg-base-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-warning"></div>
                                                    <span class="ml-1 text-[9px] font-bold text-base-content/30 peer-checked:text-warning absolute -right-[22px] top-px">Stat</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        {{-- Complete Section --}}
                        @if(!empty($sampleCollectionData['complete']))
                        <div class="border border-[#bbf2e7] rounded-xl overflow-hidden shadow-sm">
                            <div class="bg-[#e6fbf7] px-4 py-2.5 flex items-center gap-2 border-b border-[#bbf2e7]">
                                <div class="w-1 h-3.5 bg-[#00bda6] rounded-full"></div>
                                <span class="text-[13px] font-bold text-[#00bda6]">Complete</span>
                            </div>
                            <table class="w-full text-xs bg-base-100">
                                <thead>
                                    <tr class="bg-[#f3fdfb] text-base-content/60 border-b border-base-200">
                                        <th class="w-10 px-3 py-2 text-center">
                                            <div class="w-3.5 h-3.5 mx-auto rounded-sm bg-[#00bda6] flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                            </div>
                                        </th>
                                        <th class="px-3 py-2 text-left font-bold w-48">Specimen</th>
                                        <th class="px-3 py-2 text-left font-bold">Test Name</th>
                                        <th class="px-3 py-2 text-left font-bold w-64">Remarks</th>
                                        <th class="w-16 px-3 py-2 text-center font-bold">Stat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-200/60">
                                    @foreach($sampleCollectionData['complete'] as $index => $group)
                                    <tr class="hover:bg-[#f3fdfb]/50 transition-colors group/row" x-data="{ expanded: true }">
                                        <td class="px-3 py-2 text-center align-top cursor-pointer" wire:click="unmarkMultipleAsCollected([{{ collect($group['tests'])->pluck('id')->join(',') }}])">
                                            <div class="w-3.5 h-3.5 mx-auto rounded-sm mt-1 bg-[#00bda6] flex items-center justify-center hover:bg-warning transition-colors group">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white group-hover:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white hidden group-hover:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="font-bold text-base-content">{{ $group['specimen'] }}</span>
                                                <button @click="expanded = !expanded" class="btn btn-xs btn-circle btn-ghost text-[#00bda6] hover:bg-[#00bda6]/10 w-[18px] h-[18px] min-h-0 border border-[#00bda6]/20 bg-base-100 p-0">
                                                    <svg x-show="!expanded" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                    <svg x-show="expanded" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <div class="flex items-start gap-2 mt-1">
                                                <div class="w-3.5 h-3.5 rounded bg-[#cbd5e1] shrink-0 mt-0.5"></div>
                                                <div class="flex flex-col gap-1 w-full">
                                                    <span class="text-base-content/80 font-bold uppercase tracking-tight text-[11px] leading-snug">{{ $group['testNames'] }}</span>
                                                    
                                                    {{-- Expanded Sub-tests --}}
                                                    <div x-show="expanded" x-collapse class="mt-1 pb-1 space-y-1.5 w-full">
                                                        @foreach($group['tests'] as $test)
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-3.5 h-3.5 rounded-sm bg-[#00bda6] text-white flex items-center justify-center shrink-0">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                                            </div>
                                                            <span class="font-bold text-base-content/90">{{ $test['testName'] }}</span>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 align-top">
                                            <input type="text" wire:model.blur="sampleCollectionData.complete.{{ $index }}.remarks" wire:change="saveGroupRemarks('complete', {{ $index }})" placeholder="Enter remarks"
                                                   class="input input-sm border-base-200 w-full text-[11px] font-semibold rounded-lg h-7 focus:border-[#00bda6] focus:ring-1 focus:ring-[#00bda6]/30 transition-all bg-base-100 placeholder:font-normal mt-0.5" />
                                        </td>
                                        <td class="px-3 py-2 text-center align-top">
                                            <div class="flex justify-center mt-1">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" wire:model.live="sampleCollectionData.complete.{{ $index }}.stat" wire:change="saveGroupRemarks('complete', {{ $index }})" class="sr-only peer">
                                                    <div class="w-7 h-4 bg-base-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-[#00bda6]"></div>
                                                    <span class="ml-1 text-[9px] font-bold text-base-content/30 peer-checked:text-[#00bda6] absolute -right-[22px] top-px">Stat</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                        
                        @if(empty($sampleCollectionData['pending']) && empty($sampleCollectionData['complete']))
                        <div class="flex flex-col items-center justify-center py-16 text-base-content/40 border border-base-200/50 rounded-xl bg-base-50/50">
                            <div class="w-12 h-12 bg-base-200 rounded-full flex items-center justify-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-base-content/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            </div>
                            <span class="text-xs font-semibold">No sample collection data found.</span>
                        </div>
                        @endif

                    </div>
                @endif

                {{-- ══════════════════ FINDINGS ENTRY ══════════════════ --}}
                @if($activeLabTab === 'findings-entry')
                    <div class="p-4 space-y-4">
                        {{-- Patient accordion header --}}
                        @foreach($findingsEntryData['testGroups'] ?? [] as $group)
                        <div class="border border-base-200 rounded-xl overflow-hidden" x-data="{ expanded: true }">
                            {{-- Group header --}}
                            <div @click="expanded = !expanded" class="bg-primary/5 px-4 py-2 flex items-center justify-between border-b border-base-200 cursor-pointer hover:bg-primary/10 transition-colors">
                                <div class="flex items-center gap-2">
                                    <button class="btn btn-xs btn-ghost btn-circle text-base-content/40">
                                        <svg x-show="expanded" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                                        <svg x-show="!expanded" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;"><path d="m9 18 6-6-6-6"/></svg>
                                    </button>
                                    <span class="text-xs font-bold text-base-content uppercase">{{ $group['groupName'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-primary text-white text-[10px] font-bold flex items-center justify-center">{{ $group['status'] }}</span>
                                </div>
                            </div>

                            {{-- Tests table --}}
                            <div x-show="expanded" x-collapse>
                                <table class="w-full text-xs">
                                <thead>
                                    <tr class="bg-base-200/40 text-base-content/50">
                                        <th class="w-8 px-3 py-2"><input type="checkbox" class="checkbox checkbox-xs checkbox-primary" /></th>
                                        <th class="px-3 py-2 text-left font-bold">Test Name</th>
                                        <th class="px-3 py-2 text-left font-bold w-48">Findings</th>
                                        <th class="px-3 py-2 text-left font-bold w-24">Unit</th>
                                        <th class="px-3 py-2 text-left font-bold w-32">Ref. Range</th>
                                        <th class="px-3 py-2 text-left font-bold w-24">Status</th>
                                        <th class="px-3 py-2 text-left font-bold w-20">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-200/50">
                                    @foreach($group['tests'] as $tIndex => $test)
                                        @if(!empty($test['isHeader']))
                                        <tr class="bg-base-50">
                                            <td colspan="7" class="px-4 py-2 text-xs font-bold text-base-content/60 uppercase tracking-wide">
                                                {{ $test['name'] }}
                                            </td>
                                        </tr>
                                        @else
                                        <tr class="hover:bg-base-50 transition-colors group">
                                            <td class="px-3 py-2"><input type="checkbox" class="checkbox checkbox-xs checkbox-primary" /></td>
                                            <td class="px-3 py-2 font-semibold text-base-content/80 pl-6">{{ $test['name'] }}</td>
                                            <td class="px-3 py-2">
                                                <input type="text" wire:model="findingsEntryData.testGroups.{{ $loop->parent->index }}.tests.{{ $tIndex }}.finding"
                                                       class="input input-xs input-bordered w-full text-xs font-semibold rounded-lg h-7 border-base-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all bg-base-50" />
                                            </td>
                                            <td class="px-3 py-2 text-base-content/60 font-semibold">{{ $test['unit'] ?? '' }}</td>
                                            <td class="px-3 py-2 text-base-content/60 font-semibold">{{ $test['refRange'] ?? '' }}</td>
                                            <td class="px-3 py-2"></td>
                                            <td class="px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <div class="flex items-center gap-1">
                                                    <button class="btn btn-xs btn-circle btn-ghost text-base-content/40 hover:text-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    </button>
                                                    <button class="btn btn-xs btn-circle btn-ghost text-base-content/40 hover:text-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                </table>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                {{-- ══════════════════ VERIFICATION ══════════════════ --}}
                @if($activeLabTab === 'verification')
                    <div class="p-4 space-y-4">
                        @foreach($verificationData['testGroups'] ?? [] as $group)
                        <div class="border border-base-200 rounded-xl overflow-hidden" x-data="{ expanded: true }">
                            <div @click="expanded = !expanded" class="bg-base-50/80 px-4 py-2 flex items-center justify-between border-b border-base-200 cursor-pointer hover:bg-base-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg x-show="expanded" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
                                    <svg x-show="!expanded" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;"><path d="m9 18 6-6-6-6"/></svg>
                                    <span class="text-xs font-bold text-base-content uppercase tracking-tight">{{ $group['groupName'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-3 py-1 rounded-full {{ $group['status'] === 'Verified' ? 'bg-green-600' : 'bg-[#f05216]' }} text-white text-[9px] font-black uppercase shadow-sm tracking-widest">{{ $group['status'] }}</span>
                                </div>
                            </div>

                            <div x-show="expanded" x-collapse>
                                <table class="w-full text-[11px]">
                                <thead>
                                    <tr class="bg-base-50/30 text-base-content/40 border-b border-base-200">
                                        <th class="w-12 px-4 py-2"></th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight opacity-70">Test Name</th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight w-48 text-center opacity-70">Findings</th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight w-20 opacity-70">Unit</th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight w-32 opacity-70">Ref. Range</th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight w-24 text-center opacity-70">Status</th>
                                        <th class="px-4 py-2 text-left font-bold uppercase tracking-tight w-20 text-center opacity-70">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-100">
                                    @foreach($group['tests'] as $tIndex => $test)
                                        @if(!empty($test['isHeader']))
                                        <tr class="bg-base-50">
                                            <td colspan="7" class="px-4 py-2 text-xs font-bold text-base-content/60 uppercase tracking-wide">
                                                {{ $test['name'] }}
                                            </td>
                                        </tr>
                                        @else
                                        <tr class="hover:bg-primary/5 transition-colors group">
                                            <td class="px-4 py-3 text-center align-middle">
                                                <div class="w-5 h-5 rounded-full border-2 {{ $group['status'] === 'Verified' ? 'border-green-600' : 'border-[#f05216]/60' }} flex items-center justify-center mx-auto transition-transform group-hover:scale-110">
                                                    @if($group['status'] === 'Verified')
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><polyline points="20 6 9 17 4 12"/></svg>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 font-bold text-base-content/70 align-middle">{{ $test['name'] }}</td>
                                            <td class="px-4 py-3 align-middle">
                                                <div class="flex items-center gap-2 max-w-[140px] mx-auto">
                                                    <input type="text" wire:model="verificationData.testGroups.{{ $loop->parent->index }}.tests.{{ $tIndex }}.finding"
                                                           {{ $group['status'] === 'Verified' ? 'disabled' : '' }}
                                                           class="input input-xs input-bordered w-full text-xs font-bold rounded-full h-8 border-base-300 bg-white focus:border-[#f05216] focus:ring-4 focus:ring-[#f05216]/10 transition-all text-center {{ $group['status'] === 'Verified' ? 'opacity-80 bg-base-50 pointer-events-none' : '' }}" />
                                                    @if(!empty($test['flag']))
                                                        <span class="w-5 h-5 rounded-full bg-red-500 text-white text-[9px] font-bold flex items-center justify-center shrink-0 shadow-sm">{{ $test['flag'] }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-base-content/40 font-bold align-middle">{{ $test['unit'] ?? 'N/A' }}</td>
                                            <td class="px-4 py-3 text-base-content/40 font-bold align-middle uppercase tracking-tighter">{{ $test['refRange'] ?? 'Normal' }}</td>
                                            <td class="px-4 py-3 text-center align-middle">
                                                <span class="text-[10px] font-bold {{ $group['status'] === 'Verified' ? 'text-green-600 font-black' : 'text-[#f05216]/50' }} uppercase tracking-tighter">{{ $group['status'] }}</span>
                                            </td>
                                            <td class="px-4 py-3 opacity-0 group-hover:opacity-100 transition-all duration-300 align-middle">
                                                <div class="flex items-center gap-1.5 justify-center">
                                                    <button @click="window.previewReportActionWithData($wire, 'preview')" 
                                                            class="btn btn-xs btn-circle btn-ghost text-base-content/30 hover:text-[#f05216] transition-all shadow-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    </button>
                                                    @if($group['status'] !== 'Verified')
                                                    <button class="btn btn-xs btn-circle btn-ghost text-base-content/30 hover:text-base-content shadow-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>
                                                    </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                </table>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                {{-- ══════════════════ DISPATCH ══════════════════ --}}
                @if($activeLabTab === 'dispatch')
                    <div class="p-4">

                        {{-- Not Dispatched section --}}
                        @php
                            $notDispatched = collect($dispatchData['tests'] ?? [])->where('dispatched', false)->values();
                            $dispatched    = collect($dispatchData['tests'] ?? [])->where('dispatched', true)->values();
                        @endphp

                        @if($notDispatched->isNotEmpty())
                        <div class="border border-base-200 rounded-xl overflow-hidden mb-4 bg-orange-50/10">
                            <div class="bg-base-100 px-4 py-2 border-b border-base-200 flex items-center gap-2">
                                <span class="text-xs font-bold text-base-content">Not Dispatched ({{ $notDispatched->count() }})</span>
                            </div>
                            <table class="w-full text-xs bg-base-100">
                                <thead>
                                    <tr class="bg-base-200/40 text-base-content/50">
                                        <th class="w-8 px-3 py-2 text-center"><input type="checkbox" wire:model.live="selectAllDispatch" class="checkbox checkbox-xs rounded-full checkbox-primary border-base-300" /></th>
                                        <th class="px-3 py-2 text-left font-bold">Test Name</th>
                                        <th class="px-3 py-2 text-left font-bold">Department</th>
                                        <th class="px-3 py-2 text-center font-bold w-16">Status</th>
                                        <th class="px-3 py-2 text-left font-bold">Collected Date & Time</th>
                                        <th class="px-3 py-2 text-left font-bold">Collected By</th>
                                        <th class="px-3 py-2 text-left font-bold">Verified Date / Time</th>
                                        <th class="px-3 py-2 text-left font-bold">Verified By</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-200/60">
                                    @foreach($notDispatched as $idx => $test)
                                    <tr class="hover:bg-primary/5 transition-colors">
                                        <td class="px-3 py-3 text-center align-middle"><input type="checkbox" wire:model.live="selectedDispatchTests.{{ $idx }}" value="{{ $test['id'] ?? $idx }}" class="checkbox checkbox-xs rounded-full checkbox-primary border-base-300" /></td>
                                        <td class="px-3 py-3 font-semibold text-base-content align-middle">
                                            <div class="flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#f05216]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                                {{ $test['testName'] }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-base-content/70 font-semibold align-middle">{{ $test['department'] }}</td>
                                        <td class="px-3 py-3 text-center align-middle">
                                            <span class="w-6 h-6 rounded-full bg-success text-white text-[10px] font-bold inline-flex items-center justify-center">{{ $test['status'] }}</span>
                                        </td>
                                        <td class="px-3 py-3 text-base-content/70 align-middle">{{ $test['collectedDate'] }}</td>
                                        <td class="px-3 py-3 text-base-content/70 font-semibold align-middle">{{ $test['collectedBy'] }}</td>
                                        <td class="px-3 py-3 text-base-content/70 align-middle">{{ $test['verifiedDate'] ?: '—' }}</td>
                                        <td class="px-3 py-3 text-base-content/70 font-semibold align-middle">{{ $test['verifiedBy'] ?: '—' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        @if($dispatched->isNotEmpty())
                        <div class="border border-base-200 rounded-xl overflow-hidden">
                            <div class="bg-success/10 px-4 py-2 border-b border-base-200">
                                <span class="text-xs font-bold text-success">Dispatched ({{ $dispatched->count() }})</span>
                            </div>
                            <table class="w-full text-xs">
                                <thead>
                                    <tr class="bg-base-200/40 text-base-content/50">
                                        <th class="w-8 px-3 py-2 text-center"></th>
                                        <th class="px-3 py-2 text-left font-bold">Test Name</th>
                                        <th class="px-3 py-2 text-left font-bold">Department</th>
                                        <th class="px-3 py-2 text-left font-bold">Dispatched Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-200/50">
                                    @foreach($dispatched as $idx => $test)
                                    <tr class="hover:bg-primary/5 transition-colors">
                                        <td class="px-3 py-3 text-center align-middle"><input type="checkbox" wire:model.live="selectedDispatchTests.{{ $test['id'] ?? ($idx . '_d') }}" value="{{ $test['id'] ?? ($idx . '_d') }}" class="checkbox checkbox-xs rounded-full checkbox-primary border-base-300" /></td>
                                        <td class="px-3 py-3 font-semibold text-base-content align-middle">
                                            <div class="flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#f05216]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                                {{ $test['testName'] }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-base-content/70 align-middle">{{ $test['department'] }}</td>
                                        <td class="px-3 py-3 text-base-content/70 align-middle">{{ $test['verifiedDate'] ?: '—' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        @if(empty($dispatchData['tests']))
                        <div class="flex flex-col items-center justify-center py-16 text-base-content/30">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            <span class="text-xs font-semibold">No dispatch data available.</span>
                        </div>
                        @endif
                    </div>
                @endif

            @endif {{-- end loading check --}}
        </div>

    </div>
</div>
@endif

@script
<script>
    window.printBarcodeAction = function(labNo, name, age, gender) {
        let printWindow = window.open('', '_blank', 'width=400,height=300');
        let dateStr = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        printWindow.document.write(`
            <html><head><title>Print Barcode</title>
            <style>
                @media print { 
                    @page { margin: 0; size: 50mm 25mm; } 
                    body { margin: 0; padding: 2mm; width: 46mm; height: 21mm; box-sizing: border-box; }
                }
                body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; text-align: left; background: #fff; color: #000; display: flex; flex-direction: column; justify-content: space-between; }
                .top-row { display: flex; justify-content: space-between; font-size: 8px; font-weight: bold; margin-bottom: 2px; }
                .name { font-size: 9px; font-weight: 900; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 32mm; }
                .age-gender { font-size: 8px; font-weight: bold; }
                .barcode-container { text-align: center; margin: 1px 0; }
                .barcode { font-size: 26px; font-family: 'Libre Barcode 128', monospace; line-height: 1; margin: 0; display: inline-block; transform: scaleY(1.2); }
                .bottom-row { display: flex; justify-content: space-between; font-size: 7.5px; font-weight: bold; margin-top: 1px; color: #333; }
            </style>
            <style>
                @font-face {
                    font-family: 'Libre Barcode 128';
                    src: url('{{ asset('fonts/LibreBarcode128-Regular.ttf') }}') format('truetype');
                    font-weight: normal;
                    font-style: normal;
                }
            </style>
            </head><body>
                <div class="top-row">
                    <div class="name">${name.toUpperCase()}</div>
                    <div class="age-gender">${age}Y/${gender.charAt(0).toUpperCase()}</div>
                </div>
                <div class="barcode-container">
                    <div class="barcode">*${labNo}*</div>
                </div>
                <div class="bottom-row">
                    <div>ID: ${labNo}</div>
                    <div>${dateStr}</div>
                </div>
                <script>
                    window.onload = () => { setTimeout(() => { window.print(); window.close(); }, 800); };
                <\/script>
            </body></html>
        `);
        printWindow.document.close();
    };

    window.previewReportActionWithData = async function($wire, mode) {
        let printWindow = window.open('', '_blank', 'width=850,height=900');
        printWindow.document.write('<html><head><title>Loading Report...</title><style>body { font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; font-size: 20px; color: #555; }</style></head><body>Generating Document...</body></html>');
        printWindow.document.close();

        let data = await $wire.generateReportData();
        if (!data) {
            printWindow.document.body.innerHTML = 'Error: Lab Order not found.';
            return;
        }

        let watermark = mode === 'preview' ? '<div class="watermark">PREVIEW</div>' : '';
        let headerHtml = (mode === 'print_header' || mode === 'preview') ? `
            <div class="header">
                <h2>MIDAS DIAGNOSTICS CENTER</h2>
                <p>Kathmandu, Nepal | Phone: 9800000000 | Email: lab@midas.com</p>
                <div class="barcode-hdr">*${data.labNo}*</div>
            </div>
        ` : '<div style="height: 120px;"></div>';
        
        printWindow.document.open();
        printWindow.document.write(`
            <html><head><title>Report Preview - ${data.labNo}</title>
            <style>
                @font-face {
                    font-family: 'Libre Barcode 128';
                    src: url('{{ asset('fonts/LibreBarcode128-Regular.ttf') }}') format('truetype');
                    font-weight: normal;
                    font-style: normal;
                }
            </style>
            <style>
                body { font-family: 'Arial', sans-serif; padding: 40px; margin: 0; color: #111; }
                .watermark { position: fixed; top: 35%; left: 15%; font-size: 150px; font-weight: bold; color: rgba(200,200,200,0.25); transform: rotate(-45deg); z-index: -1; pointer-events: none; }
                .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; position: relative; }
                .header h2 { margin: 0; font-size: 24px; color: #f05216; }
                .header p { margin: 5px 0 0; font-size: 12px; color: #555; }
                .barcode-hdr { position: absolute; top: 0; right: 0; font-family: 'Libre Barcode 128', monospace; font-size: 36px; line-height: 1; }
                .patient-info { display: flex; justify-content: space-between; margin-bottom: 30px; border-bottom: 1px dotted #ccc; padding-bottom: 15px; font-size: 13px; }
                .results-title { text-align: center; font-size: 15px; font-weight: bold; margin-bottom: 15px; text-decoration: underline; text-transform: uppercase; }
                .results-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 40px; }
                .results-table th, .results-table td { border-bottom: 1px solid #ddd; padding: 8px; text-align: left; }
                .results-table th { background-color: #f8f9fa; font-weight: bold; }
                .signatures { display: flex; justify-content: space-between; margin-top: 60px; font-size: 12px; }
                .sig-box { text-align: center; border-top: 1px dotted #000; padding-top: 5px; width: 220px; word-wrap: break-word; }
                @media print { 
                    .watermark { color: rgba(200,200,200,0.25) !important; -webkit-print-color-adjust: exact; color-adjust: exact; }
                    .header h2 { color: #f05216 !important; -webkit-print-color-adjust: exact; }
                    .results-table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
                }
            </style>
            </head><body>
                ${watermark}
                ${headerHtml}
                <div class="patient-info">
                    <div>
                        <strong>Patient No. / UHID:</strong> ${data.uhid}<br><br>
                        <strong>Patient Name:</strong> ${data.patientName}<br><br>
                        <strong>Age / Gender:</strong> ${data.ageGender}<br><br>
                        <strong>Referred By:</strong> ${data.referredBy}
                    </div>
                    <div>
                        <strong>Lab ID:</strong> ${data.labNo}<br><br>
                        <strong>Collected:</strong> ${data.collectedDate}<br><br>
                        <strong>Reported:</strong> ${data.reportedDate}<br><br>
                        <strong>Patient Type:</strong> ${data.patientType}
                    </div>
                </div>
                
                ${data.testGroupsHtml || '<p style="text-align:center;">No results entered yet.</p>'}
                
                <div class="signatures">
                    <div class="sig-box"><br>Reported By:<br><b>${data.reportedBy}</b></div>
                    <div class="sig-box"><br>Verified By:<br><b>${data.verifiedBy}</b></div>
                </div>
            </body></html>
        `);
        printWindow.document.close();
        printWindow.focus();
        
        setTimeout(() => { 
            printWindow.print(); 
        }, 800);
    };

    Livewire.on('print-barcode-action', (data) => {
        let params = Array.isArray(data) ? data[0] : data;
        window.printBarcodeAction(params.labNo, params.name, params.age, params.gender);
    });

    window.printWorklistAction = function(labNo, date) {
        let printWindow = window.open('', '_blank', 'width=800,height=600');
        let timeStr = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        printWindow.document.write(`
            <html><head><title>Worklist - ${labNo}</title>
            <style>
                @media print { @page { margin: 15mm; size: A4 portrait; } }
                body { font-family: 'Open Sans', Arial, sans-serif; color: #333; margin: 0; padding: 20px; font-size: 13px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; }
                .lab-title { font-size: 24px; font-weight: 800; color: #2c3e50; margin: 0; letter-spacing: 1px; }
                .lab-sub { font-size: 12px; color: #7f8c8d; margin-top: 5px; }
                .doc-title { font-size: 16px; font-weight: bold; background: #f1f2f6; display: inline-block; padding: 5px 15px; border-radius: 4px; border: 1px solid #dfe4ea; margin-top: 15px; }
                .meta { display: flex; justify-content: space-between; margin-bottom: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; }
                .meta-col { display: flex; flex-direction: column; gap: 5px; }
                .meta-label { font-size: 11px; color: #6c757d; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
                .meta-value { font-size: 14px; font-weight: bold; color: #212529; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
                th { background-color: #f8f9fa; color: #495057; font-weight: bold; text-transform: uppercase; font-size: 11px; padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6; letter-spacing: 0.5px; }
                td { padding: 12px; border-bottom: 1px solid #e9ecef; color: #212529; vertical-align: top; }
                tr:nth-child(even) { background-color: #fbfbfc; }
                .status-badge { display: inline-block; padding: 3px 8px; border-radius: 12px; font-size: 10px; font-weight: bold; text-transform: uppercase; background: #e0f2f1; color: #00897b; border: 1px solid #b2dfdb; }
                .footer { margin-top: 40px; font-size: 10px; color: #adb5bd; text-align: center; border-top: 1px solid #e9ecef; padding-top: 10px; }
            </style>
            </head><body>
                <div class="header">
                    <h1 class="lab-title">MODERN DIAGNOSTICS CENTER</h1>
                    <div class="lab-sub">123 Health Avenue, Medical District • Ph: +1 (555) 123-4567 • www.medicalcenter.com</div>
                    <div class="doc-title">SAMPLE WORKLIST REPORT</div>
                </div>
                
                <div class="meta">
                    <div class="meta-col">
                        <span class="meta-label">Patient Lab Number</span>
                        <span class="meta-value">${labNo}</span>
                    </div>
                    <div class="meta-col">
                        <span class="meta-label">Worklist Date</span>
                        <span class="meta-value">${date}</span>
                    </div>
                    <div class="meta-col">
                        <span class="meta-label">Generated Time</span>
                        <span class="meta-value">${timeStr}</span>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="40%">Test / Investigation Name</th>
                            <th width="25%">Specimen Type</th>
                            <th width="15%">Collection Status</th>
                            <th width="15%">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><strong>Complete Blood Count (CBC)</strong><br><span style="font-size: 11px; color: #6c757d;">Haematology</span></td>
                            <td>EDTA Blood</td>
                            <td><span class="status-badge">Collected</span></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><strong>Liver Function Test (LFT)</strong><br><span style="font-size: 11px; color: #6c757d;">Biochemistry</span></td>
                            <td>Serum</td>
                            <td><span class="status-badge">Collected</span></td>
                            <td>Fasting sample</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td><strong>Routine Urine Examination</strong><br><span style="font-size: 11px; color: #6c757d;">Clinical Pathology</span></td>
                            <td>Urine</td>
                            <td><span class="status-badge">Collected</span></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="footer">
                    Printed automatically from Laboratory Information System (LIS) on ${date} at ${timeStr}
                </div>

                <script>
                    window.onload = () => { setTimeout(() => { window.print(); window.close(); }, 800); };
                <\/script>
            </body></html>
        `);
        printWindow.document.close();
    };
</script>
@endscript

</div>{{-- end single Livewire root --}}
