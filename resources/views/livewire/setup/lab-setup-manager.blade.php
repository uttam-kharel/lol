<div class="flex flex-col h-full gap-3 relative animate-fade-in">

    {{-- Header --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 relative overflow-hidden z-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 z-10 relative">
            <div class="flex items-center gap-4">
                <x-ui.icon-chip tone="primary" size="lg" bordered :icon="$config['icon']" />
                <div>
                    <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">{{ $config['label'] }}</h1>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">Setup & Configuration</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30 group-focus-within:text-primary transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="Search {{ strtolower($config['label']) }}..."
                           class="input input-bordered h-10 pl-10 rounded-xl w-64 text-xs font-semibold focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all" />
                </div>
                <button wire:click="openCreate"
                        class="btn btn-primary btn-sm h-10 rounded-xl text-xs font-bold gap-1.5 shadow-sm shadow-primary/20 hover:shadow-primary/40 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                    Add {{ $config['label'] }}
                </button>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="flex-1 min-h-0 bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col">
        <div class="overflow-x-auto flex-1 min-h-0">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold border-b border-base-200 bg-base-200/30">
                        <th class="px-4 py-3 w-12">#</th>
                        @foreach($config['list'] as $col)
                            <th class="px-4 py-3 text-left">{{ $config['fields'][$col]['label'] ?? ucwords(str_replace('_', ' ', $col)) }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200/50">
                    @forelse($items as $i => $item)
                        @php
                            $id = $item->getKey();
                            $isActive = (bool) ($item->active ?? true);
                        @endphp
                        <tr class="hover:bg-base-200/30 transition-colors group">
                            <td class="px-4 py-3 text-xs font-bold text-base-content/30">{{ $items->firstItem() + $i }}</td>
                            @foreach($config['list'] as $col)
                                <td class="px-4 py-3">
                                    @if($col === 'active')
                                        <button wire:click="toggleActive({{ $id }})"
                                                class="badge badge-sm gap-1 border-0 cursor-pointer transition-all {{ $isActive ? 'bg-success/10 text-success hover:bg-success/20' : 'bg-base-200 text-base-content/40 hover:bg-base-300' }}"
                                                title="Toggle status">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $isActive ? 'bg-success' : 'bg-base-content/30' }}"></span>
                                            {{ $isActive ? 'Active' : 'Inactive' }}
                                        </button>
                                    @else
                                        <span class="text-xs font-semibold text-base-content/80 {{ $isActive ? '' : 'opacity-50' }}">
                                            @if(($config['fields'][$col]['type'] ?? '') === 'textarea')
                                                {{ \Illuminate\Support\Str::limit(strip_tags($item->{$col} ?? ''), 60) }}
                                            @elseif(($config['fields'][$col]['type'] ?? '') === 'select')
                                                {{ $optionMaps[$col][$item->{$col}] ?? '—' }}
                                            @else
                                                {{ $item->{$col} ?? '—' }}
                                            @endif
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="openEdit({{ $id }})" class="btn btn-xs btn-circle btn-ghost text-base-content/40 hover:text-primary" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                                    </button>
                                    <button wire:click="delete({{ $id }})" wire:confirm="Delete this {{ strtolower($config['label']) }}?"
                                            class="btn btn-xs btn-circle btn-ghost text-base-content/40 hover:text-error" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($config['list']) + 2 }}" class="px-4 py-16 text-center">
                                <div class="flex flex-col items-center gap-2 text-base-content/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="{{ $config['icon'] }}"/></svg>
                                    <span class="text-xs font-bold uppercase tracking-widest">No {{ strtolower($config['label']) }} found</span>
                                    <span class="text-[10px] font-semibold">Click “Add {{ $config['label'] }}” to create the first record.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$items" />
    </div>

    {{-- Create / Edit Modal --}}
    @if($showModal)
    <div class="fixed inset-0 z-[200] flex items-center justify-center p-4"
         x-data @keydown.escape.window="$wire.showModal = false">

        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" wire:click="$set('showModal', false)"></div>

        <div class="relative z-10 bg-base-100 rounded-2xl shadow-2xl w-full max-w-lg border border-base-200 animate-fade-in overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-base-200 bg-base-50">
                <div class="flex items-center gap-2">
                    <div class="p-1.5 bg-primary/10 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $config['icon'] }}" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-base-content">
                        {{ $itemId ? 'Edit' : 'Add' }} {{ $config['label'] }}
                    </h3>
                </div>
                <button wire:click="$set('showModal', false)"
                        class="btn btn-sm btn-circle btn-ghost text-base-content/50 hover:text-base-content hover:bg-base-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="p-5 space-y-4 max-h-[70vh] overflow-y-auto">
                @foreach($config['fields'] as $key => $field)
                    <div>
                        <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1.5">
                            {{ $field['label'] }}
                            @if(!empty($field['required'])) <span class="text-error">*</span> @endif
                        </label>

                        @if(($field['type'] ?? '') === 'textarea')
                            <textarea wire:model="form.{{ $key }}" rows="3"
                                      class="textarea textarea-bordered w-full text-xs font-semibold rounded-xl resize-none focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all bg-base-50"
                                      placeholder="{{ $field['placeholder'] ?? '' }}"></textarea>
                        @elseif(($field['type'] ?? '') === 'select')
                            <select wire:model="form.{{ $key }}"
                                    class="select select-bordered w-full text-xs font-semibold rounded-xl focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all bg-base-50 h-11">
                                <option value="">{{ $field['placeholder'] ?? '— Select —' }}</option>
                                @foreach($optionMaps[$key] ?? [] as $optVal => $optLabel)
                                    <option value="{{ $optVal }}">{{ $optLabel }}</option>
                                @endforeach
                            </select>
                        @elseif(($field['type'] ?? '') === 'toggle')
                            <label class="flex items-center justify-between cursor-pointer p-3 rounded-xl border border-base-200 bg-base-50">
                                <span class="text-xs font-semibold text-base-content/70">Active</span>
                                <input type="checkbox" wire:model="form.{{ $key }}" class="toggle toggle-sm toggle-primary" />
                            </label>
                        @else
                            <input type="{{ ($field['type'] ?? '') === 'number' ? 'number' : 'text' }}"
                                   wire:model="form.{{ $key }}" step="{{ ($field['type'] ?? '') === 'number' ? 'any' : '' }}"
                                   class="input input-bordered w-full text-xs font-semibold rounded-xl h-11 focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all bg-base-50"
                                   placeholder="{{ $field['placeholder'] ?? '' }}" />
                        @endif

                        @error('form.' . $key)
                            <span class="text-[10px] font-bold text-error mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-base-200">
                    <button type="button" wire:click="$set('showModal', false)"
                            class="btn btn-ghost btn-sm rounded-xl text-xs font-bold">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-xl text-xs font-bold gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
