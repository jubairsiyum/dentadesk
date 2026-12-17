@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
<div class="flex items-center justify-between mb-6 md:mb-8">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Roles</h1>
        <p class="text-gray-600 text-sm">What each role can access</p>
    </div>
    @if(auth()->user()->hasPermission('roles.manage'))
        <a href="{{ route('admin.roles.create') }}" class="bg-primary-600 text-white px-3 md:px-5 py-2 md:py-2.5 rounded-lg font-medium hover:bg-primary-700 transition flex items-center gap-2 text-sm">
            <i class="fas fa-plus text-xs md:text-sm"></i> <span class="hidden sm:inline">Add</span> Role
        </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permissions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Users</th>
                    @if(auth()->user()->hasPermission('roles.manage'))
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($roles as $role)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $role->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $role->description }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $role->permissions_count }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $role->users_count }}</td>
                        @if(auth()->user()->hasPermission('roles.manage'))
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></a>
                                    @if($role->slug !== 'administrator')
                                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Role?', 'This role will be removed.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">No roles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
