<div class="animate-fade-in flex flex-col gap-4">

    {{-- ── Header: date navigation + doctor picker ─────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3 bg-base-100 rounded-2xl border border-base-200 shadow-sm px-4 py-3">
        <div class="flex items-center gap-2">
            <button wire:click="prevDay" title="Previous day" class="btn btn-ghost btn-sm btn-circle border border-base-200 hover:border-primary/40 hover:text-primary transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button wire:click="nextDay" title="Next day" class="btn btn-ghost btn-sm btn-circle border border-base-200 hover:border-primary/40 hover:text-primary transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="text-sm font-semibold text-base-content px-2">{{ $dateLabel }}</div>
            @if($isToday)<span class="badge badge-primary badge-sm text-[10px] font-bold">TODAY</span>@endif
            @if($isPastDate)<span class="badge badge-warning badge-sm text-[10px] font-bold">PAST DATE — VIEW ONLY</span>@endif
            <button wire:click="today" class="btn btn-ghost btn-xs rounded-lg text-primary font-semibold">Today</button>
        </div>

        <div class="flex items-center gap-2">
            <select wire:model="doctorId"
                    class="select select-sm select-bordered rounded-xl bg-base-100 text-xs font-semibold">
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}">{{ $doc->name }} · {{ $doc->specialization }}</option>
                @endforeach
            </select>

            <div class="flex bg-base-100 border border-base-200 rounded-xl p-0.5">
                <button wire:click="setView('grid')"
                        class="px-3 py-1.5 text-[11px] font-semibold rounded-lg transition-all {{ $view === 'grid' ? 'bg-primary text-primary-content shadow-sm' : 'text-base-content/50 hover:text-base-content' }}">
                    Slot Grid
                </button>
                <button wire:click="setView('queue')"
                        class="px-3 py-1.5 text-[11px] font-semibold rounded-lg transition-all {{ $view === 'queue' ? 'bg-primary text-primary-content shadow-sm' : 'text-base-content/50 hover:text-base-content' }}">
                    Smart Queue
                </button>
            </div>
        </div>
    </div>

    @if(!$doctor)
        <x-layout.card>
            <p class="text-sm text-base-content/50">No active doctors configured. <a wire:navigate href="{{ route('module.show', ['module' => 'opd', 'submodule' => 'doctors']) }}" class="text-primary font-semibold">Add a doctor</a> first.</p>
        </x-layout.card>
    @else

        {{-- ── STATS STRIP ─────────────────────────────────────────────────── --}}
        <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-8 gap-2.5">
            @php
                $stats = [
                    ['label' => 'Booked', 'count' => $statusCounts->get('Booked', 0), 'tone' => 'info', 'icon' => 'calendar'],
                    ['label' => 'Arrived', 'count' => $statusCounts->get('Arrived', 0), 'tone' => 'primary', 'icon' => 'user-check'],
                    ['label' => 'In Consult', 'count' => $statusCounts->get('In Consultation', 0), 'tone' => 'secondary', 'icon' => 'clock'],
                    ['label' => 'Completed', 'count' => $statusCounts->get('Completed', 0), 'tone' => 'success', 'icon' => 'check-circle'],
                    ['label' => 'No Show', 'count' => $statusCounts->get('No Show', 0), 'tone' => 'warning', 'icon' => 'alert-circle'],
                    ['label' => 'Cancelled', 'count' => $statusCounts->get('Cancelled', 0), 'tone' => 'error', 'icon' => 'x'],
                    ['label' => 'Capacity', 'count' => $capacityPercent . '%', 'tone' => 'neutral', 'icon' => 'bar-chart'],
                    ['label' => 'Follow-ups', 'count' => $followUpsDueToday + $followUpsOverdue, 'tone' => 'accent', 'icon' => 'repeat'],
                ];
            @endphp
            @foreach($stats as $stat)
                <div wire:key="stat-{{ $stat['label'] }}" class="bg-base-100 rounded-xl border border-base-200 shadow-sm px-3 py-2.5 flex items-center gap-2.5 transition-all hover:shadow-md hover:-translate-y-0.5">
                    <x-ui.icon-chip :tone="$stat['tone']" size="sm" :name="$stat['icon']" />
                    <div class="min-w-0">
                        <div class="text-base font-bold text-base-content leading-none tabular-nums">{{ $stat['count'] }}</div>
                        <div class="text-[9px] font-semibold text-base-content/40 uppercase tracking-wider mt-0.5 truncate">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($view === 'grid')
            {{-- ── UP NEXT (top of the smart queue) ─────────────────────────── --}}
            @if($nextUp)
                @php $nu = $nextUp['appointment']; $ns = $nextUp['score']; $nf = $nextUp['factors']; @endphp
                <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 flex items-center gap-4 relative overflow-hidden">
                    <div class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-primary to-secondary"></div>
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-sm font-bold shrink-0
                        {{ $ns >= 60 ? 'bg-error/10 text-error' : ($ns >= 30 ? 'bg-warning/10 text-warning' : 'bg-success/10 text-success') }}">
                        {{ $ns }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="badge badge-success badge-sm text-[9px] font-bold">UP NEXT</span>
                            <span class="text-sm font-bold text-base-content truncate">#{{ $nu->token_no }} {{ $nu->patient->name }}</span>
                            <span class="text-[10px] text-base-content/40 font-semibold hidden sm:inline">{{ $nu->patient->uhid }}</span>
                        </div>
                        <div class="text-[11px] text-base-content/50 font-medium mt-0.5">{{ $nu->slotLabel() }} · {{ $nu->type }} @if($nu->reason)· {{ $nu->reason }}@endif</div>
                        @if(!empty($nf))
                            <div class="flex flex-wrap gap-1.5 mt-1.5">
                                @foreach($nf as $f)
                                    <span class="badge badge-ghost badge-xs text-[9px] font-semibold">+{{ $f['points'] }} {{ $f['label'] }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @if($nu->status === 'Arrived')
                        <button wire:click="updateStatus({{ $nu->id }}, 'In Consultation')" class="btn btn-primary btn-sm rounded-xl px-4 text-xs font-semibold shrink-0">
                            Start Consultation
                        </button>
                    @elseif($nu->status === 'Booked')
                        <button wire:click="updateStatus({{ $nu->id }}, 'Arrived')" class="btn btn-outline btn-sm rounded-xl px-4 text-xs font-semibold shrink-0">
                            Mark Arrived
                        </button>
                    @endif
                </div>
            @endif

            {{-- ── SLOT GRID ───────────────────────────────────────────────── --}}
            <x-layout.card padded="false" compact>
                <div class="flex items-center justify-between px-4 py-3 border-b border-base-200">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-base-content tracking-tight truncate">{{ $doctor->name }}</h3>
                            <span class="badge badge-ghost badge-sm text-[10px] font-semibold">{{ $doctor->specialization }}</span>
                        </div>
                        <p class="text-[10px] text-base-content/45 font-medium mt-0.5 truncate">{{ $doctor->department }} · Fee Rs.{{ number_format($doctor->consultation_fee) }} · {{ $doctor->workingDaysLabel() }} {{ substr($doctor->work_start,0,5) }}-{{ substr($doctor->work_end,0,5) }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden md:flex items-center gap-3 text-[9px] font-semibold text-base-content/40">
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary/40"></span> Available</span>
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-base-300"></span> Booked</span>
                            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-error/60"></span> Past</span>
                        </div>
                        <button wire:click="openBooking('')" @if($isPastDate) disabled @endif
                                class="btn btn-primary btn-sm rounded-xl px-4 text-xs font-semibold {{ $isPastDate ? 'opacity-40 cursor-not-allowed' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                            New Appointment
                        </button>
                    </div>
                </div>

                @if($isPastDate)
                    <div class="px-4 py-2.5 bg-warning/10 border-b border-warning/20 text-[11px] font-semibold text-warning">
                        Bookings are blocked for past dates by policy. Use the date arrows to pick today or a future day.
                    </div>
                @endif

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-2 p-4">
                    @forelse($timeSlots as $slot)
                        @php
                            $slotKey = $slot['start'] ?? '';
                            $appt = $appointments->firstWhere('id', $slot['appointment_id']);
                            $busy = !$slot['available'];
                            $past = $isToday && \Carbon\Carbon::parse($date . ' ' . $slot['start'])->isPast();
                        @endphp
                        <button wire:key="slot-{{ $slotKey }}" wire:click="openBooking('{{ $slot['start'] }}')" @if($busy || $past || $isPastDate) disabled @endif
                                class="rounded-xl border p-2.5 text-left transition-all group relative overflow-hidden
                                       {{ $busy
                                           ? 'border-base-200 bg-base-100 cursor-default'
                                           : ($past
                                               ? 'border-base-200/60 bg-base-50 cursor-not-allowed opacity-50'
                                               : 'border-dashed border-primary/30 hover:border-primary hover:bg-primary/5 cursor-pointer') }}">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold {{ $busy ? 'text-base-content/40' : 'text-primary' }}">{{ $slot['label'] }}</span>
                                @if($busy)
                                    <span class="w-1.5 h-1.5 rounded-full bg-error/70"></span>
                                @elseif(!$past && !$isPastDate)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-primary/40 group-hover:text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                                @endif
                            </div>
                            @if($busy && $appt)
                                <div class="mt-1.5 text-[9px] font-semibold text-base-content/60 leading-tight line-clamp-1">{{ $appt->patient->name }}</div>
                                <div class="mt-0.5 flex items-center gap-1">
                                    <span class="badge badge-ghost badge-xs text-[9px] font-bold">#{{ $appt->token_no }}</span>
                                    <x-feedback.status :status="$appt->status" size="sm" />
                                </div>
                            @endif
                        </button>
                    @empty
                        <div class="col-span-full text-center py-10 text-sm text-base-content/40">
                            No slots available — check the doctor's working hours.
                        </div>
                    @endforelse
                </div>
            </x-layout.card>

            {{-- ── DAY APPOINTMENTS ───────────────────────────────────────── --}}
            <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
                <div class="px-4 py-3 border-b border-base-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-base-content tracking-tight">Appointments — {{ $dateLabel }}</h3>
                    <span class="text-[10px] font-semibold text-base-content/40">{{ $appointments->count() }} total</span>
                </div>
                @if($appointments->isEmpty())
                    <p class="text-sm text-base-content/40 py-8 text-center">No appointments scheduled for this day.</p>
                @else
                    <x-table.table compact :hoverable="true" :bordered="false" class="!rounded-none !border-0 !shadow-none">
                        <x-slot:head>
                            <x-table.cell header>Token</x-table.cell>
                            <x-table.cell header>Time</x-table.cell>
                            <x-table.cell header>Patient</x-table.cell>
                            <x-table.cell header>Type</x-table.cell>
                            <x-table.cell header>Priority</x-table.cell>
                            <x-table.cell header>Status</x-table.cell>
                            <x-table.cell header align="right">Actions</x-table.cell>
                        </x-slot:head>
                        @foreach($appointments as $appt)
                            <x-table.row>
                                <x-table.cell><span class="text-xs font-bold">#{{ $appt->token_no }}</span></x-table.cell>
                                <x-table.cell class="whitespace-nowrap font-semibold">{{ $appt->slotLabel() }}</x-table.cell>
                                <x-table.cell>
                                    <div class="text-xs font-semibold">{{ $appt->patient->name }}</div>
                                    <div class="text-[10px] text-base-content/40">{{ $appt->patient->uhid }} · {{ $appt->patient->age }}y</div>
                                </x-table.cell>
                                <x-table.cell><span class="badge badge-ghost badge-sm text-[10px] font-semibold">{{ $appt->type }}</span></x-table.cell>
                                <x-table.cell>
                                    <span class="badge badge-sm text-[10px] font-bold
                                        {{ $appt->priority === 'Critical' ? 'badge-error' : ($appt->priority === 'Urgent' ? 'badge-warning' : 'badge-ghost') }}">
                                        {{ $appt->priority }}
                                    </span>
                                </x-table.cell>
                                <x-table.cell><x-feedback.status :status="$appt->status" /></x-table.cell>
                                <x-table.cell align="right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if(in_array($appt->status, ['Booked']))
                                            <button wire:click="updateStatus({{ $appt->id }}, 'Arrived')" class="btn btn-xs btn-ghost text-info font-semibold">Arrive</button>
                                        @elseif(in_array($appt->status, ['Arrived']))
                                            <button wire:click="updateStatus({{ $appt->id }}, 'In Consultation')" class="btn btn-xs btn-ghost text-primary font-semibold">Start</button>
                                        @elseif(in_array($appt->status, ['In Consultation']))
                                            <button wire:click="updateStatus({{ $appt->id }}, 'Completed')" class="btn btn-xs btn-ghost text-success font-semibold">Complete</button>
                                        @endif
                                        @if(in_array($appt->status, ['Booked', 'Arrived', 'In Consultation']))
                                            <button wire:click="updateStatus({{ $appt->id }}, 'No Show')" class="btn btn-xs btn-ghost text-warning font-semibold">No-show</button>
                                            <button wire:click="updateStatus({{ $appt->id }}, 'Cancelled')" class="btn btn-xs btn-ghost text-error font-semibold">Cancel</button>
                                        @endif
                                    </div>
                                </x-table.cell>
                            </x-table.row>
                        @endforeach
                    </x-table.table>
                @endif
            </div>
        @else
            {{-- ── SMART QUEUE ─────────────────────────────────────────────── --}}
            <x-layout.card>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-base-content tracking-tight">Smart Queue — {{ $doctor->name }}</h3>
                        <p class="text-[10px] text-base-content/45 font-medium mt-0.5">Ranked by urgency algorithm: critical findings, abnormal results, overdue follow-ups, age risk &amp; wait time.</p>
                    </div>
                    <span class="badge badge-primary badge-sm text-[10px] font-bold">{{ count($ranked) }} ACTIVE</span>
                </div>

                @if(empty($ranked))
                    <p class="text-sm text-base-content/40 py-6 text-center">Queue is empty.</p>
                @else
                    <div class="space-y-2">
                        @foreach($ranked as $i => $entry)
                            @php $a = $entry['appointment']; $score = $entry['score']; $factors = $entry['factors'] ?? []; @endphp
                            <div wire:key="queue-{{ $a->id }}" class="flex items-center gap-3 rounded-2xl border p-3 transition-all hover:shadow-sm {{ $a->status === 'In Consultation' ? 'border-primary/40 bg-primary/5' : 'border-base-200' }}">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold shrink-0
                                    {{ $score >= 60 ? 'bg-error/10 text-error' : ($score >= 30 ? 'bg-warning/10 text-warning' : 'bg-success/10 text-success') }}">
                                    {{ $score }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold">#{{ $a->token_no }} {{ $a->patient->name }}</span>
                                        <span class="text-[9px] text-base-content/40 font-medium">{{ $a->patient->uhid }}</span>
                                    </div>
                                    <div class="text-[10px] text-base-content/45 font-medium mt-0.5">{{ $a->slotLabel() }} · {{ $a->type }} @if($a->reason)· {{ $a->reason }}@endif</div>
                                    @if(!empty($factors))
                                        <div class="flex flex-wrap gap-1 mt-1.5">
                                            @foreach($factors as $f)
                                                <span class="badge badge-ghost badge-xs text-[9px] font-semibold">+{{ $f['points'] }} {{ $f['label'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    @if($i === 0 && $a->status !== 'In Consultation')
                                        <span class="badge badge-success badge-sm text-[9px] font-bold">NEXT</span>
                                    @endif
                                    <x-feedback.status :status="$a->status" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-layout.card>
        @endif
    @endif

    {{-- ── BOOKING MODAL ─────────────────────────────────────────────────── --}}
    @if($showBooking)
    <div class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-base-content/30 backdrop-blur-sm"
         wire:click.self="showBooking = false">
        <div class="bg-base-100 rounded-3xl shadow-2xl border border-base-200 w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent">
                <div>
                    <h3 class="text-sm font-bold text-base-content tracking-tight">Book Appointment</h3>
                    <p class="text-[10px] text-base-content/45 font-medium mt-0.5">{{ $doctor->name }} · {{ $dateLabel }}</p>
                </div>
                <button type="button" wire:click="showBooking = false" class="btn btn-ghost btn-sm btn-circle hover:rotate-90 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="book" class="p-5 space-y-4">
                @error('appointment_date')<div class="rounded-xl bg-error/10 border border-error/20 px-3 py-2 text-[11px] font-semibold text-error">{{ $message }}</div>@enderror

                {{-- Patient search --}}
                <div>
                    <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Patient *</span></label>
                    <input type="text" wire:model.live="patientQuery" placeholder="Search by name, UHID or phone..."
                           class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    @error('patientId')<p class="text-[10px] text-error font-bold mt-1">{{ $message }}</p>@enderror

                    @if($searchResults->isNotEmpty() && !$patientId)
                        <div class="mt-1.5 border border-base-200 rounded-xl overflow-hidden bg-base-100">
                            @foreach($searchResults as $patient)
                                <button type="button" wire:click="selectPatient({{ $patient->id }})"
                                        class="w-full flex items-center justify-between px-3 py-2 hover:bg-primary/5 text-left transition-colors border-b border-base-100 last:border-0">
                                    <span class="text-xs font-semibold">{{ $patient->name }}</span>
                                    <span class="text-[9px] text-base-content/40 font-medium">{{ $patient->uhid }} · {{ $patient->phone }}</span>
                                </button>
                            @endforeach
                        </div>
                    @elseif($patientQuery !== '' && $searchResults->isEmpty() && !$patientId)
                        <p class="text-[10px] text-base-content/40 font-medium mt-1.5">No matching patients.</p>
                    @endif

                    @if($patientId)
                        <p class="text-[10px] font-bold text-success mt-1.5">✓ {{ $patientQuery }} selected</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Start time *</span></label>
                        <input type="time" wire:model="startTime" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                        @error('startTime')<p class="text-[10px] text-error font-bold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Duration (min)</span></label>
                        <select wire:model="duration" class="select select-bordered w-full rounded-xl text-xs font-semibold">
                            <option value="15">15 min</option>
                            <option value="30">30 min</option>
                            <option value="45">45 min</option>
                            <option value="60">60 min</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Type</span></label>
                        <select wire:model="type" class="select select-bordered w-full rounded-xl text-xs font-semibold">
                            <option value="New">New visit</option>
                            <option value="Follow-up">Follow-up</option>
                        </select>
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Priority</span></label>
                        <select wire:model="priority" class="select select-bordered w-full rounded-xl text-xs font-semibold">
                            <option value="Normal">Normal</option>
                            <option value="Urgent">Urgent</option>
                            <option value="Critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Reason / Complaint</span></label>
                    <textarea wire:model="reason" rows="2" placeholder="Chief complaint or reason for visit..."
                              class="textarea textarea-bordered w-full rounded-xl text-xs font-semibold resize-none"></textarea>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-base-200">
                    <div class="flex items-center gap-1 text-[10px] text-base-content/40 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        Past dates &amp; double-booking are blocked automatically.
                    </div>
                    <div class="flex gap-2">
                        <button type="button" wire:click="showBooking = false" class="btn btn-ghost btn-sm rounded-xl">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm rounded-xl px-5 text-xs font-semibold">
                            <span wire:loading.remove wire:target="book">Book Appointment</span>
                            <span wire:loading wire:target="book" class="loading loading-spinner loading-xs"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
