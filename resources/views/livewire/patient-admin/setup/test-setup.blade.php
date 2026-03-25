<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 bg-base-200/30 p-2 font-sans" x-data="{ showModal: @entangle('showModal') }">

    {{-- Header Section --}}
    <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200 flex items-center justify-between h-16 shrink-0 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-primary/40"></div>
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-orange-100 border border-orange-200 flex items-center justify-center text-primary group-hover:scale-110 transition-all duration-300 shadow-sm shadow-primary/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-black text-base-content tracking-tight uppercase leading-none mb-1.5">Investigation Setup</h1>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em]">Configure laboratory tests and pricing</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <div class="relative group">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-base-content/30 transition-colors group-focus-within:text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input wire:model.live="search" type="text" placeholder="Search investigations..." class="h-8 bg-base-200/50 border-none rounded-lg pl-9 pr-4 text-[11px] font-semibold focus:ring-2 focus:ring-primary/20 focus:bg-base-100 transition-all w-64 placeholder:text-base-content/30">
            </div>
            <button wire:click="create" class="btn btn-primary btn-sm h-8 min-h-8 rounded-lg text-[10px] font-bold uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12h14"/></svg>
                Add Test
            </button>
        </div>
    </div>

    {{-- Stats Mini-Section --}}
    <div class="grid grid-cols-4 gap-2 shrink-0">
        <div class="bg-base-100 rounded-xl p-3 border border-base-200 flex items-center justify-between shadow-sm">
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">Total Tests</div>
            <div class="text-xs font-black text-primary">{{ \App\Models\Test::count() }}</div>
        </div>
        <div class="bg-base-100 rounded-xl p-3 border border-base-200 flex items-center justify-between shadow-sm">
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">Departments</div>
            <div class="text-xs font-black text-secondary">{{ \App\Models\TestDepartment::count() }}</div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="flex-1 bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
            <table class="table table-pin-rows table-sm w-full border-separate border-spacing-0">
                <thead>
                    <tr>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4">S.N.</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4">Investigation Name</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4">Department</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4">Group</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4">Unit / Method</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4 text-right">Default Price</th>
                        <th class="bg-base-100/80 backdrop-blur-md text-[10px] font-bold text-base-content/50 uppercase tracking-widest h-10 border-b border-base-200 px-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100/50">
                    @forelse($tests as $index => $test)
                        <tr class="hover:bg-base-200/30 transition-colors group">
                            <td class="px-4 py-2 text-[11px] font-black text-base-content/30 italic">{{ $tests->firstItem() + $index }}</td>
                            <td class="px-4 py-2">
                                <span class="text-[11px] font-bold text-base-content tracking-tight uppercase group-hover:text-primary transition-colors leading-none block">{{ $test->name }}</span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge badge-secondary/10 text-secondary text-[9px] font-black uppercase tracking-widest border-none px-2 rounded-lg">
                                    {{ $test->department->name ?? 'GENERAL' }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                @if($test->group)
                                    <span class="badge badge-primary/10 text-primary text-[9px] font-black uppercase tracking-widest border-none px-2 rounded-lg">
                                        {{ $test->group->name }}
                                    </span>
                                @else
                                    <span class="text-[9px] font-bold text-base-content/20 uppercase tracking-widest">NONE</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold text-base-content/50 uppercase tracking-tighter">{{ $test->unit ?? '---' }}</span>
                                    <span class="w-1 h-1 rounded-full bg-base-300"></span>
                                    <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-tighter">{{ $test->method ?? '---' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <span class="text-[11px] font-black text-primary tracking-tight">Rs. {{ number_format($test->default_price, 2) }}</span>
                            </td>
                            <td class="px-4 py-2 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit({{ $test->id }})" class="w-7 h-7 rounded-lg bg-base-200 text-base-content/60 hover:bg-primary/20 hover:text-primary transition-all flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 1 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button onclick="confirm('Delete this test?') || event.stopImmediatePropagation()" wire:click="delete({{ $test->id }})" class="w-7 h-7 rounded-lg bg-base-200 text-base-content/60 hover:bg-error/20 hover:text-error transition-all flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-20">
                                <div class="flex flex-col items-center gap-3 opacity-20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="text-[10px] font-bold uppercase tracking-[0.3em]">No investigations configured</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tests->hasPages())
            <div class="px-4 py-3 border-t border-base-200 bg-base-100 flex items-center justify-between shrink-0">
                <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">
                    Showing {{ $tests->firstItem() }} to {{ $tests->lastItem() }} of {{ $tests->total() }} tests
                </div>
                <div>{{ $tests->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Test Modal --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="showModal" x-transition.opacity class="absolute inset-0 bg-base-content/40 backdrop-blur-sm shadow-[inset_0_0_100px_rgba(0,0,0,0.2)]" @click="showModal = false"></div>
        <div x-show="showModal" x-transition.scale.90 class="relative bg-base-100 rounded-3xl w-full max-w-lg shadow-2xl border border-base-200 overflow-hidden">
            <div class="px-8 py-6 border-b border-base-200 flex items-center justify-between bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent">
                <div>
                    <h2 class="text-sm font-black text-base-content uppercase tracking-tight">{{ $editingId ? 'Edit Investigation' : 'New Investigation' }}</h2>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Configure test clinical & pricing data</p>
                </div>
                <button @click="showModal = false" class="w-8 h-8 rounded-full bg-base-200/50 flex items-center justify-center text-base-content/40 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m18 6-12 12m0-6 12 12"/></svg>
                </button>
            </div>

            <form wire:submit.prevent="save" class="p-8 space-y-5">
                <div class="grid grid-cols-2 gap-5">
                    <div class="form-control w-full col-span-2">
                        <label class="label pt-0"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Investigation Name</span></label>
                        <input wire:model="name" type="text" class="input input-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full uppercase placeholder:text-base-content/20" placeholder="e.g. THYROID FUNCTION TEST (TFT)">
                        @error('name') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Department</span></label>
                        <select wire:model="department_id" class="select select-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full uppercase">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Investigation Group</span></label>
                        <select wire:model="group_id" class="select select-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full uppercase">
                            <option value="">Select Group (Optional)</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                        @error('group_id') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Default Price (NPR)</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-primary font-black text-[10px] uppercase">Rs.</span>
                            <input wire:model="price" type="number" step="0.01" class="input input-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full pl-12" placeholder="0.00">
                        </div>
                        @error('price') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Unit</span></label>
                        <input wire:model="unit" type="text" class="input input-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full uppercase" placeholder="e.g. mg/dL">
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-bold text-base-content/50 uppercase tracking-widest">Method</span></label>
                        <input wire:model="method" type="text" class="input input-bordered h-10 min-h-10 rounded-xl text-[11px] font-bold focus:ring-4 focus:ring-primary/10 transition-all border-base-200 w-full uppercase" placeholder="e.g. ELISA">
                    </div>
                </div>

                <div class="pt-6 flex justify-end gap-3 border-t border-dotted border-base-300">
                    <button type="button" @click="showModal = false" class="btn btn-ghost btn-sm h-10 min-h-10 rounded-xl text-[10px] font-bold uppercase tracking-widest px-6 hover:bg-base-200 transition-all">Discard</button>
                    <button type="submit" class="btn btn-primary btn-sm h-10 min-h-10 rounded-xl text-[10px] font-bold uppercase tracking-widest px-10 shadow-xl shadow-primary/20 group relative overflow-hidden">
                        <span class="relative z-10">{{ $editingId ? 'Update Investigation' : 'Create Investigation' }}</span>
                        <div class="absolute inset-0 bg-white/20 translate-y-10 group-hover:translate-y-0 transition-transform skew-y-12 origin-top"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
