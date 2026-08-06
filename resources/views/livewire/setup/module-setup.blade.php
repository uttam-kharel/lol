<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-base-100 p-6 rounded-2xl shadow-sm border border-base-200">
        <div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Module Setup</h2>
            <p class="text-sm text-base-content/60 mt-1">Manage system modules and sidebar navigation.</p>
        </div>
        <button wire:click="create" class="btn btn-primary gap-2" onclick="module_modal.showModal()">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Module
        </button>
    </div>

    <!-- Modules Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($modules as $module)
            <div class="card bg-base-100 border border-base-200 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden group">
                <div class="h-2 w-full bg-{{ $module->color }}"></div>
                <div class="p-5">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-{{ $module->color }}/10 text-{{ $module->color }} flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                {!! \App\Support\Icons::normalize($module->icon) !!}
                            </svg>
                        </div>
                        <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button wire:click="edit('{{ $module->id }}')" onclick="module_modal.showModal()" class="btn btn-xs btn-ghost btn-square text-info">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button wire:click="delete('{{ $module->id }}')" class="btn btn-xs btn-ghost btn-square text-error" onclick="return confirm('Delete this module?')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    <h3 class="font-bold text-lg text-base-content mb-1">{{ $module->name }}</h3>
                    <p class="text-xs text-base-content/50 truncate mb-4">{{ $module->description ?? 'No description' }}</p>
                    
                    <div class="flex justify-between items-center pt-4 border-t border-base-200">
                        <span class="text-xs font-medium text-base-content/70">ID: {{ $module->id }}</span>
                        <div class="badge badge-{{ $module->color }} badge-outline text-xs">Order: {{ $module->order_index }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Form -->
    <dialog id="module_modal" class="modal" wire:ignore.self>
        <div class="modal-box max-w-xl">
            <h3 class="font-bold text-xl mb-6">
                {{ $editMode ? 'Edit Module' : 'Create New Module' }}
            </h3>
            
            <form wire:submit.prevent="save">
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text">Module ID (URL Key)</span></label>
                        <input type="text" wire:model="moduleId" class="input input-bordered w-full" {{ $editMode ? 'readonly' : '' }} placeholder="e.g. investigation" required />
                        @error('moduleId') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="form-control">
                        <label class="label"><span class="label-text">Display Name</span></label>
                        <input type="text" wire:model="name" class="input input-bordered w-full" placeholder="e.g. Investigation" required />
                    </div>

                    <div class="form-control col-span-2">
                        <label class="label"><span class="label-text">SVG Icon Path (d attribute)</span></label>
                        <textarea wire:model="icon" class="textarea textarea-bordered h-20" placeholder="M3 12l2-2m0 0l7-7..." required></textarea>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Theme Color</span></label>
                        <select wire:model="color" class="select select-bordered w-full">
                            <option value="primary">Primary</option>
                            <option value="secondary">Secondary</option>
                            <option value="accent">Accent</option>
                            <option value="info">Info</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                            <option value="error">Error</option>
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text">Ordering Index</span></label>
                        <input type="number" wire:model="order_index" class="input input-bordered w-full" />
                    </div>

                    <div class="form-control col-span-2">
                        <label class="label"><span class="label-text">Description</span></label>
                        <input type="text" wire:model="description" class="input input-bordered w-full" placeholder="Subtitle description" />
                    </div>
                </div>

                <div class="modal-action mt-6">
                    <button type="button" class="btn btn-ghost" onclick="module_modal.close()">Cancel</button>
                    <button type="submit" class="btn btn-primary" onclick="module_modal.close()">Save Module</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>
