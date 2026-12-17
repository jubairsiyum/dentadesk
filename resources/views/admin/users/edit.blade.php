@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.users.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Edit User: {{ $user->name }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm p-4 md:p-8">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.users._form')
        <div class="mt-6 md:mt-8 flex flex-col sm:flex-row gap-3">
            <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-primary-700 transition text-sm">Save Changes</button>
            <a href="{{ route('admin.users.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg font-semibold hover:bg-gray-300 transition text-sm text-center">Cancel</a>
        </div>
    </form>
</div>
@endsection
