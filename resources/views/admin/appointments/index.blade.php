@extends('layouts.admin')

@section('title', 'Manage Appointments')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">All Appointments</h1>
            <p class="text-gray-600 text-sm">Search and filter all patient appointments, teeth problems, and follow-up schedules</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white border border-slate-300 text-slate-800 px-3.5 py-2 rounded-md font-semibold hover:bg-slate-50 transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-clipboard-list text-primary-600"></i> Today's Register
            </a>
            <a href="{{ route('admin.follow-ups.index') }}" class="bg-amber-50 text-amber-800 border border-amber-200 px-3.5 py-2 rounded-lg font-medium hover:bg-amber-100 transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-bell text-amber-600"></i> Follow-Up Calls
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-plus"></i> New Appointment
            </a>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm p-3 md:p-4 mb-4 md:mb-6">
    <form action="{{ route('admin.appointments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search patient, phone, tooth..."
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <input type="date" name="date" value="{{ $date }}"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
        <select name="doctor_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
            <option value="">All Doctors</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc->id }}" {{ $doctorId === $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
            @endforeach
        </select>
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
            <option value="">All Status</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-primary-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-700 transition text-sm">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            @if($search || $status || $date || $doctorId)
                <a href="{{ route('admin.appointments.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg font-medium hover:bg-gray-300 transition text-sm flex items-center">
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
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teeth Problem / Service</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visit Date & Time</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Next Follow-Up</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">{{ $appointment->patient_name }}</div>
                            <div class="text-xs text-gray-500">{{ $appointment->phone }} · {{ $appointment->age ?: '-' }}y/{{ $appointment->gender ? ucfirst($appointment->gender[0]) : '-' }}</div>
                            @if($appointment->patient)
                                <span class="text-[10px] font-mono text-primary-600">{{ $appointment->patient->patient_id }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="font-medium">{{ $appointment->doctor->name ?? 'N/A' }}</div>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-700 max-w-xs">
                            @if($appointment->tooth_number)
                                <span class="inline-block bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-1.5 py-0.5 rounded mb-0.5">
                                    <i class="fas fa-tooth"></i> #{{ $appointment->tooth_number }}
                                </span>
                            @endif
                            <div class="font-medium text-xs text-slate-800">{{ $appointment->dental_problem ?: ($appointment->department ?: '-') }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">
                            <div class="font-medium">{{ $appointment->preferred_date->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $appointment->preferred_time }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-xs">
                            @if($appointment->next_follow_up_date)
                                <div class="font-bold text-primary-700">{{ $appointment->next_follow_up_date->format('d M Y') }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $appointment->follow_up_badge }}">
                                    {{ ucfirst($appointment->follow_up_status) }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold {{ $appointment->status_badge }}">
                                <i class="fas {{ match($appointment->status) { 'pending' => 'fa-clock', 'confirmed' => 'fa-circle-check', 'completed' => 'fa-check-double', 'cancelled' => 'fa-ban', default => 'fa-circle' } }} text-[11px]"></i>
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.appointments.show', $appointment) }}" class="inline-flex items-center gap-1.5 bg-blue-600 text-white hover:bg-blue-700 px-3 py-2 rounded-lg text-xs font-bold shadow-sm" title="Consult & History">
                                    <i class="fas fa-stethoscope"></i> Consult
                                </a>
                                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="w-9 h-9 inline-flex items-center justify-center bg-amber-500 text-white hover:bg-amber-600 rounded-lg shadow-sm text-white" title="Edit">
                                    <i class="fas fa-pen text-sm text-white"></i>
                                </a>
                                <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" class="inline" onsubmit="event.preventDefault(); swalConfirm(this, 'Delete Appointment?', 'This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-9 h-9 inline-flex items-center justify-center bg-red-500 text-white hover:bg-red-600 rounded-lg shadow-sm" title="Delete">
                                        <i class="fas fa-trash text-sm text-white"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No appointments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $appointments->links() }}</div>
</div>

{{-- Mobile Cards --}}
<div class="md:hidden space-y-3">
    @forelse($appointments as $appointment)
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-semibold text-gray-900">{{ $appointment->patient_name }}</p>
                    <p class="text-xs text-gray-500">{{ $appointment->phone }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $appointment->status_badge }}">
                    {{ ucfirst($appointment->status) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-1.5 text-xs text-gray-600 mb-3">
                <span class="flex items-center gap-1"><i class="fas fa-user-md text-primary-600"></i> {{ $appointment->doctor->name ?? 'N/A' }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-tooth text-amber-600"></i> {{ $appointment->tooth_number ?: ($appointment->dental_problem ?: $appointment->department ?: '-') }}</span>
                <span class="flex items-center gap-1"><i class="fas fa-calendar"></i> {{ $appointment->preferred_date->format('M d, Y') }} ({{ $appointment->preferred_time }})</span>
                @if($appointment->next_follow_up_date)
                    <span class="flex items-center gap-1 text-primary-700 font-semibold"><i class="fas fa-bell"></i> Next: {{ $appointment->next_follow_up_date->format('d M Y') }}</span>
                @endif
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                <a href="{{ route('admin.appointments.show', $appointment) }}" class="flex-1 text-center bg-primary-50 text-primary-700 px-3 py-2 rounded-lg font-medium hover:bg-primary-100 transition text-xs">
                    <i class="fas fa-stethoscope"></i> Consult & History
                </a>
                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="flex-1 text-center bg-amber-50 text-amber-700 px-3 py-2 rounded-lg font-medium hover:bg-amber-100 transition text-xs">
                    <i class="fas fa-pen"></i> Edit
                </a>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-500 text-sm">No appointments found.</div>
    @endforelse
    <div class="mt-4">{{ $appointments->links() }}</div>
</div>
@endsection
