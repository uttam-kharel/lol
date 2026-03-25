<div class="h-full flex flex-col bg-white">
    <!-- Breadcrumb + Action Bar -->
    <div class="px-6 py-4 border-b border-gray-200 flex flex-wrap gap-4 items-center justify-between sticky top-0 bg-white z-10">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
            <span class="mx-1">></span>
            <a href="/modules/user-management" class="hover:text-teal-600 transition-colors">User Management</a>
            <span class="mx-1">></span>
            <span class="text-gray-700 font-medium">User Setup</span>
        </div>

        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold text-gray-600">Active Role:</span>
                <select wire:model.live="activeRoleId" class="select select-bordered select-sm border-gray-300 w-48 focus:border-teal-500">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <button wire:click="save" class="btn btn-sm bg-teal-500 hover:bg-teal-600 text-white border-none px-6 rounded-md shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                Save
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="p-4 mx-6 mt-4 rounded-xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center gap-3">
            <span class="font-medium">{{ session('message') }}</span>
        </div>
    @endif

    <div class="flex-1 overflow-auto p-6 bg-white">
        <div class="border border-gray-200 rounded-lg overflow-hidden">
            <table class="table w-full whitespace-nowrap bg-white">
                <thead class="bg-gray-50 text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="font-bold py-3 px-4 w-full">Privilege [Sub Org Name: LIS]</th>
                        <th class="font-bold py-3 px-6 text-center">Create</th>
                        <th class="font-bold py-3 px-6 text-center">Read</th>
                        <th class="font-bold py-3 px-6 text-center">Update</th>
                        <th class="font-bold py-3 px-6 text-center">Delete</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100/60">
                    @foreach($tree as $module => $submodules)
                        @php $modKey = \Illuminate\Support\Str::slug($module); @endphp

                        <!-- Top Level Module Row -->
                        <tr class="hover:bg-gray-50/30">
                            <td class="py-2.5 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 rounded-full bg-blue-500 text-white flex items-center justify-center text-[14px] font-bold leading-none select-none cursor-pointer pb-0.5">
                                        {{ empty($submodules) ? '+' : '-' }}
                                    </div>
                                    <span class="font-medium text-gray-800">{{ $module }}</span>
                                </div>
                            </td>
                            @if(empty($submodules))
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.create" class="checkbox checkbox-sm rounded outline-gray-300" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.read" class="checkbox checkbox-sm rounded outline-gray-300" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.update" class="checkbox checkbox-sm rounded outline-gray-300" /></td>
                                <td class="text-center"><input type="checkbox" wire:model="privileges.{{ $modKey }}.delete" class="checkbox checkbox-sm rounded outline-gray-300" /></td>
                            @else
                                <td colspan="4"></td>
                            @endif
                        </tr>

                        <!-- Submodules -->
                        @if(!empty($submodules))
                            @foreach($submodules as $submodule => $leaves)
                                @php $subKey = \Illuminate\Support\Str::slug($submodule); @endphp
                                <tr class="hover:bg-gray-50/30">
                                    <td class="py-2.5 px-4 pl-10">
                                        <div class="flex items-center gap-2">
                                            <div class="w-4 h-4 rounded-full bg-blue-400 text-white flex items-center justify-center text-[14px] font-bold leading-none select-none cursor-pointer pb-0.5">-</div>
                                            <span class="text-gray-700">{{ $submodule }}</span>
                                        </div>
                                    </td>
                                    <td colspan="4"></td>
                                </tr>

                                <!-- Leaves -->
                                @foreach($leaves as $leaf)
                                    @php
                                        $leafKey = \Illuminate\Support\Str::slug($leaf);
                                        $path = "{$modKey}.{$subKey}.{$leafKey}";
                                    @endphp
                                    <tr class="hover:bg-teal-50/40 {{ $loop->index % 2 === 0 ? 'bg-gray-50/30' : '' }}">
                                        <td class="py-2.5 px-4 pl-16">
                                            <div class="flex items-center gap-2">
                                                <div class="w-4 h-4 rounded-full bg-teal-400 text-white flex items-center justify-center text-[12px] font-bold leading-none select-none pb-0.5">+</div>
                                                <span class="text-gray-600 font-medium">{{ $leaf }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center py-2.5"><input type="checkbox" wire:model="privileges.{{ $path }}.create" class="checkbox checkbox-sm rounded border-gray-300 checked:bg-teal-500" /></td>
                                        <td class="text-center py-2.5"><input type="checkbox" wire:model="privileges.{{ $path }}.read" class="checkbox checkbox-sm rounded border-gray-300 checked:bg-teal-500" /></td>
                                        <td class="text-center py-2.5"><input type="checkbox" wire:model="privileges.{{ $path }}.update" class="checkbox checkbox-sm rounded border-gray-300 checked:bg-teal-500" /></td>
                                        <td class="text-center py-2.5"><input type="checkbox" wire:model="privileges.{{ $path }}.delete" class="checkbox checkbox-sm rounded border-gray-300 checked:bg-teal-500" /></td>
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
