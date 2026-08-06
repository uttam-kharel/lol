<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 bg-base-200/30 p-2 font-sans">

    {{-- Header Bar --}}
    <div class="bg-base-100 rounded-2xl p-3 shadow-sm border border-base-200 flex items-center justify-between h-14 shrink-0 px-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-primary/40"></div>
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-base-content/40">
                <a href="/home" class="hover:text-primary transition-colors">Home</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <a href="{{ route('module.show', ['module' => 'user-management']) }}" class="hover:text-primary transition-colors">User Management</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <span class="text-primary">Role Setup</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-2 bg-base-200/50 px-3 py-1.5 rounded-xl border border-base-300/50">
                <span class="text-[10px] font-black text-base-content/40 uppercase tracking-widest">Active Role:</span>
                <select wire:model.live="activeRoleId" class="select select-sm select-bordered bg-base-100 border-base-200 w-44 h-8 min-h-8 rounded-lg text-[11px] font-bold focus:ring-2 focus:ring-primary/20 focus:border-primary/40">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <button wire:click="save" class="btn btn-primary btn-sm h-8 min-h-8 rounded-lg text-[10px] font-black uppercase tracking-widest px-6 shadow-lg shadow-primary/20 gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                Save
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="shrink-0 p-3 mx-2 rounded-xl bg-success/10 border border-success/20 text-success flex items-center gap-3 animate-fade-in">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <span class="text-[11px] font-bold uppercase tracking-widest">{{ session('message') }}</span>
        </div>
    @endif

    {{-- Privilege Table --}}
    <div class="flex-1 bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
            <table class="table table-pin-rows table-sm w-full border-separate border-spacing-0">
                <thead>
                    <tr class="h-12">
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 w-full">Privilege [Sub Org Name: LIS]</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Create</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Read</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Update</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Delete</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @foreach($tree as $module => $submodules)
                        @php $modKey = \Illuminate\Support\Str::slug($module); @endphp

                        {{-- Top Level Module Row --}}
                        <tr class="hover:bg-primary/5 transition-colors group h-12">
                            <td class="px-6">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-5 h-5 rounded-md bg-primary/10 text-primary flex items-center justify-center text-[12px] font-black leading-none select-none cursor-pointer pb-0.5 group-hover:bg-primary group-hover:text-white transition-all">
                                        {{ empty($submodules) ? '+' : '-' }}
                                    </div>
                                    <span class="text-[11px] font-black text-base-content uppercase tracking-tight">{{ $module }}</span>
                                </div>
                            </td>
                            @if(empty($submodules))
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.create" class="checkbox checkbox-sm rounded checkbox-primary" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.read" class="checkbox checkbox-sm rounded checkbox-primary" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.update" class="checkbox checkbox-sm rounded checkbox-primary" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.delete" class="checkbox checkbox-sm rounded checkbox-primary" /></td>
                            @else
                                <td colspan="4"></td>
                            @endif
                        </tr>

                        {{-- Submodules --}}
                        @if(!empty($submodules))
                            @foreach($submodules as $submodule => $leaves)
                                @php $subKey = \Illuminate\Support\Str::slug($submodule); @endphp
                                <tr class="hover:bg-primary/5 transition-colors">
                                    <td class="px-6 pl-12">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-5 h-5 rounded-md bg-secondary/10 text-secondary flex items-center justify-center text-[12px] font-black leading-none select-none cursor-pointer pb-0.5">-</div>
                                            <span class="text-[11px] font-bold text-base-content/70 uppercase tracking-tight">{{ $submodule }}</span>
                                        </div>
                                    </td>
                                    <td colspan="4"></td>
                                </tr>

                                {{-- Leaves --}}
                                @foreach($leaves as $leaf)
                                    @php
                                        $leafKey = \Illuminate\Support\Str::slug($leaf);
                                        $path = "{$modKey}.{$subKey}.{$leafKey}";
                                    @endphp
                                    <tr class="hover:bg-primary/5 transition-colors {{ $loop->index % 2 === 0 ? 'bg-base-100/60' : '' }}">
                                        <td class="px-6 pl-20">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-5 h-5 rounded-md bg-accent/10 text-accent flex items-center justify-center text-[11px] font-black leading-none select-none pb-0.5">+</div>
                                                <span class="text-[11px] font-semibold text-base-content/60 uppercase tracking-tight">{{ $leaf }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $path }}.create" class="checkbox checkbox-sm rounded border-base-300 checkbox-primary" /></td>
                                        <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $path }}.read" class="checkbox checkbox-sm rounded border-base-300 checkbox-primary" /></td>
                                        <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $path }}.update" class="checkbox checkbox-sm rounded border-base-300 checkbox-primary" /></td>
                                        <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $path }}.delete" class="checkbox checkbox-sm rounded border-base-300 checkbox-primary" /></td>
                                    </tr>
                                @endforeach
                            @endforeach
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
