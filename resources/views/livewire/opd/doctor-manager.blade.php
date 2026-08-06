<div class="animate-fade-in flex flex-col gap-4">

    {{-- ── Header ─────────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-base-content tracking-tight">Doctors</h2>
            <p class="text-[11px] text-base-content/50 font-medium">Manage consultation fees, working hours &amp; slot size.</p>
        </div>
        <button wire:click="openCreate" class="btn btn-primary btn-sm rounded-xl px-4 text-xs font-semibold">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Add Doctor
        </button>
    </div>

    {{-- ── Doctor cards ───────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($doctors as $doctor)
            <div class="bg-base-100 rounded-2xl border border-base-200 p-5 transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] {{ $doctor->active ? '' : 'opacity-60' }}">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <x-ui.icon-chip tone="primary" size="lg" :label="strtoupper(substr($doctor->name, 0, 2))" />
                        <div>
                            <div class="text-sm font-bold text-base-content tracking-tight">{{ $doctor->name }}</div>
                            <div class="text-[10px] text-base-content/50 font-medium">{{ $doctor->specialization }} · {{ $doctor->department }}</div>
                        </div>
                    </div>
                    <label class="swap swap-rotate cursor-pointer">
                        <input type="checkbox" wire:change="toggleActive({{ $doctor->id }})" {{ $doctor->active ? 'checked' : '' }} />
                        <div class="swap-off w-9 h-5 rounded-full bg-base-300 relative">
                            <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-base-100 rounded-full shadow transition-all"></span>
                        </div>
                        <div class="swap-on w-9 h-5 rounded-full bg-success relative">
                            <span class="absolute top-0.5 right-0.5 w-4 h-4 bg-base-100 rounded-full shadow transition-all"></span>
                        </div>
                    </label>
                </div>

                <div class="grid grid-cols-3 gap-2 mb-4">
                    <div class="bg-base-200/60 rounded-xl p-2.5 text-center">
                        <div class="text-[9px] font-bold uppercase tracking-wider text-base-content/40">Fee</div>
                        <div class="text-xs font-bold text-base-content mt-0.5">Rs.{{ number_format($doctor->consultation_fee) }}</div>
                    </div>
                    <div class="bg-base-200/60 rounded-xl p-2.5 text-center">
                        <div class="text-[9px] font-bold uppercase tracking-wider text-base-content/40">Slot</div>
                        <div class="text-xs font-bold text-base-content mt-0.5">{{ $doctor->slot_minutes }} min</div>
                    </div>
                    <div class="bg-base-200/60 rounded-xl p-2.5 text-center">
                        <div class="text-[9px] font-bold uppercase tracking-wider text-base-content/40">Hours</div>
                        <div class="text-xs font-bold text-base-content mt-0.5">{{ substr($doctor->work_start,0,5) }}-{{ substr($doctor->work_end,0,5) }}</div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold text-base-content/45">{{ $doctor->workingDaysLabel() }}</span>
                    <button wire:click="edit({{ $doctor->id }})" class="btn btn-xs btn-ghost text-primary font-semibold rounded-lg">Edit</button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Form modal ─────────────────────────────────────────────────────── --}}
    @if($showForm)
    <div class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-base-content/30 backdrop-blur-sm"
         wire:click.self="showForm = false">
        <div class="bg-base-100 rounded-3xl shadow-2xl border border-base-200 w-full max-w-xl overflow-hidden animate-fade-in max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent sticky top-0 bg-base-100">
                <div>
                    <h3 class="text-sm font-bold text-base-content tracking-tight">{{ $editMode ? 'Edit Doctor' : 'Add Doctor' }}</h3>
                    <p class="text-[10px] text-base-content/45 font-medium mt-0.5">Slots are generated automatically from working hours.</p>
                </div>
                <button type="button" wire:click="showForm = false" class="btn btn-ghost btn-sm btn-circle hover:rotate-90 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="p-5 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="md:col-span-2">
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Full name *</span></label>
                        <input type="text" wire:model="name" placeholder="Dr. ..." class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                        @error('name')<p class="text-[10px] text-error font-bold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Specialization</span></label>
                        <input type="text" wire:model="specialization" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Department</span></label>
                        <input type="text" wire:model="department" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Consultation fee (Rs) *</span></label>
                        <input type="number" wire:model="consultationFee" min="0" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                        @error('consultationFee')<p class="text-[10px] text-error font-bold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Slot duration (min)</span></label>
                        <select wire:model="slotMinutes" class="select select-bordered w-full rounded-xl text-xs font-semibold">
                            <option value="10">10 min</option><option value="15">15 min</option>
                            <option value="20">20 min</option><option value="30">30 min</option>
                        </select>
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Work start</span></label>
                        <input type="time" wire:model="workStart" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Work end</span></label>
                        <input type="time" wire:model="workEnd" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Phone</span></label>
                        <input type="text" wire:model="phone" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                    <div>
                        <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Email</span></label>
                        <input type="email" wire:model="email" class="input input-bordered w-full rounded-xl text-xs font-semibold" />
                    </div>
                </div>

                <div>
                    <label class="label px-0 py-0 pb-1"><span class="text-[10px] font-bold uppercase tracking-wider text-base-content/50">Working days</span></label>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach([1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'] as $day => $label)
                            <label class="cursor-pointer">
                                <input type="checkbox" value="{{ $day }}" wire:model="workDays" class="peer sr-only" />
                                <span class="inline-flex items-center justify-center w-10 py-1.5 rounded-lg text-[10px] font-bold border transition-all
                                    peer-checked:bg-primary peer-checked:text-primary-content peer-checked:border-primary
                                    border-base-200 text-base-content/50 bg-base-100">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" wire:model="active" class="toggle toggle-sm toggle-success" />
                    <span class="text-xs font-semibold text-base-content/70">Active (available for booking)</span>
                </label>

                <div class="flex justify-end gap-2 pt-3 border-t border-base-200">
                    <button type="button" wire:click="showForm = false" class="btn btn-ghost btn-sm rounded-xl">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-xl px-5 text-xs font-semibold">Save Doctor</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
