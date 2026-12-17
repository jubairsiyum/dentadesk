@extends('layouts.admin')

@section('title', 'Daily Appointment Register')

@section('content')
@php
    $selectedCarbon = \Carbon\Carbon::parse($date);
    $prevDate = $selectedCarbon->copy()->subDay()->toDateString();
    $nextDate = $selectedCarbon->copy()->addDay()->toDateString();
    $isToday = $selectedCarbon->isToday();

    $totalSerials = $registerEntries->count();
    $pendingCount = $registerEntries->where('status', 'pending')->count();
    $confirmedCount = $registerEntries->where('status', 'confirmed')->count();
    $completedCount = $registerEntries->where('status', 'completed')->count();
@endphp

<div class="mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-xl md:text-2xl font-bold text-slate-900">Daily Patient Appointment Register</h1>
                @if($isToday)
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full">Today</span>
                @endif
            </div>
            <p class="text-slate-500 text-sm mt-0.5">
                Serial-wise daily patient queue, assigned doctor, teeth problem, past medical records & consultation actions
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.follow-ups.index') }}" class="bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 px-3.5 py-2 rounded-xl font-semibold transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-phone-volume text-amber-600"></i> Follow-Up Reminders
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 px-3.5 py-2 rounded-xl font-semibold transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-list"></i> All Appointments
            </a>
            <a href="{{ route('admin.appointments.create', ['date' => $date]) }}" class="bg-primary-600 text-white px-4 py-2 rounded-xl font-semibold hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5 shadow-sm">
                <i class="fas fa-plus"></i> Register Walk-In / New Appointment
            </a>
        </div>
    </div>
</div>

