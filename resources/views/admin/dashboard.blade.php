@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
{{-- Welcome & Quick Actions Header --}}
<div class="bg-gradient-to-r from-slate-900 via-primary-900 to-slate-900 rounded-2xl p-5 md:p-6 mb-6 text-white shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-primary-300 text-xs font-bold uppercase tracking-widest">DentaDesk Clinical Overview</span>
            <h1 class="text-xl md:text-2xl font-extrabold mt-1">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">
                Today's Register: <strong class="text-white">{{ $todayAppointments }}</strong> patients ·
                Pending Requests: <strong class="text-amber-300">{{ $pendingAppointments }}</strong> ·
                Follow-Up Calls Needed: <strong class="text-rose-300">{{ $followUpStats['needs_call'] ?? 0 }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.appointments.daily-register') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow">
                <i class="fas fa-clipboard-list"></i> Today's Register
            </a>
            <a href="{{ route('admin.follow-ups.index') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-2.5 rounded-xl text-xs font-extrabold transition inline-flex items-center gap-1.5 shadow">
                <i class="fas fa-phone-volume"></i> Follow-Up Calls ({{ $followUpStats['needs_call'] ?? 0 }})
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-calendar-plus"></i> New Booking
            </a>
            <a href="{{ route('admin.prescriptions.create') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-prescription"></i> New Rx
            </a>
        </div>
    </div>
</div>

{{-- Primary KPI Row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-primary-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Today's Register</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $todayAppointments }}</p>
            </div>
            <div class="w-11 h-11 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                <i class="fas fa-clipboard-list"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.follow-ups.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-amber-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Follow-Up Reminders</p>
                <p class="text-2xl md:text-3xl font-extrabold text-amber-600 mt-1">{{ $followUpStats['actionable_total'] ?? 0 }}</p>
            </div>
            <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition">
                <i class="fas fa-bell"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-orange-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Pending Bookings</p>
                <p class="text-2xl md:text-3xl font-extrabold text-orange-600 mt-1">{{ $pendingAppointments }}</p>
            </div>
            <div class="w-11 h-11 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.patients.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-emerald-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Patients</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $totalPatients }}</p>
            </div>
            <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </a>
</div>

{{-- Daily Register & Follow-Up Call Reminder Hub --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
    {{-- Today's Appointment Register (Left 7 Cols) --}}
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-calendar-day text-primary-600"></i> Today's Patient Appointment Register
                </h2>
                <p class="text-xs text-slate-500">{{ now()->format('l, d M Y') }} · Serial queue, doctor & teeth complaint</p>
            </div>
            <a href="{{ route('admin.appointments.daily-register') }}" class="text-xs font-bold text-primary-600 hover:text-primary-700">
                Open Full Register <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($todayRegister->isEmpty())
            <div class="text-center py-8">
                <p class="text-slate-500 text-sm">No appointments scheduled for today yet.</p>
                <a href="{{ route('admin.appointments.create') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:underline">
                    + Register Walk-In Patient
                </a>
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($todayRegister as $idx => $apt)
                    <div class="p-3.5 rounded-xl border border-slate-200/80 hover:border-primary-300 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-primary-600 text-white text-xs font-extrabold flex items-center justify-center flex-shrink-0">
                                #{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('admin.appointments.show', $apt) }}" class="text-sm font-bold text-slate-900 hover:text-primary-600">
                                        {{ $apt->patient_name }}
                                    </a>
                                    <span class="text-xs font-bold text-slate-500">{{ $apt->preferred_time }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span>
                                </div>
                                <div class="text-xs text-slate-600 mt-0.5">
                                    <span class="font-semibold text-primary-700">{{ $apt->doctor->name ?? 'N/A' }}</span>
                                    ·
                                    @if($apt->tooth_number)
                                        <span class="font-bold text-amber-800">Tooth #{{ $apt->tooth_number }}:</span>
                                    @endif
                                    <span>{{ $apt->dental_problem ?: ($apt->department ?: 'Consultation') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 self-end sm:self-center flex-shrink-0">
                            <a href="{{ route('admin.appointments.show', $apt) }}" class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg text-xs font-bold transition">
                                Consult & History
                            </a>
                            @if($apt->patient_id)
                                <a href="{{ route('admin.prescriptions.create', ['patient_id' => $apt->patient_id, 'appointment_id' => $apt->id]) }}" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-2.5 py-1.5 rounded-lg text-xs font-bold transition">
                                    Write Rx
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Admin Follow-Up Call Reminders (Right 5 Cols) --}}
    <div class="lg:col-span-5 bg-white rounded-2xl border border-amber-200/90 p-5 shadow-xs">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-phone-volume text-amber-600"></i> Patient Follow-Up Call Reminders
                </h2>
                <p class="text-xs text-slate-500">Call patients to remind or reschedule their next dental sitting</p>
            </div>
            <a href="{{ route('admin.follow-ups.index') }}" class="text-xs font-bold text-amber-700 hover:text-amber-800">
                Manage All <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($dashboardFollowUps->isEmpty())
            <div class="text-center py-8">
                <p class="text-slate-500 text-sm">No urgent follow-up calls due right now.</p>
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($dashboardFollowUps as $fu)
                    @php $urg = $fu->follow_up_urgency; @endphp
                    <div class="p-3 rounded-xl border {{ $urg === 'overdue' ? 'border-red-200 bg-red-50/40' : ($urg === 'today' ? 'border-amber-300 bg-amber-50/50' : 'border-slate-200 bg-slate-50/50') }}">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <a href="{{ route('admin.appointments.show', $fu) }}" class="text-sm font-bold text-slate-900 hover:text-primary-600">
                                    {{ $fu->patient_name }}
                                </a>
                                <div class="text-xs text-slate-500">
                                    <a href="tel:{{ $fu->phone }}" class="font-bold text-emerald-700 hover:underline"><i class="fas fa-phone text-[10px]"></i> {{ $fu->phone }}</a>
                                    · {{ $fu->doctor->name ?? '' }}
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-extrabold {{ $urg === 'overdue' ? 'text-red-700' : ($urg === 'today' ? 'text-amber-800' : 'text-primary-700') }}">
                                    {{ $fu->next_follow_up_date->format('d M Y') }}
                                </span>
                                <span class="block text-[10px] font-bold px-2 py-0.5 rounded-full mt-0.5 {{ $fu->follow_up_badge }}">
                                    {{ ucfirst($fu->follow_up_status) }}
                                </span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-700 mt-1.5">
                            @if($fu->tooth_number)<strong class="text-amber-800">#{{ $fu->tooth_number }}:</strong> @endif
                            {{ $fu->follow_up_notes ?: ($fu->dental_problem ?: 'Scheduled Follow-Up') }}
                        </p>

                        <div class="flex items-center justify-between gap-2 mt-2.5 pt-2 border-t border-slate-200/60">
                            <a href="tel:{{ $fu->phone }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-800 inline-flex items-center gap-1">
                                <i class="fas fa-phone"></i> Call Now
                            </a>
                            <div class="flex items-center gap-1.5">
                                @if($fu->follow_up_status !== 'called')
                                    <form action="{{ route('admin.appointments.follow-up-called', $fu) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-sky-600 text-white hover:bg-sky-700 px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                                            Mark Called
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.follow-ups.index') }}" class="bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                                    Reschedule
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Financial & Clinical KPI Row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">This Month Revenue</p>
                <p class="text-xl md:text-2xl font-extrabold text-emerald-600 mt-1">৳{{ number_format($thisMonthRevenue) }}</p>
            </div>
            <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-bangladeshi-taka-sign"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Collected</p>
                <p class="text-xl md:text-2xl font-extrabold text-slate-900 mt-1">৳{{ number_format($totalRevenue) }}</p>
            </div>
            <div class="w-11 h-11 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.invoices.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-red-300 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Outstanding Dues</p>
                <p class="text-xl md:text-2xl font-extrabold text-red-600 mt-1">৳{{ number_format($totalOutstanding) }}</p>
            </div>
            <div class="w-11 h-11 bg-red-50 text-red-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.prescriptions.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-indigo-300 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Prescriptions Issued</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalPrescriptions }}</p>
            </div>
            <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-prescription"></i>
            </div>
        </div>
    </a>
</div>

{{-- Analytics Charts --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 md:p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Clinic Revenue Trend (BDT)</h2>
                <p class="text-xs text-slate-500">Collected payments across the last 12 months</p>
            </div>
            <span class="text-xs font-semibold bg-primary-50 text-primary-700 px-2.5 py-1 rounded-full">৳ Taka</span>
        </div>
        <canvas id="revenueChart" height="190"></canvas>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 md:p-6 shadow-xs">
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-900">Appointments by Status</h2>
            <p class="text-xs text-slate-500">Overall scheduling breakdown</p>
        </div>
        <canvas id="statusChart" height="190"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const revenueData = @json($monthlyRevenue);
    const statusData = @json($appointmentsByStatus);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue (৳)',
                data: revenueData.map(d => d.revenue),
                backgroundColor: 'rgba(13, 148, 136, 0.85)',
                hoverBackgroundColor: 'rgb(15, 118, 110)',
                borderRadius: 6,
                maxBarThickness: 36,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { label: ctx => ' ৳' + Number(ctx.raw).toLocaleString() }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { callback: v => '৳' + v.toLocaleString(), font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { maxRotation: 45, font: { size: 11 } }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: [statusData.pending, statusData.confirmed, statusData.completed, statusData.cancelled],
                backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14, font: { size: 11 } } }
            },
            cutout: '64%',
        }
    });
</script>
@endpush
