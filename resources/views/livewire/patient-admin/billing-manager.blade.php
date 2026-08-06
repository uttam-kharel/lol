<div class="animate-fade-in flex flex-col gap-4 h-full overflow-y-auto p-1 font-sans"
     x-data x-init="
        window.addEventListener('print-bill', event => {
            const url = event.detail.url;
            let f = document.getElementById('billing-print-frame');
            if (!f) { f = document.createElement('iframe'); f.id = 'billing-print-frame'; f.style.display = 'none'; document.body.appendChild(f); }
            f.src = url;
        });
     ">

    {{-- ── Stats row ─────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach([
            ['label' => "Today's Bills", 'value' => $stats['todayBills'], 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'primary'],
            ['label' => "Today's Revenue", 'value' => 'Rs. ' . number_format($stats['todayRevenue']), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.407 2.67 1L12 1.764M12 22.236l-2.67-2.764c.59-.593 1.56-1 2.67-1m0-8c-1.11 0-2.08-.407-2.67-1L12 14.236', 'color' => 'success'],
            ['label' => 'Pending Payments', 'value' => $stats['pending'], 'icon' => 'M12 6v6h4m6 0a10 10 0 11-20 0 10 10 0 0120 0z', 'color' => 'warning'],
            ['label' => 'Registered Patients', 'value' => $stats['totalPatients'], 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'info'],
        ] as $stat)
            <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex items-center gap-3 transition-all hover:shadow-sm">
                <x-ui.icon-chip :tone="$stat['color']" size="md" :icon="$stat['icon']" />
                <div class="min-w-0">
                    <div class="text-[9px] font-black uppercase tracking-widest text-base-content/40">{{ $stat['label'] }}</div>
                    <div class="text-lg font-black text-base-content tracking-tight truncate">{{ $stat['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Header + search ───────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-black text-base-content tracking-tight">Billing Counter</h2>
            <p class="text-[11px] text-base-content/50 font-semibold">All patients — quick bill with test prices, Nepali payment gateways &amp; dynamic QR.</p>
        </div>
        <div class="flex items-center gap-2">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search patient (name / UHID / phone)..."
                   class="input input-sm input-bordered rounded-xl text-xs font-semibold w-64" />
        </div>
    </div>

    {{-- ── Patients table ────────────────────────────────────────────────── --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-[10px] uppercase tracking-wider font-black text-base-content/40 border-b border-base-200 bg-base-200/40">
                        <th class="px-4">UHID</th>
                        <th class="px-4">Patient</th>
                        <th class="px-4">Phone</th>
                        <th class="px-4 text-center">Orders</th>
                        <th class="px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $patient)
                        <tr class="border-b border-base-100 hover:bg-base-200/30 transition-colors">
                            <td class="px-4 text-[11px] font-black text-base-content/60 whitespace-nowrap">{{ $patient->uhid }}</td>
                            <td class="px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-[10px] font-black shrink-0">{{ substr($patient->name, 0, 2) }}</div>
                                    <div>
                                        <div class="text-xs font-black text-base-content">{{ $patient->name }}</div>
                                        <div class="text-[9px] text-base-content/40 font-bold">{{ $patient->age }}y · {{ $patient->gender }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 text-[11px] font-semibold text-base-content/60">{{ $patient->phone ?: '—' }}</td>
                            <td class="px-4 text-center"><span class="badge badge-ghost badge-sm text-[9px] font-black">{{ $patient->lab_orders_count }}</span></td>
                            <td class="px-4 text-right whitespace-nowrap">
                                <button wire:click="openBilling({{ $patient->id }})"
                                        class="btn btn-xs btn-primary rounded-lg font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                                    Bill
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14 text-center text-sm text-base-content/40">
                                No patients found. <a wire:navigate href="{{ route('module.show', ['module' => 'patient-administration', 'submodule' => 'new']) }}" class="text-primary font-bold">Register a patient</a> first.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$patients" :per-page-options="[12, 24, 48, 100]" />
    </div>

    {{-- ── Billing modal ─────────────────────────────────────────────────── --}}
    @if($showBilling && $billingPatient)
    <div class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-base-content/30 backdrop-blur-sm"
         wire:click.self="closeBilling">
        <div class="bg-base-100 rounded-3xl shadow-2xl border border-base-200 w-full max-w-2xl overflow-hidden animate-fade-in max-h-[92vh] flex flex-col">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent shrink-0">
                <div>
                    <h3 class="text-sm font-black text-base-content tracking-tight">Bill — {{ $billingPatient->name }}</h3>
                    <p class="text-[10px] text-base-content/45 font-semibold mt-0.5">{{ $billingPatient->uhid }} · {{ $billingPatient->age }}y · {{ $billingPatient->phone ?: '—' }}</p>
                </div>
                <button wire:click="closeBilling" class="btn btn-ghost btn-sm btn-circle hover:rotate-90 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 space-y-4">
                {{-- Test selection --}}
                <div>
                    <label class="label px-0 py-0 pb-2">
                        <span class="text-[10px] font-black uppercase tracking-wider text-base-content/50">Select Tests (with price)</span>
                        <span class="text-[10px] font-black text-primary">Total: Rs. {{ number_format($billingTotal) }}</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-1.5 max-h-52 overflow-y-auto pr-1">
                        @foreach($tests as $test)
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border cursor-pointer transition-all
                                          {{ in_array($test->id, $selectedTests) ? 'border-primary/50 bg-primary/5' : 'border-base-200 hover:border-base-300' }}">
                                <input type="checkbox" value="{{ $test->id }}" wire:change="toggleTest({{ $test->id }})"
                                       {{ in_array($test->id, $selectedTests) ? 'checked' : '' }} class="checkbox checkbox-sm checkbox-primary" />
                                <div class="flex-1 min-w-0">
                                    <div class="text-[11px] font-bold text-base-content truncate">{{ $test->name }}</div>
                                    <div class="text-[9px] text-base-content/40 font-semibold">{{ $test->department->name ?? '' }} · {{ $test->method }}</div>
                                </div>
                                <span class="text-[11px] font-black text-base-content/70 whitespace-nowrap">Rs. {{ number_format($test->default_price ?? 0) }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedTests')<p class="text-[10px] text-error font-bold mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Payment method --}}
                <div>
                    <label class="label px-0 py-0 pb-2"><span class="text-[10px] font-black uppercase tracking-wider text-base-content/50">Payment Method</span></label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($paymentMethods as $method)
                            <button type="button" wire:click="$set('paymentMethod', '{{ $method }}')"
                                    class="px-3.5 py-2 rounded-xl text-[11px] font-black border transition-all
                                           {{ $paymentMethod === $method ? 'bg-primary text-primary-content border-primary shadow-sm' : 'bg-base-100 border-base-200 text-base-content/60 hover:text-base-content' }}">
                                {{ $method }}
                            </button>
                        @endforeach
                    </div>
                    @if(!in_array('Khalti', $paymentMethods) && !in_array('eSewa', $paymentMethods) && !in_array('IME Pay', $paymentMethods))
                        <p class="text-[9px] text-base-content/35 font-semibold mt-1.5">Enable a gateway in .env (KHALTI_ENABLED / ESEWA_ENABLED / IMEPAY_ENABLED) to accept digital payments.</p>
                    @endif
                </div>

                {{-- Billing meta --}}
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[9px] font-black uppercase tracking-wider text-base-content/50">Referred By</span></label>
                        <input type="text" wire:model="referredBy" class="input input-bordered w-full rounded-xl text-xs font-semibold h-9" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[9px] font-black uppercase tracking-wider text-base-content/50">Patient From</span></label>
                        <select wire:model="patientFromType" class="select select-bordered w-full rounded-xl text-xs font-semibold h-9">
                            <option value="OP">OPD</option><option value="IP">IPD</option><option value="ER">Emergency</option>
                        </select>
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[9px] font-black uppercase tracking-wider text-base-content/50">Specimen</span></label>
                        <select wire:model="specimenType" class="select select-bordered w-full rounded-xl text-xs font-semibold h-9">
                            <option value="Blood">Blood</option><option value="Urine">Urine</option><option value="Stool">Stool</option><option value="Serum">Serum</option><option value="Plasma">Plasma</option>
                        </select>
                    </div>
                </div>

                {{-- Result / QR + gateway handoff --}}
                @if($gatewayResult)
                    <div class="rounded-2xl border p-4 {{ ($gatewayResult['success'] ?? false) ? 'border-success/30 bg-success/5' : 'border-error/30 bg-error/5' }}"
                         x-data="{
                             redirectUrl: @js($gatewayResult['redirect_url'] ?? ''),
                             formAction: @js($gatewayResult['form_action'] ?? ''),
                             handled: false,
                             init() {
                                 if (this.handled) return;
                                 if (this.formAction) {
                                     this.handled = true;
                                     setTimeout(() => { const f = document.getElementById('lis-esewa-form'); if (f) f.submit(); }, 900);
                                 } else if (this.redirectUrl) {
                                     this.handled = true;
                                     setTimeout(() => { window.location.href = this.redirectUrl; }, 1500);
                                 }
                             }
                         }">
                        <div class="flex items-center gap-3">
                            <div class="flex-1">
                                <p class="text-xs font-black {{ ($gatewayResult['success'] ?? false) ? 'text-success' : 'text-error' }}">
                                    {{ $gatewayResult['message'] ?? 'Unknown result' }}
                                </p>
                                @if(!empty($gatewayResult['form_action']))
                                    <form id="lis-esewa-form" method="POST" action="{{ $gatewayResult['form_action'] }}">
                                        @foreach($gatewayResult['fields'] ?? [] as $fieldName => $fieldValue)
                                            <input type="hidden" name="{{ $fieldName }}" value="{{ $fieldValue }}" />
                                        @endforeach
                                    </form>
                                    <p class="text-[10px] text-base-content/50 font-semibold mt-1.5">Redirecting to {{ $paymentMethod }} to complete payment…</p>
                                @elseif(!empty($gatewayResult['redirect_url']))
                                    <p class="text-[10px] text-base-content/50 font-semibold mt-1.5">Redirecting to {{ $paymentMethod }} to complete payment…</p>
                                    <a href="{{ $gatewayResult['redirect_url'] }}"
                                       class="btn btn-sm btn-primary rounded-xl mt-2 text-[11px] font-bold">
                                        Continue to {{ $paymentMethod }} →
                                    </a>
                                @endif
                                @if($gatewayResult['paid'] ?? false)
                                    <p class="text-[10px] text-base-content/50 font-semibold mt-1.5">Payment recorded. Bill is ready to print.</p>
                                @endif
                            </div>
                            @if($qrDataUri)
                                <div class="shrink-0 text-center">
                                    <img src="{{ $qrDataUri }}" alt="Bill QR" class="w-28 h-28 rounded-xl border border-base-200 bg-white p-1" />
                                    <p class="text-[8px] text-base-content/40 font-black uppercase tracking-widest mt-1">Scan to verify</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <div class="px-5 py-4 border-t border-base-200 flex items-center justify-between shrink-0 bg-base-50">
                <div class="text-[11px] text-base-content/50 font-bold">
                    <span class="text-base-content text-sm font-black">Rs. {{ number_format($billingTotal) }}</span> payable
                </div>
                <div class="flex gap-2">
                    <button wire:click="closeBilling" class="btn btn-ghost btn-sm rounded-xl">Cancel</button>
                    <button wire:click="saveBill" wire:loading.attr="disabled"
                            class="btn btn-primary btn-sm rounded-xl px-5 text-xs font-bold">
                        <span wire:loading.remove wire:target="saveBill">Generate Bill</span>
                        <span wire:loading wire:target="saveBill" class="loading loading-spinner loading-xs"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
