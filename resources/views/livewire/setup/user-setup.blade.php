<div class="h-full flex flex-col bg-white">
    <!-- Legacy Breadcrumb -->
    <div class="px-6 py-4 border-b border-gray-200 flex items-center gap-2 text-sm text-gray-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
        <span class="mx-1">></span>
        <a href="/modules/user-management" class="hover:text-teal-600 transition-colors">User Management</a>
        <span class="mx-1">></span>
        <a href="/modules/user-management/user-setup" class="hover:text-teal-600 transition-colors">User Setup</a>
        <span class="mx-1">></span>
        <span class="font-medium text-gray-700">User</span>
    </div>

    <div class="flex-1 overflow-auto p-6 bg-white">
        <!-- Filter Bar exactly matching Image 3 -->
        <div class="mb-6 flex flex-wrap gap-4 items-end justify-between">
            <div class="flex gap-4 items-end">
                <div class="form-control w-48">
                    <label class="label pb-1"><span class="label-text text-sm font-semibold text-gray-600">Role</span></label>
                    <select wire:model.live="roleFilter" class="select select-bordered select-sm border-gray-300 w-full focus:border-teal-500 focus:ring-teal-500">
                        <option value="">Select Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Pathologist">Pathologist</option>
                        <option value="Technician">Technician</option>
                        <option value="Receptionist">Receptionist</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <div class="relative w-64">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search Table" class="input input-sm border-gray-300 w-full pl-9 focus:border-teal-500 focus:ring-teal-500" />
                    </div>
                    <button class="btn btn-sm bg-teal-500 hover:bg-teal-600 border-none text-white px-6">Search</button>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button wire:click="createNew" onclick="user_modal.showModal()" class="btn btn-sm bg-teal-500 hover:bg-teal-600 border-none text-white gap-2 rounded-full px-4 shadow-[0_2px_10px_rgba(20,184,166,0.2)]">
                    <div class="w-4 h-4 rounded-full border border-white flex items-center justify-center text-xs pb-0.5 leading-none">+</div>
                    Add
                </button>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span>Show</span>
                    <select class="select select-bordered select-sm border-gray-300">
                        <option>15</option>
                        <option>30</option>
                        <option>50</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Data Table exactly matching Image 3 -->
        <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table w-full whitespace-nowrap bg-white">
                    <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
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
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $index => $user)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-3 px-4">{{ $patients->firstItem() ?? 1 + $index }}</td>
                                <td class="py-3 px-4 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-gray-600 uppercase">{{ $user->username }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->sub_org ?? 'LIS' }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->branch }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ rtrim($user->role . ', ' . $user->roles->pluck('name')->implode(', '), ', ') }}</td>
                                <td class="py-3 px-4">
                                    <input type="checkbox" wire:click="toggleActive({{ $user->id }})" class="toggle toggle-sm bg-teal-500 border-teal-500 [--tglbg:white] hover:bg-teal-600" {{ $user->is_active ? 'checked' : '' }} />
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="dropdown dropdown-end">
                                        <label tabindex="0" class="btn btn-ghost btn-xs btn-circle text-gray-400 hover:text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" /></svg>
                                        </label>
                                        <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-36 border border-gray-100">
                                            <li><a wire:click="edit({{ $user->id }})" onclick="user_modal.showModal()">Edit</a></li>
                                            <li><a class="text-error" wire:click="delete({{ $user->id }})">Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-8 text-gray-500">No users found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Registration Modal -->
    <dialog id="user_modal" class="modal" wire:ignore.self>
        <div class="modal-box bg-white rounded-lg max-w-2xl border border-gray-200">
            <h3 class="font-bold text-lg mb-6 text-gray-800 border-b border-gray-100 pb-3">{{ $editMode ? 'Edit User' : 'Add New User' }}</h3>
            <form wire:submit.prevent="save">
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text">Full Name</span></label>
                        <input type="text" wire:model="name" class="input input-bordered focus:border-teal-500 focus:ring-teal-500" required />
                        @error('name') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Username</span></label>
                        <input type="text" wire:model="username" class="input input-bordered focus:border-teal-500 focus:ring-teal-500 uppercase" required />
                        @error('username') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Email Address</span></label>
                        <input type="email" wire:model="email" class="input input-bordered focus:border-teal-500 focus:ring-teal-500" required />
                        @error('email') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">System Role</span></label>
                        <select wire:model="role" class="select select-bordered focus:border-teal-500 focus:ring-teal-500" required>
                            <option value="Admin">Admin</option>
                            <option value="Pathologist">Pathologist</option>
                            <option value="Technician">Technician</option>
                            <option value="Receptionist">Receptionist</option>
                        </select>
                        @error('role') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Sub Organization</span></label>
                        <input type="text" wire:model="subOrg" class="input input-bordered focus:border-teal-500 focus:ring-teal-500" />
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text">Branch</span></label>
                        <input type="text" wire:model="branch" class="input input-bordered focus:border-teal-500 focus:ring-teal-500" />
                    </div>
                    <div class="form-control col-span-2">
                        <label class="label"><span class="label-text">Password {{ $editMode ? '(Leave blank to keep current)' : '' }}</span></label>
                        <input type="password" wire:model="password" class="input input-bordered focus:border-teal-500 focus:ring-teal-500" {{ !$editMode ? 'required' : '' }} />
                        @error('password') <span class="text-error text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-action mt-6 pt-4 border-t border-gray-100">
                    <button type="button" onclick="user_modal.close()" class="btn btn-ghost">Cancel</button>
                    <button type="submit" class="btn bg-teal-500 hover:bg-teal-600 border-none text-white px-8" onclick="user_modal.close()">Save User</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>
</div>
