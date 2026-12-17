@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="flex items-center justify-between mb-6 md:mb-8">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Users</h1>
        <p class="text-gray-600 text-sm">Staff accounts and their roles</p>
    </div>
    @if(auth()->user()->hasPermission('users.manage'))
        <a href="{{ route('admin.users.create') }}" class="bg-primary-600 text-white px-3 md:px-5 py-2 md:py-2.5 rounded-lg font-medium hover:bg-primary-700 transition flex items-center gap-2 text-sm">
            <i class="fas fa-plus text-xs md:text-sm"></i> <span class="hidden sm:inline">Add</span> User
        </a>
    @endif
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    @if(auth()->user()->hasPermission('users.manage'))
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($user->role)
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-primary-50 text-primary-700 text-xs font-semibold">{{ $user->role->name }}</span>
                            @else
                                <span class="text-gray-400 text-xs">No role</span>
                            @endif
                        </td>
                        @if(auth()->user()->hasPermission('users.manage'))
                            <td class="px-6 py-4 text-sm">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete User?', 'This account will be removed.')">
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
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $users->links() }}</div>
</div>
@endsection
