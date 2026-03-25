<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 bg-base-200/30 p-2 font-sans" x-data="{ showModal: @entangle('showModal') }">
    
    {{-- Breadcrumb & Stats Header --}}
    <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200 flex items-center justify-between h-14 shrink-0 relative overflow-hidden px-6">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-base-content/40">
                <a href="/home" class="hover:text-primary transition-colors">Home</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <a href="{{ route('module.show', ['module' => 'user-management']) }}" class="hover:text-primary transition-colors">User Management</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <span class="text-primary">User Setup</span>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex flex-col items-end">
                <span class="text-[9px] font-bold text-base-content/30 uppercase tracking-[0.2em] leading-none mb-1">Active Users</span>
                <span class="text-xs font-black text-primary leading-none">{{ \App\Models\User::where('is_active', true)->count() }}</span>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-base-100 rounded-2xl p-3 shadow-sm border border-base-200 flex items-center justify-between h-14 shrink-0 px-6">
        <div class="flex items-center gap-4 flex-1">
            <div class="w-48">
                <select wire:model.live="selectedRole" class="select select-sm select-bordered w-full h-8 min-h-8 rounded-lg text-[11px] font-bold border-base-200 focus:ring-2 focus:ring-primary/20 focus:border-primary/40 uppercase">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative flex-1 max-w-sm group">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-base-content/30 group-focus-within:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search users (Name, Username)..." class="input input-sm h-8 min-h-8 rounded-lg pl-9 text-[11px] font-bold border-base-200 focus:ring-2 focus:ring-primary/20 focus:border-primary/40 w-full bg-base-200/50 focus:bg-base-100 transition-all">
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button wire:click="create" class="btn btn-primary btn-sm h-8 min-h-8 rounded-lg text-[10px] font-black uppercase tracking-widest px-6 shadow-lg shadow-primary/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Add User
            </button>
        </div>
    </div>

    {{-- User Table --}}
    <div class="flex-1 bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
            <table class="table table-pin-rows table-sm w-full border-separate border-spacing-0">
                <thead>
                    <tr class="h-10">
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">S.N.</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">User Identification</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Organization / Branch</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Role Assignment</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Status</th>
                        <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-primary/5 transition-colors group h-14">
                            <td class="px-6 text-[11px] font-bold text-base-content/30 italic">{{ $users->firstItem() + $index }}</td>
                            <td class="px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-base-200 flex items-center justify-center text-[10px] font-black text-base-content/40 uppercase group-hover:bg-primary/20 group-hover:text-primary transition-all">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[11px] font-black text-base-content uppercase leading-none mb-1 group-hover:text-primary transition-colors">{{ $user->name }}</span>
                                        <span class="text-[9px] font-bold text-base-content/40 tracking-tight lowercase">@ {{ $user->username }} | {{ $user->email ?? 'no email' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-bold text-base-content uppercase leading-none mb-1">{{ $user->sub_org }}</span>
                                    <span class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">{{ $user->branch ?? 'Main Branch' }}</span>
                                </div>
                            </td>
                            <td class="px-6 text-center">
                                @forelse($user->getRoleNames() as $role)
                                    <span class="badge badge-secondary/10 text-secondary border-none text-[8px] font-black uppercase tracking-widest h-5 px-3 rounded-lg">{{ $role }}</span>
                                @empty
                                    <span class="text-[9px] font-bold text-base-content/30 uppercase italic">Unassigned</span>
                                @endforelse
                            </td>
                            <td class="px-6 text-center">
                                <div class="flex justify-center">
                                    <input type="checkbox" wire:click="toggleStatus({{ $user->id }})" class="toggle toggle-sm toggle-success" {{ $user->is_active ? 'checked' : '' }} />
                                </div>
                            </td>
                            <td class="px-6 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="edit({{ $user->id }})" class="w-8 h-8 rounded-lg bg-base-200 text-base-content/60 hover:bg-primary hover:text-white transition-all flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-20 bg-base-100">
                                <div class="flex flex-col items-center gap-4 opacity-20 italic">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    <span class="text-xs font-black uppercase tracking-widest">No matching users found</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="p-4 border-t border-base-200 shrink-0 bg-base-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- User Modal --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="showModal" x-transition.opacity class="absolute inset-0 bg-base-content/50 backdrop-blur-md shadow-2xl" @click="showModal = false"></div>
        <div x-show="showModal" x-transition.scale.90 class="relative bg-base-100 rounded-[2.5rem] w-full max-w-2xl shadow-2xl border border-base-200 overflow-hidden">
            <div class="px-10 py-8 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent flex items-center justify-between">
                <div>
                    <h2 class="text-md font-black text-base-content uppercase tracking-tight leading-none mb-1">{{ $editingId ? 'Edit Clinical User' : 'New System User' }}</h2>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">Configure account authentication and access level</p>
                </div>
                <button @click="showModal = false" class="w-10 h-10 rounded-full bg-base-200/50 flex items-center justify-center text-base-content/40 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m18 6-12 12m0-6 12 12"/></svg>
                </button>
            </div>
            
            <form wire:submit.prevent="save" class="p-10 space-y-8">
                {{-- Form Grid --}}
                <div class="grid grid-cols-2 gap-x-10 gap-y-6">
                    {{-- Personal Info Section --}}
                    <div class="col-span-2 flex items-center gap-3 mb-2">
                        <div class="h-px bg-base-200 flex-1"></div>
                        <span class="text-[9px] font-black text-base-content/30 uppercase tracking-[0.3em] shrink-0">Account Details</span>
                        <div class="h-px bg-base-200 flex-1"></div>
                    </div>

                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Full Legal Name</span></label>
                        <input wire:model="name" type="text" class="input input-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. LAXMI KHANAL">
                        @error('name') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Email Address</span></label>
                        <input wire:model="email" type="email" class="input input-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="laxmi@bluelotus.com">
                        @error('email') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Username</span></label>
                        <input wire:model="username" type="text" class="input input-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. LAXMI_LAB">
                        @error('username') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Assigned Role</span></label>
                        <select wire:model="selectedRole" class="select select-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase">
                            <option value="">Select Account Type</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('selectedRole') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    {{-- Security Section --}}
                    <div class="col-span-2 flex items-center gap-3 mt-4 mb-2">
                        <div class="h-px bg-base-200 flex-1"></div>
                        <span class="text-[9px] font-black text-base-content/30 uppercase tracking-[0.3em] shrink-0">Security Parameters</span>
                        <div class="h-px bg-base-200 flex-1"></div>
                    </div>

                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Account Password</span></label>
                        <input wire:model="password" type="password" class="input input-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="••••••••">
                        @error('password') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Confirm Password</span></label>
                        <input wire:model="confirmPassword" type="password" class="input input-bordered h-11 min-h-11 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-10 flex border-t border-dotted border-base-200 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" wire:model="isActive" class="toggle toggle-success toggle-sm" />
                        <span class="text-[10px] font-black {{ $isActive ? 'text-success' : 'text-base-content/40' }} uppercase tracking-widest">Active Status</span>
                    </div>
                    <div class="flex gap-4">
                        <button type="button" @click="showModal = false" class="btn btn-ghost btn-sm h-11 min-h-11 rounded-2xl text-[10px] font-black uppercase tracking-widest px-8">Discard</button>
                        <button type="submit" class="btn btn-primary btn-sm h-11 min-h-11 rounded-2xl text-[10px] font-black uppercase tracking-widest px-12 shadow-2xl shadow-primary/30">
                            {{ $editingId ? 'Update Identity' : 'Secure Account' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
