<div class="space-y-6">
    <div class="flex justify-between items-center bg-base-100 p-6 rounded-2xl shadow-sm border border-base-200">
        <div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-info to-primary bg-clip-text text-transparent">Test Setup</h2>
            <p class="text-sm text-base-content/60 mt-1">Configure pathology departments, test groups, tests, and parameters.</p>
        </div>
        <button wire:click="create" class="btn btn-info gap-2" onclick="test_modal.showModal()">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Item
        </button>
    </div>

    <div class="tabs tabs-boxed bg-base-100 p-2 shadow-sm rounded-xl border border-base-200">
        <a wire:click="switchTab('departments')" class="tab tab-lg {{ $activeTab === 'departments' ? 'tab-active' : '' }}">Departments</a>
        <a wire:click="switchTab('groups')" class="tab tab-lg {{ $activeTab === 'groups' ? 'tab-active' : '' }}">Test Groups</a>
        <a wire:click="switchTab('tests')" class="tab tab-lg {{ $activeTab === 'tests' ? 'tab-active' : '' }}">Tests</a>
        <a wire:click="switchTab('parameters')" class="tab tab-lg {{ $activeTab === 'parameters' ? 'tab-active' : '' }}">
            Parameters @if($selectedTestId) <span class="badge badge-sm badge-info ml-2">Filtered</span> @endif
        </a>
    </div>

    <!-- Content Area -->
    <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <table class="table table-zebra w-full">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    @if($activeTab === 'tests')
                        <th>Department</th>
                        <th>Group</th>
                        <th>Method</th>
                        <th>Price</th>
                        <th>Parameters</th>
                    @elseif($activeTab === 'parameters')
                        <th>Header?</th>
                        <th>Unit</th>
                        <th>Ref Range</th>
                    @endif
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $list = [];
                    if ($activeTab === 'departments') $list = $departments;
                    if ($activeTab === 'groups') $list = $groups;
                    if ($activeTab === 'tests') $list = $tests;
                    if ($activeTab === 'parameters') $list = $parameters;
                @endphp
                
                @forelse($list as $item)
                    <tr>
                        <th>{{ $item->id }}</th>
                        <td class="font-medium">
                            @if($activeTab === 'parameters' && $item->is_header)
                                <span class="font-bold underline text-info">{{ $item->name }}</span>
                            @else
                                {{ $item->name }}
                            @endif
                        </td>
                        
                        @if($activeTab === 'tests')
                            <td>{{ $item->department->name ?? 'N/A' }}</td>
                            <td>{{ $item->group->name ?? 'N/A' }}</td>
                            <td>{{ $item->method }}</td>
                            <td>${{ $item->default_price }}</td>
                            <td>
                                <button wire:click="loadParametersForTest({{ $item->id }})" class="btn btn-xs btn-outline btn-info">
                                    {{ $item->parameters->count() }} Params
                                </button>
                            </td>
                        @elseif($activeTab === 'parameters')
                            <td>{!! $item->is_header ? '<div class="badge badge-success badge-sm">Yes</div>' : '<div class="badge badge-ghost badge-sm">No</div>' !!}</td>
                            <td>{{ $item->unit }}</td>
                            <td>{{ $item->reference_range }}</td>
                        @endif
                        
                        <td>
                            <div class="flex gap-2 justify-end">
                                <button wire:click="edit({{ $item->id }})" onclick="test_modal.showModal()" class="btn btn-xs btn-ghost btn-square text-info">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <button wire:click="delete({{ $item->id }})" class="btn btn-xs btn-ghost btn-square text-error" onclick="return confirm('Delete this item?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-base-content/50">
                            No data found for {{ ucfirst($activeTab) }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    <dialog id="test_modal" class="modal" wire:ignore.self>
        <div class="modal-box max-w-lg">
            <h3 class="font-bold text-xl mb-6">
                {{ $editMode ? 'Edit' : 'Create' }} {{ rtrim(ucfirst($activeTab), 's') }}
            </h3>
            
            <form wire:submit.prevent="save">
                <div class="space-y-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text">Name</span></label>
                        <input type="text" wire:model="name" class="input input-bordered w-full" required />
                        @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    @if($activeTab === 'tests')
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-control">
                                <label class="label"><span class="label-text">Department</span></label>
                                <select wire:model="selectedDepartmentId" class="select select-bordered" required>
                                    <option value="">Select Dept...</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-control">
                                <label class="label"><span class="label-text">Test Group</span></label>
                                <select wire:model="selectedGroupId" class="select select-bordered" required>
                                    <option value="">Select Group...</option>
                                    @foreach($groups as $grp)
                                        <option value="{{ $grp->id }}">{{ $grp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-control">
                                <label class="label"><span class="label-text">Method</span></label>
                                <input type="text" wire:model="method" class="input input-bordered" />
                            </div>
                            <div class="form-control">
                                <label class="label"><span class="label-text">Default Price</span></label>
                                <input type="number" step="0.01" wire:model="default_price" class="input input-bordered" />
                            </div>
                            <div class="form-control col-span-2">
                                <label class="label"><span class="label-text">Unit (Optional)</span></label>
                                <input type="text" wire:model="unit" class="input input-bordered" />
                            </div>
                        </div>
                    @endif

                    @if($activeTab === 'parameters')
                        @if(!$selectedTestId)
                            <div class="alert alert-warning mb-4 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                <span>Please assign this parameter to a specific test.</span>
                            </div>
                        @endif
                        <div class="form-control">
                            <label class="label"><span class="label-text">Assign to Test</span></label>
                            <select wire:model="selectedTestId" class="select select-bordered w-full" required>
                                <option value="">Select Test...</option>
                                @foreach($tests as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->department->name ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-control mt-4">
                            <label class="cursor-pointer label justify-start gap-3">
                                <input type="checkbox" wire:model="is_header" class="checkbox checkbox-info" />
                                <span class="label-text">Is this a Header only? (e.g., "DIFFERENTIAL LEUKOCYTE COUNT")</span>
                            </label>
                        </div>

                        @if(!$is_header)
                            <div class="grid grid-cols-2 gap-4">
                                <div class="form-control">
                                    <label class="label"><span class="label-text">Unit</span></label>
                                    <input type="text" wire:model="unit" class="input input-bordered" placeholder="e.g. mg/dl" />
                                </div>
                                <div class="form-control">
                                    <label class="label"><span class="label-text">Reference Range</span></label>
                                    <input type="text" wire:model="reference_range" class="input input-bordered" placeholder="e.g. 70-110" />
                                </div>
                            </div>
                        @endif
                    @endif
                </div>

                <div class="modal-action mt-6">
                    <button type="button" class="btn btn-ghost" onclick="test_modal.close()">Cancel</button>
                    <button type="submit" class="btn btn-info" onclick="test_modal.close()">Save Item</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>
