@php
    $selected = collect(old('permissions', isset($role) ? $role->permissions->pluck('id')->all() : []))->map(fn ($id) => (int) $id)->all();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-8">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Role Name *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $role->name ?? '') }}" required
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('name') border-red-500 @enderror">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
        <input type="text" name="description" id="description" value="{{ old('description', $role->description ?? '') }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('description') border-red-500 @enderror">
        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-2 flex items-center justify-between">
    <h2 class="text-sm font-semibold text-gray-900">Permissions</h2>
    @error('permissions') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($modules as $key => $module)
        @php $group = $permissions->get($key, collect()); @endphp
        <div class="border border-gray-200 rounded-lg p-4">
            <p class="text-sm font-semibold text-gray-800 mb-3">{{ $module['label'] }}</p>
            <div class="space-y-2">
                @foreach($group->sortBy(fn ($p) => $p->slug) as $permission)
                    <label class="flex items-center gap-2.5 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                            @checked(in_array($permission->id, $selected, true))
                            class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        {{ ucfirst(str_replace($key . '.', '', $permission->slug)) }}
                    </label>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
