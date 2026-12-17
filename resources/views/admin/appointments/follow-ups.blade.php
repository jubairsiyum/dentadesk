@extends('layouts.admin')

@section('title', 'Patient Follow-Up Reminders & Call List')

@section('content')
<div class="mb-6" x-data="{
    rescheduleOpen: false,
    activeId: null,
    activePatient: '',
    activePhone: '',
    activeDate: '',
    activeNotes: '',
    bookAppointment: false,
    preferredTime: '10:30',
    actionUrl: '',
    openReschedule(id, patient, phone, date, notes, url) {
        this.activeId = id;
        this.activePatient = patient;
        this.activePhone = phone;
        this.activeDate = date;
        this.activeNotes = notes || '';
        this.bookAppointment = false;
        this.preferredTime = '10:30';
        this.actionUrl = url;
        this.rescheduleOpen = true;
    }
}">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-slate-900">Follow-Up Reminders & Patient Call List</h1>
            <p class="text-slate-500 text-sm mt-0.5">
                Track patients due for their next dental sitting, call to remind them manually, or reschedule their follow-up date
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 px-3.5 py-2 rounded-xl font-semibold transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-clipboard-list"></i> Daily Register
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-xl font-semibold hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-plus"></i> Book New Appointment
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('admin.follow-ups.index', ['filter' => 'overdue']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'overdue' ? 'border-red-500 ring-2 ring-red-500/20' : 'border-slate-200/80' }} p-4 hover:shadow-sm transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-red-600 uppercase">Overdue Follow-Ups</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['overdue'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Date passed · Call to reschedule</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i class="fas fa-calendar-xmark"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.follow-ups.index', ['filter' => 'today']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'today' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200/80' }} p-4 hover:shadow-sm transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-amber-600 uppercase">Due Today</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['today'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Scheduled for today</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.follow-ups.index', ['filter' => 'upcoming']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'upcoming' ? 'border-primary-500 ring-2 ring-primary-500/20' : 'border-slate-200/80' }} p-4 hover:shadow-sm transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-primary-600 uppercase">Upcoming (7 Days)</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['upcoming_7_days'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Call in advance to confirm</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.follow-ups.index', ['filter' => 'called']) }}"
           class="bg-white rounded-2xl border {{ $filter === 'called' ? 'border-sky-500 ring-2 ring-sky-500/20' : 'border-slate-200/80' }} p-4 hover:shadow-sm transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-sky-600 uppercase">Called & Informed</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['called'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Patient contacted by admin</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i class="fas fa-phone-check"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Filter Tabs & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex flex-wrap gap-1.5">
                @php
                    $tabs = [
                        'actionable' => 'Needs Attention (Overdue + Next 7d)',
                        'overdue' => 'Overdue',
                        'today' => 'Due Today',
                        'upcoming' => 'All Upcoming',
                        'called' => 'Called / Informed',
                        'completed' => 'Completed',
                        'all' => 'All Follow-Ups',
                    ];
                @endphp
                @foreach($tabs as $key => $label)
                    <a href="{{ route('admin.follow-ups.index', ['filter' => $key, 'doctor_id' => $doctorId, 'search' => $search]) }}"
                       class="px-3 py-1.5 rounded text-xs font-semibold transition border {{ $filter === $key ? 'bg-primary-600 text-white border-primary-700' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.follow-ups.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search patient, phone, tooth..."
                       class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs focus:ring-2 focus:ring-primary-500">
                <select name="doctor_id" class="border border-slate-300 rounded-xl px-3 py-1.5 text-xs focus:ring-2 focus:ring-primary-500">
                    <option value="">All Doctors</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ $doctorId === $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-primary-600 text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-primary-700 transition">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Follow-Up Reminders Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200/80">
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Next Follow-Up Date</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Patient & Direct Call</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Doctor & Last Visit</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tooth Problem & Follow-Up Reason</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Call Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Admin Reminder Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($followUps as $item)
                        @php
                            $urgency = $item->follow_up_urgency;
                            $phoneDigits = preg_replace('/[^0-9]/', '', $item->phone);
                            if (str_starts_with($phoneDigits, '01')) {
                                $waPhone = '88' . $phoneDigits;
                            } else {
                                $waPhone = $phoneDigits;
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ $urgency === 'overdue' ? 'bg-red-50/30' : ($urgency === 'today' ? 'bg-amber-50/40' : '') }}">
                            {{-- Follow-Up Date --}}
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <div class="text-sm font-extrabold text-slate-900">
                                    {{ $item->next_follow_up_date->format('d M Y') }}
                                </div>
                                <div class="text-[11px] text-slate-500">{{ $item->next_follow_up_date->format('l') }}</div>
                                <div class="mt-1">
                                    @if($urgency === 'overdue')
                                        <span class="inline-flex items-center gap-1 bg-red-100 text-red-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                            <i class="fas fa-exclamation-circle"></i> Overdue ({{ $item->next_follow_up_date->diffForHumans() }})
                                        </span>
                                    @elseif($urgency === 'today')
                                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                            <i class="fas fa-bell animate-bounce"></i> Due Today
                                        </span>
                                    @elseif($urgency === 'soon')
                                        <span class="inline-flex items-center gap-1 bg-primary-100 text-primary-800 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                            In {{ today()->diffInDays($item->next_follow_up_date) }} day(s)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                            {{ $item->next_follow_up_date->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Patient & Call --}}
                            <td class="px-4 py-4 align-top">
                                <a href="{{ route('admin.appointments.show', $item) }}" class="text-sm font-bold text-slate-900 hover:text-primary-600">
                                    {{ $item->patient_name }}
                                </a>
                                @if($item->patient)
                                    <span class="text-[11px] font-mono text-primary-600 block">{{ $item->patient->patient_id }}</span>
                                @endif
                                <div class="flex items-center gap-2 mt-1.5">
                                    <a href="tel:{{ $item->phone }}" class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg text-xs font-bold transition">
                                        <i class="fas fa-phone-volume text-[10px]"></i> {{ $item->phone }}
                                    </a>
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Assalamu Alaikum ' . $item->patient_name . ', this is a reminder from DentaDesk Dental Care regarding your dental follow-up with ' . ($item->doctor->name ?? 'our doctor') . ' scheduled on ' . $item->next_follow_up_date->format('d M Y') . '.') }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center w-7 h-7 bg-green-500 text-white rounded-lg hover:bg-green-600 transition text-xs"
                                       title="Send WhatsApp Reminder">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </div>
                            </td>

                            {{-- Doctor & Last Visit --}}
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-800">{{ $item->doctor->name ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-500">Last visit: {{ $item->preferred_date->format('d M Y') }}</div>
                                @if($item->prescriptions->isNotEmpty())
                                    <a href="{{ route('admin.prescriptions.show', $item->prescriptions->last()) }}" class="text-[11px] text-primary-600 hover:underline font-medium">
                                        <i class="fas fa-prescription"></i> View Last Rx
                                    </a>
                                @endif
                            </td>

                            {{-- Tooth Problem & Follow-Up Reason --}}
                            <td class="px-4 py-4 align-top max-w-xs">
                                @if($item->tooth_number)
                                    <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded mb-1">
                                        <i class="fas fa-tooth"></i> Tooth #{{ $item->tooth_number }}
                                    </span>
                                @endif
                                <div class="text-xs font-bold text-slate-800">
                                    {{ $item->follow_up_notes ?: 'Routine Dental Follow-up' }}
                                </div>
                                @if($item->dental_problem || $item->clinical_notes)
                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">
                                        Prev: {{ $item->dental_problem ?: $item->clinical_notes }}
                                    </p>
                                @endif
                            </td>

                            {{-- Call Status --}}
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->follow_up_badge }}">
                                    @if($item->follow_up_status === 'called')
                                        <i class="fas fa-check-circle mr-1"></i> Called & Informed
                                    @elseif($item->follow_up_status === 'rescheduled')
                                        <i class="fas fa-calendar-check mr-1"></i> Rescheduled
                                    @elseif($item->follow_up_status === 'completed')
                                        <i class="fas fa-check-double mr-1"></i> Completed
                                    @else
                                        <i class="fas fa-clock mr-1"></i> Pending Call
                                    @endif
                                </span>
                                @if($item->follow_up_called_at)
                                    <div class="text-[10px] text-slate-400 mt-1">
                                        Last action: {{ $item->follow_up_called_at->format('d M, h:i A') }}
                                    </div>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-4 align-top whitespace-nowrap text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if($item->follow_up_status !== 'called' && $item->follow_up_status !== 'completed')
                                        <form action="{{ route('admin.appointments.follow-up-called', $item) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-sky-600 text-white hover:bg-sky-700 px-3 py-1.5 rounded-lg text-xs font-bold transition inline-flex items-center gap-1"
                                                    title="Mark that you called and informed the patient">
                                                <i class="fas fa-phone-check"></i> Mark Called
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            @click="openReschedule(
                                                {{ $item->id }},
                                                @js($item->patient_name),
                                                @js($item->phone),
                                                '{{ $item->next_follow_up_date->format('Y-m-d') }}',
                                                @js($item->follow_up_notes),
                                                '{{ route('admin.appointments.follow-up-reschedule', $item) }}'
                                            )"
                                            class="bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 px-3 py-1.5 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                                        <i class="fas fa-calendar-alt"></i> Reschedule / Book
                                    </button>

                                    <a href="{{ route('admin.appointments.show', $item) }}"
                                       class="bg-slate-100 text-slate-700 hover:bg-slate-200 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"
                                       title="View Consultation & History">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-bell-slash text-xl"></i>
                                </div>
                                <p class="text-slate-700 font-semibold text-sm">No follow-up reminders found for this filter</p>
                                <p class="text-slate-400 text-xs mt-1">When doctors set a next follow-up date on a prescription or consultation, it appears here automatically.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $followUps->links() }}</div>
    </div>

    {{-- Reschedule / Book Follow-Up Modal --}}
    <div x-show="rescheduleOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div @click.away="rescheduleOpen = false" class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Reschedule / Confirm Follow-Up</h3>
                    <p class="text-xs text-slate-500"><span x-text="activePatient" class="font-semibold text-slate-700"></span> · <span x-text="activePhone"></span></p>
                </div>
                <button type="button" @click="rescheduleOpen = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form :action="actionUrl" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Next Follow-Up Date *</label>
                    <input type="date" name="next_follow_up_date" x-model="activeDate" required
                           class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Follow-Up Purpose / Call Notes</label>
                    <textarea name="follow_up_notes" x-model="activeNotes" rows="3"
                              placeholder="e.g. Called patient, rescheduled to next Tuesday for crown cementation..."
                              class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-primary-500"></textarea>
                </div>

                <div class="p-3.5 bg-primary-50/70 border border-primary-200 rounded-xl space-y-3">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="book_appointment" value="1" x-model="bookAppointment"
                               class="mt-0.5 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-xs font-semibold text-slate-800">
                            Also create a Confirmed Appointment in the Daily Register for this follow-up date
                        </span>
                    </label>

                    <div x-show="bookAppointment" class="pt-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Preferred Time Slot</label>
                        <input type="time" name="preferred_time" x-model="preferredTime"
                               class="w-full border border-slate-300 bg-white rounded-lg px-3 py-1.5 text-xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="rescheduleOpen = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-primary-600 text-white text-xs font-bold hover:bg-primary-700 transition">
                        <i class="fas fa-save mr-1"></i> Save Follow-Up
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
