@extends('layouts.admin')

@section('title', 'Manage Prescriptions')

@section('content')
<div class="mb-6 md:mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Prescriptions</h1>
            <p class="text-gray-600 text-sm">Manage patient prescriptions</p>
        </div>
        <a href="{{ route('admin.prescriptions.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm inline-flex items-center gap-2 self-start">
            <i class="fas fa-plus"></i> New Prescription
        </a>
    </div>
</div>

{{-- Search --}}
<div class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6">
    <form action="{{ route('admin.prescriptions.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by patient, doctor, prescription ID..."
            class="flex-1 border border-gray-300 rounded-lg px-3 md:px-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <div class="flex gap-3">
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                <i class="fas fa-search"></i>
            </button>
            @if($search)
                <a href="{{ route('admin.prescriptions.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg font-medium hover:bg-gray-300 transition text-sm">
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($prescriptions as $prescription)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $prescription->patient->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 font-mono">{{ $prescription->patient->patient_id ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $prescription->doctor->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $prescription->prescription_date?->format('M d, Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 bg-primary-50 text-primary-700 rounded-md text-xs font-semibold">
                                {{ $prescription->items->count() }} {{ Str::plural('item', $prescription->items->count()) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="text-amber-600 hover:text-amber-800" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Prescription?', 'This will permanently remove this prescription and all its items.')">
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
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">No prescriptions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $prescriptions->links() }}</div>
</div>

{{-- Mobile Cards --}}
<div class="md:hidden space-y-3">
    @forelse($prescriptions as $prescription)
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <a href="{{ route('admin.prescriptions.show', $prescription) }}">
                        <p class="text-sm font-semibold text-gray-900 hover:text-primary-600">{{ $prescription->patient->name ?? 'N/A' }}</p>
                    </a>
                    @if($prescription->patient)
                        <span class="px-2 py-0.5 bg-primary-50 text-primary-700 rounded text-[10px] font-mono font-semibold">{{ $prescription->patient->patient_id }}</span>
                    @endif
                </div>
                <span class="text-xs text-gray-500">{{ $prescription->prescription_date?->format('M d, Y') ?? '-' }}</span>
            </div>
            <div class="grid grid-cols-2 gap-1.5 text-xs text-gray-500 mb-3">
                <span class="flex items-center gap-1"><i class="fas fa-user-md"></i> {{ $prescription->doctor->name ?? 'N/A' }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-pills"></i> {{ $prescription->items->count() }} {{ Str::plural('item', $prescription->items->count()) }}</span>
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="flex-1 text-center bg-blue-50 text-blue-700 px-3 py-2 rounded-lg font-medium hover:bg-blue-100 transition text-xs">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="flex-1 text-center bg-amber-50 text-amber-700 px-3 py-2 rounded-lg font-medium hover:bg-amber-100 transition text-xs">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Prescription?', 'This will permanently remove this prescription.')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-xs">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">No prescriptions found.</div>
    @endforelse
    <div class="mt-4">{{ $prescriptions->links() }}</div>
</div>
@endsection
