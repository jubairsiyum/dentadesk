@extends('layouts.admin')

@section('title', 'Manage Treatments')

@section('content')
<div class="mb-6 md:mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Treatments</h1>
            <p class="text-gray-600 text-sm">Manage patient treatment records</p>
        </div>
        <a href="{{ route('admin.treatments.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm inline-flex items-center gap-2 self-start">
            <i class="fas fa-plus"></i> New Treatment
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6">
    <form action="{{ route('admin.treatments.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search patient, treatment type..."
            class="flex-1 border border-gray-300 rounded-lg px-3 md:px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <input type="text" name="patient_id" value="{{ $patientId }}" placeholder="Patient ID"
            class="w-full sm:w-40 border border-gray-300 rounded-lg px-3 md:px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <div class="flex gap-3">
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                <i class="fas fa-search"></i>
            </button>
            @if($search || $patientId)
                <a href="{{ route('admin.treatments.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg font-medium hover:bg-gray-300 transition text-sm">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Desktop Table --}}
<div class="hidden md:block bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Treatment Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tooth</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($treatments as $treatment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $treatment->patient->name ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500 font-mono">{{ $treatment->patient->patient_id ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $treatment->treatment_type }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $treatment->tooth ?: '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $treatment->treatment_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($treatment->cost, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $treatment->doctor->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.treatments.show', $treatment) }}" class="text-blue-600 hover:text-blue-800" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.treatments.edit', $treatment) }}" class="text-amber-600 hover:text-amber-800" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.treatments.destroy', $treatment) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Treatment?', 'This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No treatment records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $treatments->links() }}</div>
</div>

{{-- Mobile Cards --}}
<div class="md:hidden space-y-3">
    @forelse($treatments as $treatment)
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-semibold text-gray-900">{{ $treatment->patient->name ?? 'N/A' }}</p>
                    <p class="text-xs text-gray-500 font-mono">{{ $treatment->patient->patient_id ?? '-' }}</p>
                </div>
                <span class="px-2 py-0.5 bg-primary-50 text-primary-700 rounded-full text-[11px] font-medium">
                    {{ $treatment->treatment_type }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-1.5 text-xs text-gray-500 mb-3">
                <span class="flex items-center gap-1"><i class="fas fa-tooth"></i> {{ $treatment->tooth ?: '-' }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-calendar"></i> {{ $treatment->treatment_date->format('M d, Y') }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-dollar-sign"></i> ${{ number_format($treatment->cost, 2) }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-user-md"></i> {{ $treatment->doctor->name ?? 'N/A' }}</span>
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.treatments.show', $treatment) }}" class="flex-1 text-center bg-blue-50 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-100 transition text-xs">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('admin.treatments.edit', $treatment) }}" class="flex-1 text-center bg-amber-50 text-amber-700 px-3 py-2 rounded-lg font-medium hover:bg-amber-100 transition text-xs">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <form action="{{ route('admin.treatments.destroy', $treatment) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Treatment?', 'This action cannot be undone.')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-xs">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">No treatment records found.</div>
    @endforelse
    <div class="mt-4">{{ $treatments->links() }}</div>
</div>
@endsection
