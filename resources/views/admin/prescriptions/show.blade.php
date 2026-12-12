@extends('layouts.admin')

@section('title', 'Prescription Details')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.prescriptions.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Prescriptions
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Prescription Details</h1>
            <p class="text-gray-600 text-sm">Prescription for <span class="font-semibold text-primary-600">{{ $prescription->patient->name ?? 'N/A' }}</span></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.prescriptions.print', $prescription) }}" target="_blank" class="bg-blue-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-600 transition text-sm inline-flex items-center gap-2">
                <i class="fas fa-print"></i> Print
            </a>
            <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-amber-600 transition text-sm inline-flex items-center gap-2">
                <i class="fas fa-pen"></i> Edit
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    {{-- Prescription Info --}}
    <div class="lg:col-span-2 space-y-4 md:space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Prescription Information</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Patient</label>
                    <p class="text-gray-900 font-medium text-sm">
                        @if($prescription->patient)
                            <a href="{{ route('admin.patients.show', $prescription->patient) }}" class="hover:text-primary-600">{{ $prescription->patient->name }}</a>
                            <span class="text-gray-500 font-mono text-xs ml-1">({{ $prescription->patient->patient_id }})</span>
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Doctor</label>
                    <p class="text-gray-900 text-sm">{{ $prescription->doctor->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Prescription Date</label>
                    <p class="text-gray-900 text-sm">{{ $prescription->prescription_date?->format('M d, Y') ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Appointment</label>
                    <p class="text-gray-900 text-sm">
                        @if($prescription->appointment)
                            <a href="{{ route('admin.appointments.show', $prescription->appointment) }}" class="text-primary-600 hover:underline font-medium">
                                {{ $prescription->appointment->preferred_date->format('M d, Y') }} (View Consultation)
                            </a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Affected Tooth</label>
                    <p class="text-gray-900 text-sm font-semibold">{{ $prescription->tooth_number ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Diagnosis / Teeth Problem</label>
                    <p class="text-gray-900 text-sm font-semibold">{{ $prescription->diagnosis ?: '-' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Clinical Advice / Notes</label>
                    <p class="text-gray-700 bg-gray-50 rounded-lg p-3 text-sm">{{ $prescription->notes ?: '-' }}</p>
                </div>
                @if($prescription->follow_up_date || $prescription->follow_up_notes)
                    <div class="sm:col-span-2 p-3.5 rounded-xl bg-amber-50 border border-amber-200">
                        <label class="block text-xs font-bold text-amber-900 uppercase mb-1"><i class="fas fa-bell text-amber-600 mr-1"></i> Next Follow-Up Schedule</label>
                        <p class="text-sm font-bold text-slate-900">
                            {{ $prescription->follow_up_date ? $prescription->follow_up_date->format('l, d M Y') : 'Date not set' }}
                            @if($prescription->follow_up_notes)
                                <span class="font-normal text-slate-700"> — {{ $prescription->follow_up_notes }}</span>
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Medicine Items --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base md:text-lg font-semibold text-gray-900">Medicine Items</h2>
                <span class="px-3 py-1 bg-primary-50 text-primary-700 rounded-full text-xs font-medium">{{ $prescription->items->count() }} {{ Str::plural('item', $prescription->items->count()) }}</span>
            </div>
            @if($prescription->items->isEmpty())
                <p class="text-gray-500 text-sm text-center py-6">No medicine items.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Medicine</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dosage</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Frequency</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instructions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($prescription->items as $index => $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->medicine_name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->dosage ?: '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->frequency ?: '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->duration ?: '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->instructions ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 md:space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Actions</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.prescriptions.print', $prescription) }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-blue-500 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-blue-600 transition text-sm">
                    <i class="fas fa-print"></i> Print Prescription
                </a>
                <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="w-full flex items-center justify-center gap-2 bg-amber-500 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-amber-600 transition text-sm">
                    <i class="fas fa-pen"></i> Edit Prescription
                </a>
                <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Prescription?', 'This will permanently remove this prescription and all its items.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-700 px-4 py-2.5 rounded-lg font-medium hover:bg-red-100 transition text-sm">
                        <i class="fas fa-trash"></i> Delete Prescription
                    </button>
                </form>
            </div>
        </div>

        @if($prescription->patient)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Patient Info</h2>
                <div class="space-y-2">
                    <div>
                        <label class="block text-xs text-gray-500">Name</label>
                        <a href="{{ route('admin.patients.show', $prescription->patient) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">{{ $prescription->patient->name }}</a>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Patient ID</label>
                        <p class="text-primary-700 font-mono font-semibold text-sm">{{ $prescription->patient->patient_id }}</p>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Phone</label>
                        <p class="text-gray-900 text-sm">
                            <a href="tel:{{ $prescription->patient->phone }}" class="text-primary-600 hover:text-primary-700">{{ $prescription->patient->phone }}</a>
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if($prescription->doctor)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Doctor Info</h2>
                <div class="space-y-2">
                    <div>
                        <label class="block text-xs text-gray-500">Name</label>
                        <p class="text-gray-900 text-sm font-medium">{{ $prescription->doctor->name }}</p>
                    </div>
                    @if($prescription->doctor->specialization)
                        <div>
                            <label class="block text-xs text-gray-500">Specialization</label>
                            <p class="text-gray-900 text-sm">{{ $prescription->doctor->specialization }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function printPrescription() {
        window.open('{{ route("admin.prescriptions.print", $prescription) }}', '_blank');
    }
</script>
@endpush
@endsection