{{-- Date Navigator & Filter Bar --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 mb-5">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        {{-- Date Stepper --}}
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.appointments.daily-register', ['date' => $prevDate, 'doctor_id' => $doctorId, 'status' => $status]) }}"
               class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold inline-flex items-center gap-1.5 transition">
                <i class="fas fa-chevron-left text-[10px]"></i> Prev Day
            </a>

            <div class="px-3.5 py-1.5 bg-primary-50 border border-primary-200 text-primary-800 rounded-md text-xs sm:text-sm font-mono font-bold flex items-center gap-2">
                <i class="fas fa-calendar-day text-primary-600"></i>
                <span>{{ $selectedCarbon->format('l, d M Y') }}</span>
            </div>

            <a href="{{ route('admin.appointments.daily-register', ['date' => $nextDate, 'doctor_id' => $doctorId, 'status' => $status]) }}"
               class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold inline-flex items-center gap-1.5 transition">
                Next Day <i class="fas fa-chevron-right text-[10px]"></i>
            </a>

            @if(!$isToday)
                <a href="{{ route('admin.appointments.daily-register', ['date' => today()->toDateString(), 'doctor_id' => $doctorId]) }}"
                   class="px-3 py-2 rounded-xl bg-primary-50 text-primary-700 hover:bg-primary-100 text-xs font-bold transition">
                    Jump to Today
                </a>
            @endif
        </div>

        {{-- Filter Form --}}
        <form action="{{ route('admin.appointments.daily-register') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="date" name="date" value="{{ $date }}"
                   class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium focus:ring-2 focus:ring-primary-500">

            <select name="doctor_id" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium focus:ring-2 focus:ring-primary-500">
                <option value="">All Doctors</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ $doctorId === $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                @endforeach
            </select>

            <select name="status" class="border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium focus:ring-2 focus:ring-primary-500">
                <option value="">All Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <button type="submit" class="bg-primary-600 text-white px-3.5 py-2 rounded-xl text-xs font-semibold hover:bg-primary-700 transition">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
        </form>
    </div>
</div>

{{-- Summary Strip --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5">
    <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold text-slate-500 uppercase">Total Serials</p>
            <p class="text-xl font-extrabold text-slate-900">{{ $totalSerials }}</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center"><i class="fas fa-list-ol"></i></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold text-amber-600 uppercase">Waiting / Pending</p>
            <p class="text-xl font-extrabold text-amber-600">{{ $pendingCount }}</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fas fa-hourglass-half"></i></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold text-sky-600 uppercase">Confirmed Queue</p>
            <p class="text-xl font-extrabold text-sky-600">{{ $confirmedCount }}</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center"><i class="fas fa-user-check"></i></div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-semibold text-emerald-600 uppercase">Seen by Doctor</p>
            <p class="text-xl font-extrabold text-emerald-600">{{ $completedCount }}</p>
        </div>
        <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fas fa-check-double"></i></div>
    </div>
</div>

{{-- Register Table --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200/80">
                <tr>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Serial & Time</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Patient & Past History</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Doctor</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Teeth Problem / Complaint</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Rx & Next Follow-Up</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Consultation Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($registerEntries as $index => $entry)
                    @php
                        $pastRxCount = $entry->patient ? $entry->patient->prescriptions->count() : 0;
                        $pastTxCount = $entry->patient ? $entry->patient->treatments->count() : 0;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        {{-- Serial & Time --}}
                        <td class="px-4 py-4 whitespace-nowrap align-top">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-primary-600 text-white text-xs font-extrabold flex items-center justify-center">
                                    #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $entry->preferred_time }}</div>
                                    <span class="inline-block text-[10px] font-semibold px-1.5 py-0.5 rounded uppercase
                                        {{ $entry->visit_type === 'emergency' ? 'bg-red-100 text-red-700' : ($entry->visit_type === 'follow_up' ? 'bg-purple-100 text-purple-700' : 'bg-slate-100 text-slate-600') }}">
                                        {{ str_replace('_', ' ', $entry->visit_type ?? 'new') }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        {{-- Patient & Past History --}}
                        <td class="px-4 py-4 align-top">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <a href="{{ route('admin.appointments.show', $entry) }}" class="text-sm font-bold text-slate-900 hover:text-primary-600">
                                        {{ $entry->patient_name }}
                                    </a>
                                    @if($entry->patient)
                                        <span class="text-[11px] font-mono text-primary-600 ml-1">({{ $entry->patient->patient_id }})</span>
                                    @endif
                                    <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-2">
                                        <a href="tel:{{ $entry->phone }}" class="hover:text-primary-600 font-medium"><i class="fas fa-phone text-[10px]"></i> {{ $entry->phone }}</a>
                                        @if($entry->age || $entry->gender)
                                            <span>· {{ $entry->age ?: '-' }}y / {{ $entry->gender ? ucfirst($entry->gender) : '-' }}</span>
                                        @endif
                                    </div>
                                    {{-- Past Records Badges --}}
                                    <div class="flex flex-wrap gap-1.5 mt-1.5">
                                        @if($pastRxCount > 0 || $pastTxCount > 0)
                                            <a href="{{ route('admin.appointments.show', $entry) }}#history-section" class="inline-flex items-center gap-1 text-[10px] font-semibold bg-primary-50 text-primary-700 px-2 py-0.5 rounded-md hover:bg-primary-100">
                                                <i class="fas fa-history"></i> {{ $pastRxCount }} Rx · {{ $pastTxCount }} Treatments
                                            </a>
                                        @else
                                            <span class="text-[10px] text-slate-400">First visit record</span>
                                        @endif
                                        @if($entry->patient?->is_diabetic)
                                            <span class="text-[10px] font-bold bg-rose-50 text-rose-700 px-1.5 py-0.5 rounded">Diabetic</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Doctor --}}
                        <td class="px-4 py-4 align-top whitespace-nowrap">
                            <div class="text-sm font-semibold text-slate-800">{{ $entry->doctor->name ?? 'Unassigned' }}</div>
                            <div class="text-xs text-slate-500">{{ Str::limit($entry->doctor->specialization ?? '', 26) }}</div>
                        </td>

                        {{-- Teeth Problem / Complaint --}}
                        <td class="px-4 py-4 align-top max-w-xs">
                            @if($entry->tooth_number)
                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold px-2 py-0.5 rounded-md mb-1">
                                    <i class="fas fa-tooth text-amber-600 text-[10px]"></i> Tooth: {{ $entry->tooth_number }}
                                </span>
                            @endif
                            <div class="text-xs font-semibold text-slate-800">
                                {{ $entry->dental_problem ?: ($entry->department ?: 'General Dental Consultation') }}
                            </div>
                            @if($entry->message)
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $entry->message }}</p>
                            @endif
                        </td>

                        {{-- Rx & Next Follow-Up --}}
                        <td class="px-4 py-4 align-top whitespace-nowrap">
                            @if($entry->prescriptions->isNotEmpty())
                                @php $latestRx = $entry->prescriptions->last(); @endphp
                                <div class="mb-1">
                                    <a href="{{ route('admin.prescriptions.print', $latestRx) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-bold bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-md hover:bg-emerald-100">
                                        <i class="fas fa-prescription"></i> Rx Issued ({{ $latestRx->items->count() }} meds) <i class="fas fa-print ml-0.5"></i>
                                    </a>
                                </div>
                            @endif

                            @if($entry->next_follow_up_date)
                                <div class="text-xs">
                                    <span class="font-semibold text-slate-700">Follow-up:</span>
                                    <span class="font-bold text-primary-700">{{ $entry->next_follow_up_date->format('d M Y') }}</span>
                                    @if($entry->follow_up_notes)
                                        <div class="text-[11px] text-slate-500 truncate max-w-[180px]">{{ $entry->follow_up_notes }}</div>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-slate-400">No follow-up set</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-4 align-top whitespace-nowrap">
                            <form action="{{ route('admin.appointments.update-status', $entry) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-bold rounded-lg px-2.5 py-1.5 border-0 cursor-pointer {{ $entry->status_badge }}">
                                    <option value="pending" {{ $entry->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $entry->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $entry->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $entry->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-4 align-top whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.appointments.show', $entry) }}"
                                   class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg text-xs font-bold transition inline-flex items-center gap-1"
                                   title="Open Doctor Consultation & History">
                                    <i class="fas fa-stethoscope"></i> Consult & History
                                </a>
                                @if($entry->patient_id)
                                    <a href="{{ route('admin.prescriptions.create', ['patient_id' => $entry->patient_id, 'appointment_id' => $entry->id]) }}"
                                        class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg text-xs font-bold transition inline-flex items-center gap-1"
                                       title="Write Prescription & Set Next Follow-up">
                                        <i class="fas fa-prescription"></i> Write Rx
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-calendar-xmark text-xl"></i>
                            </div>
                            <p class="text-slate-700 font-semibold text-sm">No appointments registered for {{ $selectedCarbon->format('d M Y') }}</p>
                            <p class="text-slate-400 text-xs mt-1 mb-4">Add a walk-in patient or switch to another date.</p>
                            <a href="{{ route('admin.appointments.create', ['date' => $date]) }}" class="bg-primary-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-primary-700 transition inline-flex items-center gap-1.5">
                                <i class="fas fa-plus"></i> Register Appointment
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
