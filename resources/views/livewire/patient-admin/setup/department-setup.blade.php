<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-4 bg-base-200/30 p-4 font-sans" x-data="{ showModal: @entangle('showModal') }">
    
    {{-- Header Section --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-base-200 flex items-center justify-between h-20 shrink-0 relative overflow-hidden">
        <div class="flex items-center gap-5">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-black text-base-content tracking-tight uppercase leading-none mb-1.5">Department Setup</h1>
                <p class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Manage hospital departments</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="relative group">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-base-content/30 transition-colors group-focus-within:text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input wire:model.live="search" type="text" placeholder="Search departments..." class="h-10 bg-base-100 border border-base-200 rounded-xl pl-10 pr-4 text-[11px] font-bold focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all w-72 placeholder:text-base-content/20 uppercase tracking-widest">
            </div>
            <button wire:click="create" class="btn btn-primary h-10 min-h-10 rounded-xl text-[10px] font-black uppercase tracking-widest px-8 shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5"><path d="M12 5v14M5 12h14"/></svg>
                Add New
            </button>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="flex-1 bg-white rounded-3xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
            <table class="table table-pin-rows table-md w-full border-separate border-spacing-0">
                <thead>
                    <tr class="h-14">
                        <th class="bg-base-50/50 text-[10px] font-black text-base-content/40 uppercase tracking-[0.2em] border-b border-base-100 px-8">S.N.</th>
                        <th class="bg-base-50/50 text-[10px] font-black text-base-content/40 uppercase tracking-[0.2em] border-b border-base-100 px-8">Department Name</th>
                        <th class="bg-base-50/50 text-[10px] font-black text-base-content/40 uppercase tracking-[0.2em] border-b border-base-100 px-8 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-50">
                    @forelse($departments as $index => $dept)
                        <tr class="hover:bg-primary/5 transition-all group h-16">
                            <td class="px-8 text-[11px] font-black text-base-content/30 italic">{{ $departments->firstItem() + $index }}</td>
                            <td class="px-8">
                                <span class="text-[12px] font-black text-base-content tracking-tight group-hover:text-primary transition-colors uppercase leading-none">{{ $dept->name }}</span>
                            </td>
                            <td class="px-8 text-right">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0">
                                    <button wire:click="edit({{ $dept->id }})" class="w-9 h-9 rounded-xl bg-base-100 border border-base-200 text-base-content/40 hover:bg-primary hover:text-white hover:border-primary transition-all flex items-center justify-center shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 1 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="delete({{ $dept->id }})" class="w-9 h-9 rounded-xl bg-base-100 border border-base-200 text-base-content/40 hover:bg-error hover:text-white hover:border-error transition-all flex items-center justify-center shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-32">
                                <div class="flex flex-col items-center gap-4 opacity-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4"/></svg>
                                    <span class="text-xs font-black uppercase tracking-[0.4em]">Establishments Not Found</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($departments->hasPages())
            <div class="p-6 border-t border-base-100 shrink-0 bg-white">
                {{ $departments->links() }}
            </div>
        @endif
    </div>

    {{-- Department Modal --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="showModal" x-transition.opacity class="absolute inset-0 bg-base-content/60 backdrop-blur-md" @click="showModal = false"></div>
        <div x-show="showModal" x-transition.scale.90 class="relative bg-white rounded-[2rem] w-full max-w-md shadow-2xl border border-base-200 overflow-hidden">
            <div class="px-8 py-6 border-b border-base-100 flex items-center justify-between bg-base-50/50">
                <div>
                    <h2 class="text-md font-black text-base-content uppercase tracking-tight leading-none mb-1.5">{{ $editingId ? 'Edit Configuration' : 'Global Department' }}</h2>
                    <p class="text-[9px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Administrative Parameters</p>
                </div>
                <button @click="showModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-base-content/20 hover:text-base-content transition-colors transition-transform hover:rotate-90">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5"><path d="m18 6-12 12m0-6 12 12"/></svg>
                </button>
            </div>
            <div class="p-8">
                <div class="form-control w-full">
                    <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/40 uppercase tracking-widest">Formal Department Identity</span></label>
                    <input wire:model="name" type="text" class="input input-bordered h-12 min-h-12 rounded-xl text-xs font-black focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all border-base-200 w-full uppercase placeholder:text-base-content/10" placeholder="e.g. RADIOLOGY & IMAGING">
                    @error('name') <span class="text-[9px] font-bold text-error uppercase mt-2 tracking-wider inline-flex items-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="px-8 py-6 bg-base-50/50 border-t border-base-100 flex justify-end gap-3">
                <button @click="showModal = false" class="btn btn-ghost btn-md h-12 min-h-12 rounded-xl text-[10px] font-bold uppercase tracking-widest px-8">Discard</button>
                <button wire:click="save" wire:loading.attr="disabled" class="btn btn-primary btn-md h-12 min-h-12 rounded-xl text-[10px] font-black uppercase tracking-widest px-10 shadow-xl shadow-primary/20">
                    <span wire:loading.remove>{{ $editingId ? 'Update Identity' : 'Secure Entry' }}</span>
                    <span wire:loading class="loading loading-spinner loading-xs"></span>
                </button>
            </div>
        </div>
    </div>
</div>
