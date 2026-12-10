@extends('layouts.admin')

@section('title', 'Treatment Details')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.treatments.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Treatments
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">{{ $treatment->treatment_type }}</h1>
            <p class="text-gray-600 text-sm">Treatment record for {{ $treatment->patient->name ?? 'patient' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.treatments.edit', $treatment) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-amber-600 transition text-sm inline-flex items-center gap-2">
                <i class="fas fa-pen"></i> Edit
            </a>
            <form action="{{ route('admin.treatments.destroy', $treatment) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Treatment?', 'This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-600 transition text-sm inline-flex items-center gap-2">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    {{-- Main Content --}}
    <div class="lg:col-span-2 space-y-4 md:space-y-6">
        {{-- Treatment Information --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Treatment Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Treatment Type</label>
                    <p class="text-gray-900 font-medium text-sm">{{ $treatment->treatment_type }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Treatment Date</label>
                    <p class="text-gray-900 font-medium text-sm">{{ $treatment->treatment_date->format('l, M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tooth Number</label>
                    <p class="text-gray-900 text-sm">{{ $treatment->tooth_number ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Cost</label>
                    <p class="text-gray-900 font-medium text-sm">${{ number_format($treatment->cost, 2) }}</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Description</label>
                    <p class="text-gray-700 text-sm">{{ $treatment->description ?: '-' }}</p>
                </div>
                @if($treatment->notes)
                    <div class="sm:col-span-2">
                        <label class="block text-xs text-gray-500 mb-1">Notes</label>
                        <p class="text-gray-700 bg-gray-50 rounded-lg p-3 text-sm">{{ $treatment->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Patient Information --}}
        @if($treatment->patient)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Patient Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Patient ID</label>
                        <a href="{{ route('admin.patients.show', $treatment->patient) }}" class="text-primary-600 hover:text-primary-700 font-mono font-semibold text-sm">{{ $treatment->patient->patient_id }}</a>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Full Name</label>
                        <p class="text-gray-900 font-medium text-sm">{{ $treatment->patient->name }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Phone</label>
                        <p class="text-gray-900">
                            <a href="tel:{{ $treatment->patient->phone }}" class="text-primary-600 hover:text-primary-700 text-sm">{{ $treatment->patient->phone }}</a>
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Email</label>
                        <p class="text-gray-900 text-sm">
                            @if($treatment->patient->email)
                                <a href="mailto:{{ $treatment->patient->email }}" class="text-primary-600 hover:text-primary-700">{{ $treatment->patient->email }}</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Doctor Information --}}
        @if($treatment->doctor)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Doctor</h2>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                        <i class="fas fa-user-md text-primary-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $treatment->doctor->name }}</p>
                        <p class="text-xs text-gray-500">{{ $treatment->doctor->specialization ?? 'General Dentistry' }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 md:space-y-6">
        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('admin.treatments.edit', $treatment) }}" class="flex flex-col items-center gap-1.5 bg-amber-50 text-amber-700 px-3 py-3 rounded-lg font-medium hover:bg-amber-100 transition text-xs">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <form action="{{ route('admin.treatments.destroy', $treatment) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Treatment?', 'This action cannot be undone.')" class="flex flex-col items-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full flex flex-col items-center gap-1.5 bg-red-50 text-red-700 px-3 py-3 rounded-lg font-medium hover:bg-red-100 transition text-xs">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Patient Quick Link --}}
        @if($treatment->patient)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Patient</h2>
                <a href="{{ route('admin.patients.show', $treatment->patient) }}" class="block p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                    <p class="text-sm font-medium text-gray-900">{{ $treatment->patient->name }}</p>
                    <p class="text-xs text-primary-600 font-mono">{{ $treatment->patient->patient_id }}</p>
                </a>
            </div>
        @endif

        {{-- Record Info --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Record Info</h2>
            <div class="space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Created</span>
                    <span class="text-gray-900">{{ $treatment->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Updated</span>
                    <span class="text-gray-900">{{ $treatment->updated_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
