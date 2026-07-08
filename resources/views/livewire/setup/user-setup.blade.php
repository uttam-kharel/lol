<div class="h-full flex flex-col bg-base-100">
    {{-- Modern Header / Breadcrumb --}}
    <div class="px-6 py-4 border-b border-base-200 flex items-center gap-2 text-sm text-base-content/50">
        <x-heroicon-m-home class="w-4 h-4 text-base-content/40" />
        <span class="text-base-content/20">/</span>
        <a href="{{ route('module.show', ['module' => 'user-management']) }}" wire:navigate class="hover:text-primary transition-colors text-base-content/60">User Management</a>
        <span class="text-base-content/20">/</span>
        <a href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'user-setup']) }}" wire:navigate class="hover:text-primary transition-colors text-base-content/60">User Setup</a>
        <span class="text-base-content/20">/</span>
        <span class="font-medium text-base-content">User</span>
    </div>

    <div class="flex-1 overflow-auto p-6 bg-base-100">
        {{-- Filter Bar --}}
        <div class="mb-6 flex flex-wrap gap-4 items-end justify-between">
            <div class="flex gap-4 items-end">
                <div class="form-control w-48">
                    <label class="label pb-1"><span class="label-text text-sm font-semibold text-base-content/60">Role</span></label>
                    {{-- TODO: Replace hardcoded options with dynamic data from $roles or similar --}}
                    <select wire:model.live="roleFilter" class="select select-bordered select-sm border-base-200 w-full focus:border-primary focus:ring-primary">
                        <option value="">Select Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Pathologist">Pathologist</option>
                        <option value="Technician">Technician</option>
                        <option value="Receptionist">Receptionist</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <div class="relative w-64">
                        <x-heroicon-m-magnifying-glass class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30" />
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Table" class="input input-sm border-base-200 w-full pl-9 focus:border-primary focus:ring-primary" />
                    </div>
                    <button class="btn btn-sm bg-primary hover:bg-primary/90 border-none text-primary-content px-6">Search</button>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button wire:click="createNew" onclick="user_modal.showModal()" class="btn btn-sm bg-primary hover:bg-primary/90 border-none text-primary-content gap-2 rounded-full px-4 shadow-[0_2px_10px_rgba(var(--p),0.2)]">
                    <x-heroicon-m-plus class="w-4 h-4" stroke-width="3" />
                    Add
                </button>
                <div class="flex items-center gap-2 text-sm text-base-content/60">
                    <span>Show</span>
                    <select class="select select-bordered select-sm border-base-200">
                        <option>15</option>
                        <option>30</option>
                        <option>50</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Data Table --}}
        <div class="border border-base-200 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table w-full whitespace-nowrap bg-base-100">
                    <thead class="bg-base-200/50 text-base-content/70 border-b border-base-200">
                        <tr>
                            <th class="font-bold py-3 px-4">S.N.</th>
                            <th class="font-bold py-3 px-4">Name</th>
                            <th class="font-bold py-3 px-4">Username</th>
                            <th class="font-bold py-3 px-4">Email</th>
                            <th class="font-bold py-3 px-4">Sub Organization</th>
                            <th class="font-bold py-3 px-4">Branch</th>
                            <th class="font-bold py-3 px-4">Role</th>
                            <th class="font-bold py-3 px-4">Active</th>
                            <th class="font-bold py-3 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-200">
                        @forelse($users as $index => $user)
                            <tr class="hover:bg-primary/5 transition-colors">
                                <td class="py-3 px-4">{{ $users->firstItem() ?? 1 + $index }}</td>
                                <td class="py-3 px-4 font-medium text-base-content">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-base-content/60 uppercase">{{ $user->username }}</td>
                                <td class="py-3 px-4 text-base-content/60">{{ $user->email }}</td>
                                <td class="py-3 px-4 text-base-content/60">{{ $user->sub_org ?? 'LIS' }}</td>
                                <td class="py-3 px-4 text-base-content/60">{{ $user->branch }}</td>
                                <td class="py-3 px-4 text-base-content/60">{{ rtrim($user->role . ', ' . $user->roles->pluck('name')->implode(', '), ', ') }}</td>
                                <td class="py-3 px-4">
                                    <input type="checkbox" wire:click="toggleActive({{ $user->id }})" class="toggle toggle-sm toggle-success" {{ $user->is_active ? 'checked' : '' }} />
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="dropdown dropdown-end">
                                        <label tabindex="0" class="btn btn-ghost btn-xs btn-circle text-base-content/40 hover:text-base-content/60">
                                            <x-heroicon-m-ellipsis-vertical class="w-5 h-5" />
                                        </label>
                                        <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-36 border border-base-200">
                                            <li><a wire:click="edit({{ $user->id }})" onclick="user_modal.showModal()">Edit</a></li>
                                            <li><a class="text-error" wire:click="delete({{ $user->id }})">Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-8 text-base-content/40">No users found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-4 py-3 border-t border-base-200 bg-base-200/30">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Registration Modal --}}
    <dialog id="user_modal" class="modal" wire:ignore.self>
        <div class="modal-box bg-base-100 rounded-lg max-w-2xl border border-base-200">
            <h3 class="font-bold text-lg mb-6 text-base-content border-b border-base-200 pb-3">{{ $editMode ? 'Edit User' : 'Add New User' }}</h3>
            <form wire:submit.prevent="save">
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text">Full Name</span></label>
                        <input type="text" wire:model="name" class="input input-bordered focus:border-primary focus:ring-primary" required />
                        @error('name') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Username</span></label>
                        <input type="text" wire:model="username" class="input input-bordered focus:border-primary focus:ring-primary uppercase" required />
                        @error('username') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Email Address</span></label>
                        <input type="email" wire:model="email" class="input input-bordered focus:border-primary focus:ring-primary" required />
                        @error('email') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">System Role</span></label>
                        <select wire:model="role" class="select select-bordered focus:border-primary focus:ring-primary" required>
                            <option value="Admin">Admin</option>
                            <option value="Pathologist">Pathologist</option>
                            <option value="Technician">Technician</option>
                            <option value="Receptionist">Receptionist</option>
                        </select>
                        @error('role') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Sub Organization</span></label>
                        <input type="text" wire:model="subOrg" class="input input-bordered focus:border-primary focus:ring-primary" />
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Branch</span></label>
                        <input type="text" wire:model="branch" class="input input-bordered focus:border-primary focus:ring-primary" />
                    </div>
                    <div class="form-control col-span-2">
                        <label class="label"><span class="label-text">Password {{ $editMode ? '(Leave blank to keep current)' : '' }}</span></label>
                        <input type="password" wire:model="password" class="input input-bordered focus:border-primary focus:ring-primary" {{ !$editMode ? 'required' : '' }} />
                        @error('password') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-action mt-6 pt-4 border-t border-base-200">
                    <button type="button" onclick="user_modal.close()" class="btn btn-ghost">Cancel</button>
                    <button type="submit" class="btn bg-primary hover:bg-primary/90 border-none text-primary-content px-8" onclick="user_modal.close()">Save User</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>
</div>
