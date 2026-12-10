@extends('layouts.admin')

@section('title', 'Appointment Details')

@section('content')
<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.appointments.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Appointments
    </a>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Appointment Details</h1>
        <div class="flex items-center gap-3">
            <span class="px-4 py-1.5 rounded-full text-sm font-medium {{ $appointment->status_badge }} self-start sm:self-auto">
                {{ ucfirst($appointment->status) }}
            </span>
            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-amber-600 transition text-sm inline-flex items-center gap-2">
                <i class="fas fa-pen"></i> Edit
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    {{-- Main Content --}}
    <div class="lg:col-span-2 space-y-4 md:space-y-6">
        {{-- Patient & Appointment Info --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base md:text-lg font-semibold text-gray-900">Patient Information</h2>
                @if($appointment->patient)
                    <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="text-primary-600 hover:text-primary-700 text-xs font-medium">View Full Profile <i class="fas fa-arrow-right text-[10px]"></i></a>
                @endif
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                @if($appointment->patient)
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Patient ID</label>
                        <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="text-primary-600 hover:text-primary-700 font-mono font-semibold text-sm">{{ $appointment->patient->patient_id }}</a>
                    </div>
                @endif
                <div><label class="block text-xs text-gray-500 mb-1">Full Name</label><p class="text-gray-900 font-medium text-sm">{{ $appointment->patient_name }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Phone</label><p><a href="tel:{{ $appointment->phone }}" class="text-primary-600 hover:text-primary-700 text-sm">{{ $appointment->phone }}</a></p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Email</label><p class="text-gray-900 text-sm">{{ $appointment->email ?: '-' }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Age / Gender</label><p class="text-gray-900 text-sm">{{ $appointment->age ?: '-' }} / {{ $appointment->gender ? ucfirst($appointment->gender) : '-' }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Service</label><p class="text-gray-900 text-sm">{{ $appointment->department ?: '-' }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Preferred Date</label><p class="text-gray-900 font-medium text-sm">{{ $appointment->preferred_date->format('l, M d, Y') }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Preferred Time</label><p class="text-gray-900 font-medium text-sm">{{ $appointment->preferred_time }}</p></div>
                <div><label class="block text-xs text-gray-500 mb-1">Doctor</label><p class="text-gray-900 text-sm">{{ $appointment->doctor->name ?? 'N/A' }}</p></div>
            </div>
            @if($appointment->message)
                <div class="mt-4">
                    <label class="block text-xs text-gray-500 mb-1">Patient Message</label>
                    <p class="text-gray-700 bg-gray-50 rounded-lg p-3 text-sm">{{ $appointment->message }}</p>
                </div>
            @endif
        </div>

        {{-- Clinical Notes --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Clinical Notes</h2>
            <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="patient_id" value="{{ $appointment->patient_id }}">
                <input type="hidden" name="patient_name" value="{{ $appointment->patient_name }}">
                <input type="hidden" name="phone" value="{{ $appointment->phone }}">
                <input type="hidden" name="email" value="{{ $appointment->email }}">
                <input type="hidden" name="doctor_id" value="{{ $appointment->doctor_id }}">
                <input type="hidden" name="preferred_date" value="{{ $appointment->preferred_date->format('Y-m-d') }}">
                <input type="hidden" name="preferred_time" value="{{ $appointment->preferred_time }}">
                <input type="hidden" name="status" value="{{ $appointment->status }}">
                <textarea name="clinical_notes" rows="4" placeholder="Add clinical notes, observations, diagnosis..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">{{ old('clinical_notes', $appointment->clinical_notes) }}</textarea>
                <button type="submit" class="mt-2 bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                    <i class="fas fa-save"></i> Save Notes
                </button>
            </form>
        </div>

        {{-- Treatments --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base md:text-lg font-semibold text-gray-900">Treatments</h2>
                @if($appointment->patient)
                    <a href="{{ route('admin.treatments.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}" class="bg-primary-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-700 transition inline-flex items-center gap-1">
                        <i class="fas fa-plus"></i> Add Treatment
                    </a>
                @endif
            </div>
            @if($appointment->treatments->isEmpty())
                <div class="text-center py-6">
                    <i class="fas fa-procedures text-2xl text-gray-300 mb-2"></i>
                    <p class="text-gray-500 text-sm">No treatments recorded for this appointment.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($appointment->treatments as $treatment)
                        <a href="{{ route('admin.treatments.show', $treatment) }}" class="block p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-900">{{ $treatment->treatment_type }}</span>
                                <span class="text-sm font-semibold text-green-600">৳{{ number_format($treatment->cost) }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                @if($treatment->tooth_number)<span><i class="fas fa-tooth"></i> #{{ $treatment->tooth_number }}</span>@endif
                                <span>{{ $treatment->treatment_date->format('M d, Y') }}</span>
                                @if($treatment->description)<span class="truncate">{{ Str::limit($treatment->description, 40) }}</span>@endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Prescriptions --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base md:text-lg font-semibold text-gray-900">Prescriptions</h2>
                @if($appointment->patient)
                    <a href="{{ route('admin.prescriptions.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}" class="bg-primary-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-700 transition inline-flex items-center gap-1">
                        <i class="fas fa-plus"></i> Add Prescription
                    </a>
                @endif
            </div>
            @if($appointment->prescriptions->isEmpty())
                <div class="text-center py-6">
                    <i class="fas fa-prescription text-2xl text-gray-300 mb-2"></i>
                    <p class="text-gray-500 text-sm">No prescriptions for this appointment.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($appointment->prescriptions as $prescription)
                        <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="block p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900">Prescription #{{ $prescription->id }}</span>
                                <span class="text-xs text-gray-500">{{ $prescription->prescription_date->format('M d, Y') }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ $prescription->items->count() }} medication(s) — @foreach($prescription->items->take(3) as $item){{ $item->medicine_name }}{{ !$loop->last ? ', ' : '' }}@endforeach{{ $prescription->items->count() > 3 ? '...' : '' }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Invoices --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base md:text-lg font-semibold text-gray-900">Invoices</h2>
                @if($appointment->patient)
                    <a href="{{ route('admin.invoices.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}" class="bg-primary-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-700 transition inline-flex items-center gap-1">
                        <i class="fas fa-plus"></i> Create Invoice
                    </a>
                @endif
            </div>
            @if($appointment->invoices->isEmpty())
                <div class="text-center py-6">
                    <i class="fas fa-file-invoice-dollar text-2xl text-gray-300 mb-2"></i>
                    <p class="text-gray-500 text-sm">No invoices for this appointment.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($appointment->invoices as $invoice)
                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="block p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-900 font-mono">{{ $invoice->invoice_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span>Total: ৳{{ number_format($invoice->total) }} | Paid: ৳{{ number_format($invoice->paid_amount) }}</span>
                                <span>{{ $invoice->invoice_date->format('M d, Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 md:space-y-6">
        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-2">
                <a href="tel:{{ $appointment->phone }}" class="flex flex-col items-center gap-1.5 bg-green-50 text-green-700 px-3 py-3 rounded-lg font-medium hover:bg-green-100 transition text-xs">
                    <i class="fas fa-phone"></i> Call
                </a>
                @if($appointment->email)
                    <a href="mailto:{{ $appointment->email }}" class="flex flex-col items-center gap-1.5 bg-blue-50 text-blue-700 px-3 py-3 rounded-lg font-medium hover:bg-blue-100 transition text-xs">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                @endif
                @if($appointment->patient)
                    <a href="{{ route('admin.tooth-chart.index', ['patient_id' => $appointment->patient_id]) }}" class="flex flex-col items-center gap-1.5 bg-indigo-50 text-indigo-700 px-3 py-3 rounded-lg font-medium hover:bg-indigo-100 transition text-xs">
                        <i class="fas fa-tooth"></i> Dental Chart
                    </a>
                @endif
                <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Appointment?', 'This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full flex flex-col items-center gap-1.5 bg-red-50 text-red-700 px-3 py-3 rounded-lg font-medium hover:bg-red-100 transition text-xs">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Patient Card --}}
        @if($appointment->patient)
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Patient</h2>
                <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="block p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition mb-3">
                    <p class="text-sm font-medium text-gray-900">{{ $appointment->patient->name }}</p>
                    <p class="text-xs text-primary-600 font-mono">{{ $appointment->patient->patient_id }}</p>
                </a>
                <div class="space-y-2">
                    <a href="{{ route('admin.treatments.create', ['patient_id' => $appointment->patient_id]) }}" class="w-full flex items-center gap-2 bg-purple-50 text-purple-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-purple-100 transition">
                        <i class="fas fa-procedures"></i> Record Treatment
                    </a>
                    <a href="{{ route('admin.prescriptions.create', ['patient_id' => $appointment->patient_id]) }}" class="w-full flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-blue-100 transition">
                        <i class="fas fa-prescription"></i> Write Prescription
                    </a>
                    <a href="{{ route('admin.invoices.create', ['patient_id' => $appointment->patient_id]) }}" class="w-full flex items-center gap-2 bg-amber-50 text-amber-700 px-3 py-2 rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                        <i class="fas fa-file-invoice-dollar"></i> Create Invoice
                    </a>
                </div>
            </div>
        @endif

        {{-- Status Update --}}
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Update Status</h2>
            <form action="{{ route('admin.appointments.update-status', $appointment) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-gray-50 transition text-sm {{ $appointment->status === 'pending' ? 'border-yellow-300 bg-yellow-50' : 'border-gray-200' }}">
                        <input type="radio" name="status" value="pending" {{ $appointment->status === 'pending' ? 'checked' : '' }} class="text-yellow-600 focus:ring-yellow-500">
                        <span class="font-medium text-gray-700">Pending</span>
                    </label>
                    <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-gray-50 transition text-sm {{ $appointment->status === 'confirmed' ? 'border-blue-300 bg-blue-50' : 'border-gray-200' }}">
                        <input type="radio" name="status" value="confirmed" {{ $appointment->status === 'confirmed' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500">
                        <span class="font-medium text-gray-700">Confirmed</span>
                    </label>
                    <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-gray-50 transition text-sm {{ $appointment->status === 'completed' ? 'border-green-300 bg-green-50' : 'border-gray-200' }}">
                        <input type="radio" name="status" value="completed" {{ $appointment->status === 'completed' ? 'checked' : '' }} class="text-green-600 focus:ring-green-500">
                        <span class="font-medium text-gray-700">Completed</span>
                    </label>
                    <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-gray-50 transition text-sm {{ $appointment->status === 'cancelled' ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                        <input type="radio" name="status" value="cancelled" {{ $appointment->status === 'cancelled' ? 'checked' : '' }} class="text-red-600 focus:ring-red-500">
                        <span class="font-medium text-gray-700">Cancelled</span>
                    </label>
                </div>
                <button type="submit" class="w-full mt-3 bg-primary-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                    Update Status
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
