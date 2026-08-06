<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 relative bg-base-200/30 p-2 font-sans" 
     x-data="{ mode: @entangle('mode'), showFilters: @entangle('showFilters'), activeTab: @entangle('activeTab'), showPortal: false }"
     x-init="
        window.addEventListener('print-bill', event => {
            const url = event.detail.url;
            let printFrame = document.getElementById('billing-print-frame');
            
            if (!printFrame) {
                printFrame = document.createElement('iframe');
                printFrame.id = 'billing-print-frame';
                printFrame.style.display = 'none';
                document.body.appendChild(printFrame);
            }
            
            printFrame.src = url;
            
            // The billing.print view has onload='window.print()', 
            // so it will trigger automatically when the iframe loads.
        });
     ">
    
    {{-- Loading Overlay --}}
    <div wire:loading class="absolute inset-0 z-50 flex items-center justify-center bg-base-100/50 backdrop-blur-sm rounded-2xl">
        <span class="loading loading-spinner text-primary loading-lg"></span>
    </div>

    @if($mode === 'list')
        {{-- 1. IDENTICAL TABS ROW --}}
        <div class="flex items-center justify-between gap-2 pb-1 shrink-0 border-base-200 w-full relative px-1">
            <div class="flex-1 flex items-center gap-3 overflow-x-auto no-scrollbar scroll-smooth relative" id="tabs-container">
                @foreach($counts as $label => $count)
                    <button
                        wire:click="$set('activeTab', '{{ $label }}')"
                        class="btn btn-sm shrink-0 font-black px-4 rounded-xl transition-all duration-300 ease-out active:scale-95 {{ $activeTab === $label ? 'bg-primary text-white shadow-lg shadow-primary/40 border-primary scale-105 ring-2 ring-primary/20 z-10' : 'bg-base-100 border border-base-300 text-base-content/70 hover:bg-base-200 hover:border-base-content/30 hover:text-base-content hover:scale-105' }}">
                        {{ $label }}
                        <span class="ml-1.5 px-1.5 py-0.5 rounded-md text-[9px] {{ $activeTab === $label ? 'bg-white/20 text-white' : 'bg-base-content/10 text-base-content/40' }} font-black">{{ $count }}</span>
                    </button>
                @endforeach
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <button wire:click="createNew" class="btn btn-sm btn-primary h-8 min-h-8 px-5 rounded-lg font-black text-[10px] gap-2 shadow-lg shadow-primary/30 hover:scale-105 active:scale-95 transition-all uppercase tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12h14"/></svg>
                    New Patient
                </button>
            </div>
        </div>

        {{-- 2. IDENTICAL HEADER / FILTER CARD --}}
        <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all p-2 flex flex-col gap-1.5 relative overflow-hidden z-20">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
            
            <div class="flex flex-wrap items-center justify-between gap-2 px-1 z-10 relative">
                <div class="flex items-center gap-3">
                    <div class="flex flex-col">
                        <h1 class="text-sm font-black text-base-content tracking-tight uppercase leading-none">Patient Directory</h1>
                        <p class="text-[9px] font-bold text-base-content/30 uppercase tracking-[0.2em] mt-1">Hospital Administration Records</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-2.5 px-3 py-1.5 bg-base-200/50 rounded-xl border border-base-300/50">
                        <div class="flex items-center gap-1.5">
                            <label class="text-xs font-bold text-base-content/60">From</label>
                            <input type="date" wire:model.live="fromDate" class="bg-transparent border-none text-xs font-semibold text-base-content/70 focus:ring-0 p-0 w-24">
                        </div>
                        <div class="w-px h-3 bg-base-300"></div>
                        <div class="flex items-center gap-1.5">
                            <label class="text-xs font-bold text-base-content/60">To</label>
                            <input type="date" wire:model.live="toDate" class="bg-transparent border-none text-xs font-semibold text-base-content/70 focus:ring-0 p-0 w-24">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Multi Filter Row (Exact Investigation Match) -->
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-[1fr_1fr_1fr_1fr_auto] gap-2 items-end z-10 relative mt-1 border-t border-base-200/50 pt-2">
                <div class="group">
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Identifier No</label>
                    <input type="text" wire:model.live.debounce.300ms="identifierNo" placeholder="UHID / Visit ID" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-base-100 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                </div>
                <div class="group">
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Name / Phone</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Patient..." class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-base-100 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                </div>
                <div class="group">
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Scheme</label>
                    <select wire:model.live="filterScheme" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-base-100 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                        <option value="">All Schemes</option>
                        <option value="GEN">General</option>
                        <option value="INS">Insurance</option>
                    </select>
                </div>
                <div class="group">
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Department</label>
                    <select wire:model.live="department" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-base-100 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept) <option value="{{ $dept }}">{{ $dept }}</option> @endforeach
                    </select>
                </div>
                <div class="w-full lg:w-32">
                    <button class="btn btn-sm btn-primary hover:brightness-110 border-none text-primary-content font-bold h-8 min-h-8 px-4 rounded-lg shadow-lg shadow-primary/30 w-full group transition-all hover:scale-105 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        {{-- 3. IDENTICAL MAIN TABLE VIEW --}}
        <div class="flex-1 min-h-0 flex flex-col w-full relative pt-2">
            <div class="flex-1 min-h-0 bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col transition-all hover:shadow-[0_4px_25px_-4px_rgba(0,0,0,0.1)]">
                <div class="flex-1 overflow-auto no-scrollbar">
                    <table class="table table-md w-full border-separate border-spacing-0">
                        <thead class="bg-base-200/50 sticky top-0 z-10">
                            <tr>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 py-4 border-b border-base-200">UHID / Visit info</th>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 border-b border-base-200">Patient Details</th>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 border-b border-base-200">Age / Sex / Contact</th>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 border-b border-base-200">Visit Info</th>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 text-center border-b border-base-200">Status</th>
                                <th class="text-[10px] font-bold uppercase tracking-widest text-base-content/40 px-6 text-center border-b border-base-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-base-100">
                            @forelse($patients as $patient)
                                <tr class="hover:bg-primary/5 transition-all group/row cursor-pointer" wire:click="edit({{ $patient->id }})">
                                    <td class="px-6 py-3">
                                        <div class="flex flex-col">
                                            <span class="text-xs font-black text-primary tracking-tight">{{ $patient->uhid }}</span>
                                            <span class="text-[9px] font-black text-base-content/20 uppercase tracking-[0.2em] mt-0.5">{{ $patient->created_at->format('d M, h:i A') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-primary/5 flex items-center justify-center text-primary font-black text-[10px] border border-primary/10 shadow-inner group-hover/row:scale-110 transition-transform">
                                                {{ substr($patient->name, 0, 2) }}
                                            </div>
                                            <div class="flex flex-col leading-tight">
                                                <span class="text-xs font-black text-base-content group-hover/row:text-primary transition-colors">{{ $patient->name }}</span>
                                                <span class="text-[9px] font-black text-base-content/30 uppercase tracking-widest">{{ $patient->scheme ?? 'General' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6">
                                        <div class="flex flex-col gap-0.5">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-xs font-black text-base-content/70 uppercase leading-none">{{ $patient->age }}</span>
                                                <span class="w-1 h-1 rounded-full bg-base-300"></span>
                                                <span class="text-xs font-black text-base-content/40 uppercase leading-none">{{ $patient->gender }}</span>
                                            </div>
                                            <span class="text-[10px] font-black text-base-content/20 tracking-wider font-semibold">{{ $patient->phone ?? '-- --- -- --' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6">
                                        <div class="flex flex-col leading-tight">
                                            <span class="text-[11px] font-black text-base-content/70">Consultation</span>
                                            <span class="text-[9px] font-black text-base-content/30 uppercase tracking-widest mt-0.5">Self Referral</span>
                                        </div>
                                    </td>
                                    <td class="px-6 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full bg-success/10 text-success text-[10px] font-bold uppercase tracking-widest scale-95">Registered</span>
                                    </td>
                                    <td class="px-6">
                                        <div class="flex items-center justify-center gap-2" @click.stop>
                                            <button wire:click="openBilling({{ $patient->id }})" class="btn btn-xs h-7 rounded-lg border-none bg-primary/10 text-primary hover:bg-primary hover:text-white font-bold px-3 transition-all hover:scale-105 active:scale-95">
                                                BILLING
                                            </button>
                                            <button wire:click="edit({{ $patient->id }})" class="btn btn-xs btn-circle btn-ghost h-7 w-7 hover:bg-base-200 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-20 text-center opacity-30 font-bold">No records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-pagination :paginator="$patients" />
            </div>
        </div>
    @else
        {{-- HIS-Standard Registration Form --}}
        <div class="flex flex-col h-full bg-base-100 rounded-2xl border border-base-200 shadow-xl overflow-hidden animate-scale-in font-sans">
            <!-- Top Action Header -->
            <div class="px-6 py-3 bg-base-50 border-b border-base-200 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-4">
                    <button wire:click="$set('mode', 'list')" class="btn btn-circle btn-ghost btn-sm hover:bg-base-200 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <div>
                        <h2 class="text-sm font-black text-base-content uppercase tracking-tight flex items-center gap-2">
                            <span>{{ $isEditing ? 'Update Record' : 'Direct Intake' }}</span>
                            @if($uhid) <span class="bg-primary/10 text-primary px-2 py-0.5 rounded text-[10px] font-black">{{ $uhid }}</span> @endif
                        </h2>
                        <p class="text-[9px] font-black text-base-content/20 uppercase tracking-[0.2em] mt-0.5">Patient Information System</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button wire:click="resetFields" class="btn btn-sm h-8 px-5 rounded-lg border border-base-300 bg-white text-base-content/60 font-bold text-xs uppercase tracking-widest hover:bg-base-100">Clear</button>
                    <button wire:click="save" class="btn btn-sm h-8 px-8 rounded-lg btn-primary font-bold text-xs uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-105 active:scale-95 transition-all">Complete Save</button>
                </div>
            </div>

            <div class="flex-1 flex overflow-hidden">
                <!-- Registration Sections -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6 no-scrollbar">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="h-px flex-1 bg-primary/10"></div>
                        <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">01 Registration Details</span>
                        <div class="h-px flex-1 bg-primary/10"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Patient ID</label>
                            <input type="text" wire:model="uhid" disabled class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-primary/80 bg-base-100">
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Enrollment Type</label>
                            <select wire:model="scheme" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                <option value="">GENERAL STAFF</option><option value="INS">INSURANCE PRIVILEGE</option><option value="GOVT">GOVERNMENT AID</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 mt-8 mb-2">
                        <div class="h-px flex-1 bg-primary/10"></div>
                        <span class="text-[10px] font-black text-primary uppercase tracking-[0.3em] shrink-0">02 Personal Particulars</span>
                        <div class="h-px flex-1 bg-primary/10"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3">
                        <div class="col-span-1 md:col-span-2 group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Full Legal Name *</label>
                            <div class="flex gap-2">
                                <select wire:model="title" class="select select-sm border-base-300 h-8 min-h-8 rounded-lg text-[11px] font-semibold w-24 bg-white">
                                    @foreach($titles as $t) <option value="{{ $t }}">{{ $t }}</option> @endforeach
                                </select>
                                <input type="text" wire:model="firstName" placeholder="First Name" class="input input-sm border-base-300 flex-1 h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content focus:border-primary transition-all {{ $errors->has('firstName') ? 'border-error' : '' }}">
                                <input type="text" wire:model="lastName" placeholder="Last Name" class="input input-sm border-base-300 flex-1 h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content focus:border-primary transition-all {{ $errors->has('lastName') ? 'border-error' : '' }}">
                            </div>
                            @error('firstName') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                            @error('lastName') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Biological Sex</label>
                            <select wire:model="gender" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                <option value="M">MALE</option><option value="F">FEMALE</option><option value="O">OTHER</option>
                            </select>
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Age Details *</label>
                            <div class="flex gap-1.5">
                                <input type="text" wire:model.live.debounce.300ms="age" placeholder="35" inputmode="numeric"
                                       class="input input-sm border-base-300 flex-1 h-8 min-h-8 rounded-lg text-[11px] font-bold text-primary focus:border-primary transition-all {{ $errors->has('age') ? 'border-error' : '' }}">
                                <select wire:model="ageUnit" class="select select-sm border-base-200 bg-base-200 w-16 h-8 min-h-8 rounded-lg text-[9px] font-bold">
                                    <option value="Y">YRS</option><option value="M">MOS</option><option value="D">DYS</option>
                                </select>
                            </div>
                            @error('age') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                            <p class="text-[9px] font-semibold text-base-content/30 mt-1 px-1">e.g. 35, 2M, 10D — DOB auto-fills below</p>
                        </div>
                        <div class="group lg:col-span-1">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Primary Contact *</label>
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[9px] font-bold text-base-content/30">+977</span>
                                <input type="text" wire:model="phone" inputmode="tel" class="input input-sm border-base-300 w-full h-8 min-h-8 pl-10 rounded-lg text-[11px] font-semibold text-base-content focus:border-primary transition-all {{ $errors->has('phone') ? 'border-error' : '' }}">
                            </div>
                            @error('phone') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Email ID</label>
                            <input type="email" wire:model="email" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white {{ $errors->has('email') ? 'border-error' : '' }}">
                            @error('email') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">DOB (AD — auto from age)</label>
                            <input type="date" wire:model.live.debounce.300ms="dobAD" max="{{ now()->format('Y-m-d') }}"
                                   class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white {{ $errors->has('dobAD') ? 'border-error' : '' }}">
                            @error('dobAD') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">DOB (Nepali BS)</label>
                            <input type="text" wire:model="dobBS" placeholder="YYYY-MM-DD (BS)" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4">
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Marital Status</label>
                            <select wire:model="maritalStatus" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                <option value="">- SELECT STATUS -</option>
                                @foreach($maritalStatuses as $s) <option value="{{ $s }}">{{ strtoupper($s) }}</option> @endforeach
                            </select>
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Is this a real date of birth?</label>
                            <div class="flex items-center gap-3 h-8 px-1">
                                <label class="flex items-center gap-1.5 text-[10px] font-bold text-base-content/60 cursor-pointer">
                                    <input type="radio" wire:model="isRealDOB" value="1" class="radio radio-xs radio-primary" /> Real DOB
                                </label>
                                <label class="flex items-center gap-1.5 text-[10px] font-bold text-base-content/60 cursor-pointer">
                                    <input type="radio" wire:model="isRealDOB" value="0" class="radio radio-xs radio-primary" /> Approximate
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Portal login — collapsed by default; credentials are auto-generated --}}
                    <div class="mt-8 border border-base-200 rounded-2xl overflow-hidden">
                        <button type="button" @click="showPortal = !showPortal"
                                class="w-full flex items-center justify-between px-4 py-3 bg-base-100 hover:bg-base-200/50 transition-colors">
                            <div class="flex items-center gap-2.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <span class="text-[10px] font-bold text-base-content/60 uppercase tracking-[0.2em]">Patient Portal Login <span class="text-base-content/30 normal-case">(optional — auto-generated)</span></span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/30 transition-transform duration-200" :class="showPortal ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div x-show="showPortal" x-collapse class="border-t border-base-200 bg-base-50/40 p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Portal Username</label>
                                    @if($isEditing)
                                        {{-- Read-only on edit: renaming would orphan the portal account's existing reports --}}
                                        <input type="text" wire:model="portalUsername" disabled placeholder="Auto from phone" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/40 bg-base-200">
                                    @else
                                        <input type="text" wire:model="portalUsername" placeholder="Auto from phone" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                    @endif
                                </div>
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Portal Password</label>
                                    <div class="flex gap-1.5">
                                        <input type="text" wire:model="portalPassword" placeholder="Auto-generated" class="input input-sm border-base-300 flex-1 h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white {{ $errors->has('portalPassword') ? 'border-error' : '' }}">
                                        @if($isEditing)
                                            <button wire:click="regeneratePortalPassword" title="Generate new password" class="btn btn-sm h-8 min-h-8 px-3 rounded-lg border border-primary/30 text-primary bg-primary/5 hover:bg-primary/10 font-bold text-[10px] uppercase tracking-widest">Regen</button>
                                        @endif
                                    </div>
                                    @error('portalPassword') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="group">
                                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Note</label>
                                    <div class="text-[10px] font-semibold text-base-content/40 bg-base-200/50 rounded-lg px-3 py-2 h-8 flex items-center">
                                        Leave blank — generated &amp; shown after save.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 mt-8 mb-2">
                        <div class="h-px flex-1 bg-primary/10"></div>
                        <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">03 Residency Information</span>
                        <div class="h-px flex-1 bg-primary/10"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3">
                        <div class="lg:col-span-2 group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Street Address / Tole</label>
                            <input type="text" wire:model="address" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Province</label>
                            <select wire:model="state" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                <option value="">KOSHI</option><option value="MADHESH">MADHESH</option><option value="BAGMATI">BAGMATI</option>
                            </select>
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">District</label>
                            <select wire:model="district" class="select select-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                                <option value="">KATHMANDU</option><option value="LALITPUR">LALITPUR</option><option value="BHAKTAPUR">BHAKTAPUR</option>
                            </select>
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Municipality</label>
                            <input type="text" wire:model="municipality" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white">
                        </div>
                        <div class="group">
                            <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Ward No</label>
                            <input type="number" min="0" max="999" wire:model="wardNo" class="input input-sm border-base-300 w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 bg-white {{ $errors->has('wardNo') ? 'border-error' : '' }}">
                            @error('wardNo') <p class="text-[9px] font-bold text-error mt-1 px-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Registration Fee & Billing Sidebar -->
                <div class="w-80 bg-base-50/50 border-l border-base-200 flex flex-col shrink-0 font-sans">
                    <div class="p-5 border-b border-base-200 bg-white shadow-sm flex items-center justify-between">
                        <span class="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">Billing Summary</span>
                        <div class="w-7 h-7 rounded-lg bg-primary/5 flex items-center justify-center text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        </div>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto p-5 space-y-3 no-scrollbar">
                        <div class="bg-base-100 border border-base-200 rounded-xl p-3 shadow-sm hover:border-primary/40 transition-all cursor-pointer group">
                            <div class="flex items-center justify-between">
                                <span class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">OPD Charge</span>
                                <input type="checkbox" checked class="checkbox checkbox-xs rounded checkbox-primary">
                            </div>
                            <div class="text-base font-bold text-base-content mt-0.5 flex items-center gap-2">
                                <span>Rs.</span>
                                <input type="number" wire:model.live="opdCharge" class="bg-transparent border-none p-0 w-24 focus:ring-0 text-base font-bold text-base-content">
                            </div>
                        </div>

                        <div class="bg-base-100 border border-base-200 rounded-xl p-3 shadow-sm hover:border-primary/40 transition-all cursor-pointer group">
                            <div class="flex items-center justify-between">
                                <span class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Registration</span>
                                <input type="checkbox" checked class="checkbox checkbox-xs rounded checkbox-primary">
                            </div>
                            <div class="text-base font-bold text-base-content mt-0.5 flex items-center gap-2">
                                <span>Rs.</span>
                                <input type="number" wire:model.live="registrationFee" class="bg-transparent border-none p-0 w-24 focus:ring-0 text-base font-bold text-base-content">
                            </div>
                        </div>

                        <div class="bg-primary/5 border border-primary/20 rounded-xl p-4 mt-2 space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-[9px] font-bold text-primary uppercase tracking-[0.2em]">Net Payable</span>
                                <span class="text-xl font-bold text-base-content tracking-tighter">Rs. {{ number_format($netPayable, 2) }}</span>
                            </div>
                            <div class="form-control">
                                <label class="label pt-0 pb-1 px-1"><span class="label-text text-[9px] font-bold text-primary/60 uppercase tracking-widest">Received Cash</span></label>
                                <input type="text" placeholder="0.00" class="input input-sm h-8 border-base-300 w-full rounded-lg text-sm font-bold text-primary text-right pr-3 focus:border-primary transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="p-5 border-t border-base-200 bg-white">
                        <button wire:click="save" class="btn btn-primary btn-block h-10 rounded-lg font-bold text-[11px] uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2 group">
                            <span>Register Case</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 group-hover:translate-x-1 duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Portal Credentials Modal --}}
    @if($showPortalCredentials)
        @php
            $portalPublicUrl = rtrim((string) (config('services.lab_report.public_url') ?: config('services.lab_report.base_url')), '/');
            $credPrintFaces = '';
            foreach ([400, 600, 700] as $cpw) {
                try {
                    $credPrintFaces .= "@font-face{font-family:'Poppins';font-weight:{$cpw};src:url('" . \Illuminate\Support\Facades\Vite::asset('resources/fonts/poppins/poppins-v24-latin-' . $cpw . '.woff2') . "') format('woff2')}";
                } catch (\Throwable $e) {}
            }

            // Built before @json so the plaintext password stays out of URLs/session
            $portalSlipData = [
                'patientName' => $patientName ?: 'Patient',
                'uhid' => $uhid,
                'ageGender' => trim(($age ?? '') . ' / ' . ($gender ?? '')),
                'username' => $portalUsername,
                'password' => $portalPassword,
                'portalUrl' => $portalPublicUrl,
                'date' => now()->format('d M Y, h:i A'),
            ];
        @endphp

        {{-- Hidden JSON payload consumed by printPortalCredentials() — keeps the
             plaintext password out of URLs and the server-side session. --}}
        <div id="portal-cred-slip" class="hidden" aria-hidden="true"
             data-json='@json($portalSlipData)'></div>

        <div class="modal modal-open" style="background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px);" wire:key="portal-creds-modal">
            <div class="modal-box max-w-md p-0 overflow-hidden bg-base-100 rounded-2xl shadow-2xl border border-white/20 font-sans">
                <div class="px-6 py-4 border-b border-base-200 flex justify-between items-center bg-base-50">
                    <div>
                        <span class="text-[9px] font-black text-primary uppercase tracking-[0.2em] mb-0.5 block">Patient Portal Access</span>
                        <h3 class="text-sm font-black text-base-content tracking-tight uppercase">{{ $patientName ?: 'Patient' }}</h3>
                    </div>
                    <button wire:click="closePortalCredentials" class="btn btn-circle btn-ghost btn-sm hover:bg-base-200 transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                </div>

                <div class="p-6 space-y-4">
                    @if($portalSyncSuccess)
                        <div class="flex items-center gap-2 bg-success/10 text-success px-4 py-3 rounded-xl text-xs font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            {{ $portalSyncMessage ?: 'Account created on patient portal.' }}
                        </div>
                    @else
                        <div class="flex items-center gap-2 bg-warning/10 text-warning px-4 py-3 rounded-xl text-xs font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            {{ $portalSyncMessage ?: 'Portal sync pending.' }}
                        </div>
                    @endif

                    <div class="space-y-3">
                        <div class="flex items-center justify-between bg-base-200/50 border border-base-200 rounded-xl px-4 py-3">
                            <div>
                                <span class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Username</span>
                                <p class="text-sm font-black text-base-content tracking-wide">{{ $portalUsername }}</p>
                            </div>
                            <button onclick="navigator.clipboard.writeText('{{ $portalUsername }}')" class="btn btn-xs btn-ghost hover:bg-base-300/50 text-base-content/50 font-bold">Copy</button>
                        </div>
                        <div class="flex items-center justify-between bg-base-200/50 border border-base-200 rounded-xl px-4 py-3">
                            <div>
                                <span class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Password</span>
                                <p class="text-sm font-black text-base-content tracking-wide">{{ $portalPassword }}</p>
                            </div>
                            <button onclick="navigator.clipboard.writeText('{{ $portalPassword }}')" class="btn btn-xs btn-ghost hover:bg-base-300/50 text-base-content/50 font-bold">Copy</button>
                        </div>
                    </div>

                    <div class="text-[10px] font-semibold text-base-content/40 leading-relaxed bg-info/5 border border-info/20 rounded-xl px-4 py-3 break-all">
                        Share these credentials with the patient. They log in at
                        <span class="text-primary font-bold">{{ $portalPublicUrl }}</span> to view their results.
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ $portalPublicUrl }}" target="_blank" rel="noopener" class="btn btn-ghost h-9 min-h-9 px-4 rounded-lg font-bold text-[10px] uppercase tracking-widest text-base-content/50 hover:text-primary hover:bg-primary/5 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            Open Portal
                        </a>
                        <div class="flex items-center gap-2">
                            <button onclick="printPortalCredentials()" class="btn btn-ghost border border-base-300 h-9 min-h-9 px-4 rounded-lg font-bold text-[10px] uppercase tracking-widest text-base-content/60 hover:bg-base-200 hover:scale-[1.02] active:scale-95 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z"/></svg>
                                Print Credentials
                            </button>
                            <button wire:click="closePortalCredentials" class="btn btn-primary h-9 min-h-9 px-8 rounded-lg font-bold text-[11px] uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        window.printPortalCredentials = function () {
            const host = document.getElementById('portal-cred-slip');
            if (!host) { return; }
            let data = {};
            try { data = JSON.parse(host.getAttribute('data-json') || '{}'); } catch (e) {}

            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
            const faces = {!! json_encode($credPrintFaces ?? '') !!};

            const html = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Portal Credentials — ${esc(data.patientName)}</title>
<style>
${faces}
* { box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; font-size: 13px; color: #1f2937; margin: 0; padding: 48px; background: #fff; }
.slip { max-width: 540px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 14px; padding: 34px; }
.brand { text-align: center; border-bottom: 2px solid #f05216; padding-bottom: 12px; margin-bottom: 22px; }
.brand h1 { margin: 0; font-size: 18px; color: #f05216; letter-spacing: 2px; text-transform: uppercase; font-weight: 700; }
.brand p { margin: 2px 0 0; font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: 2px; }
.brand .doc { margin-top: 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #111827; }
.meta { display: flex; justify-content: space-between; gap: 16px; font-size: 11px; color: #64748b; margin-bottom: 22px; }
.meta b { color: #111827; font-size: 13px; }
.portal { background: #fdf4f1; border: 1px solid #fbe3d9; border-radius: 10px; padding: 12px 16px; font-size: 11px; color: #c2410c; font-weight: 600; margin-bottom: 20px; }
.portal small { display: block; color: #9a3412; font-weight: 400; margin-top: 2px; }
.field { border: 1px dashed #cbd5e1; border-radius: 10px; padding: 14px 16px; margin-bottom: 14px; }
.field .label { font-size: 9px; text-transform: uppercase; letter-spacing: 2px; color: #94a3b8; font-weight: 600; }
.field .value { font-size: 19px; font-weight: 700; color: #111827; letter-spacing: 1px; margin-top: 4px; font-family: ui-monospace, Menlo, Consolas, monospace; }
.note { font-size: 10px; color: #94a3b8; line-height: 1.7; border-top: 1px solid #eef2f7; padding-top: 14px; }
.footer { margin-top: 22px; text-align: center; font-size: 9px; color: #b6c2d1; }
@media print { body { padding: 0; } .slip { border: none; } .no-print { display: none; } }
</style>
</head>
<body>
<div class="slip">
    <div class="brand">
        <h1>LIS &middot; Health Services</h1>
        <p>Laboratory Information System</p>
        <div class="doc">Patient Portal Login Credentials</div>
    </div>
    <div class="meta">
        <span><b>${esc(data.patientName)}</b><br>${esc(data.uhid)} &middot; ${esc(data.ageGender)}</span>
        <span>Generated<br>${esc(data.date)}</span>
    </div>
    <div class="portal">Portal address: ${esc(data.portalUrl)}<small>Visit this address to log in and view lab reports.</small></div>
    <div class="field"><div class="label">Portal Username</div><div class="value">${esc(data.username)}</div></div>
    <div class="field"><div class="label">Portal Password</div><div class="value">${esc(data.password)}</div></div>
    <div class="note">Share these credentials with the patient. Keep them safe — they grant access to laboratory results on the public report site.</div>
    <div class="footer">This is a computer generated slip and does not require a signature.</div>
</div>
<div class="no-print" style="position: fixed; bottom: 20px; right: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #f05216; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-family: Poppins, sans-serif;">Print Again</button>
    <button onclick="window.close()" style="padding: 10px 20px; background: #eee; color: #333; border: none; border-radius: 5px; cursor: pointer; margin-left: 8px; font-family: Poppins, sans-serif;">Close Window</button>
</div>
</body>
</html>`;

            const w = window.open('', '_blank', 'width=720,height=920');
            if (!w) { alert('Please allow pop-ups to print the credentials.'); return; }
            w.document.write(html);
            w.document.close();
            w.focus();
            setTimeout(() => w.print(), 350);
        };
    </script>

    {{-- Billing Modal --}}
    <div class="modal {{ $showBillingModal ? 'modal-open' : '' }}" style="background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px);">
        <div class="modal-box max-w-5xl p-0 overflow-hidden bg-base-100 rounded-2xl shadow-2xl border border-white/20 font-sans">
            <div class="flex flex-col md:flex-row h-[550px]">
                <div class="flex-1 flex flex-col bg-base-100">
                    <div class="px-6 py-4 border-b border-base-200 flex justify-between items-center bg-base-50">
                        <div>
                            <span class="text-[9px] font-black text-primary uppercase tracking-[0.2em] mb-0.5 block">Order Entry</span>
                            <h3 class="text-sm font-black text-base-content tracking-tight uppercase">{{ $billingPatient->name ?? '---' }}</h3>
                        </div>
                        <button wire:click="closeBilling" class="btn btn-circle btn-ghost btn-sm hover:bg-base-200 transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto p-5 space-y-6 no-scrollbar">
                        @foreach(\App\Models\Test::with('department')->get()->groupBy(fn($t) => $t->department->name ?? 'GENERAL') as $deptName => $deptTests)
                            <div class="space-y-3">
                                <div class="flex items-center gap-3">
                                    <span class="text-[10px] font-black text-primary/40 uppercase tracking-[0.3em] shrink-0">{{ $deptName }}</span>
                                    <div class="h-px bg-base-200 flex-1"></div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                    @foreach($deptTests as $test)
                                        <div wire:click="toggleTest({{ $test->id }})" 
                                             class="p-3.5 rounded-xl border-2 transition-all cursor-pointer flex flex-col group/test {{ in_array($test->id, $selectedTests) ? 'border-primary bg-primary/5 scale-[1.01] shadow-sm' : 'border-base-200 hover:border-primary/30 hover:bg-base-50' }}">
                                            <div class="flex items-start justify-between mb-0.5">
                                                <span class="text-[10.5px] font-black text-base-content uppercase group-hover/test:text-primary transition-colors leading-tight">{{ $test->name }}</span>
                                                <div class="w-3.5 h-3.5 rounded-full border border-base-300 flex items-center justify-center transition-all {{ in_array($test->id, $selectedTests) ? 'bg-primary border-primary text-white' : '' }}">
                                                    @if(in_array($test->id, $selectedTests)) <svg xmlns="http://www.w3.org/2000/svg" class="w-2 h-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4"><path d="M20 6 9 17l-5-5"/></svg> @endif
                                                </div>
                                            </div>
                                            <span class="text-[9px] font-bold text-base-content/40">Rs. {{ number_format($test->default_price ?? 0, 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="w-72 bg-base-50 flex flex-col border-l border-base-200 shrink-0">
                    <div class="p-5 border-b border-base-200 bg-white">
                        <span class="text-[9px] font-bold text-primary uppercase tracking-[0.2em]">Investigation Basket</span>
                    </div>
                    <div class="flex-1 overflow-y-auto p-4 space-y-2.5 no-scrollbar">
                        @forelse($selectedTests as $sId)
                            @php $t = collect($availableTests)->firstWhere('id', $sId); @endphp
                            <div class="flex flex-col p-2.5 rounded-xl bg-white border border-base-200 shadow-sm animate-scale-in">
                                <span class="text-[10.5px] font-black text-base-content leading-tight uppercase">{{ $t['name'] }}</span>
                                <span class="text-[9px] font-black text-primary mt-0.5">Rs. {{ number_format($t['default_price'] ?? 0, 2) }}</span>
                            </div>
                        @empty
                            <div class="h-full flex items-center justify-center opacity-20 py-20 font-bold text-[9px] tracking-widest uppercase">NO TESTS SELECTED</div>
                        @endforelse
                    </div>
                    <div class="p-5 border-t border-base-200 bg-white space-y-4">
                        <div class="flex justify-between items-center bg-primary p-4 rounded-xl shadow-lg ring-2 ring-primary/5">
                            <span class="text-[9px] font-bold text-white/50 uppercase tracking-widest">Net Pay</span>
                            <span class="text-xl font-black text-white tracking-tighter">Rs. {{ number_format($this->billingTotal, 2) }}</span>
                        </div>
                        <button wire:click="saveBilling" {{ count($selectedTests) === 0 ? 'disabled' : '' }} class="btn btn-primary btn-block h-10 rounded-lg font-bold text-[10px] uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">Submit Order</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
