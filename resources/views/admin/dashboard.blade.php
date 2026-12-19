@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
<style>
    .followup-action { width: 100% !important; min-width: 0 !important; height: 32px !important; min-height: 32px !important; max-height: 32px !important; border-radius: 0 !important; box-sizing: border-box !important; }
</style>
{{-- Console Header --}}
<div class="bg-gradient-to-r from-[#0756A5] via-[#1674C8] to-[#3997DE] rounded-xl p-5 mb-5 text-white shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-primary-100 text-[11px] font-mono font-semibold uppercase tracking-wider">
                DentaDesk Clinical Operations
                <span class="text-primary-200/70">·</span>
                {{ now()->format('l, d M Y') }}
            </div>
            <h1 class="text-xl md:text-2xl font-extrabold mt-1">Good day, {{ auth()->user()->name }}</h1>
            <p class="text-primary-100 text-sm mt-1">Your clinic activity, appointments and patient follow-ups are ready for review.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white text-primary-700 hover:bg-primary-50 px-3.5 py-2 rounded-md text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-clipboard-list"></i> Open Daily Register
            </a>
            <a href="{{ route('admin.appointments.create') }}" class="bg-[#DC2626] border border-[#B91C1C] text-white hover:bg-[#B91C1C] px-3.5 py-2 rounded-lg text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-plus"></i> New Appointment
            </a>
        </div>
    </div>
</div>

{{-- All Summary Cards First --}}
<div class="mb-5">
    <div class="flex items-center justify-between mb-2.5">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Clinic Summary</h2>
            <p class="text-xs text-slate-500">Key operational and financial indicators</p>
        </div>
        <span class="text-[10px] font-mono text-slate-400 uppercase">Live data</span>
    </div>

    <div class="grid grid-cols-2 xl:grid-cols-8 gap-2.5">
        <a href="{{ route('admin.appointments.daily-register') }}" class="bg-white border border-primary-200 rounded-md p-3 hover:border-primary-500 hover:shadow-sm transition group">
            <div class="flex items-center justify-between"><span class="text-primary-700 text-[10px] font-bold uppercase">Today</span><i class="fas fa-calendar-day text-primary-500 text-sm"></i></div>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $todayAppointments }}</p>
            <p class="text-[11px] text-slate-500">Appointments</p>
        </a>
        <a href="{{ route('admin.follow-ups.index') }}" class="bg-white border border-amber-200 rounded-md p-3 hover:border-amber-500 hover:shadow-sm transition group">
            <div class="flex items-center justify-between"><span class="text-amber-700 text-[10px] font-bold uppercase">Follow-Up</span><i class="fas fa-bell text-amber-500 text-sm"></i></div>
            <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $followUpStats['actionable_total'] ?? 0 }}</p>
            <p class="text-[11px] text-slate-500">Need attention</p>
        </a>
        <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="bg-white border border-orange-200 rounded-md p-3 hover:border-orange-500 hover:shadow-sm transition group">
            <div class="flex items-center justify-between"><span class="text-orange-700 text-[10px] font-bold uppercase">Pending</span><i class="fas fa-clock text-orange-500 text-sm"></i></div>
            <p class="text-2xl font-extrabold text-orange-700 mt-1">{{ $pendingAppointments }}</p>
            <p class="text-[11px] text-slate-500">Booking requests</p>
        </a>
        <a href="{{ route('admin.patients.index') }}" class="bg-white border border-emerald-200 rounded-md p-3 hover:border-emerald-500 hover:shadow-sm transition group">
            <div class="flex items-center justify-between"><span class="text-emerald-700 text-[10px] font-bold uppercase">Patients</span><i class="fas fa-users text-emerald-500 text-sm"></i></div>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalPatients }}</p>
            <p class="text-[11px] text-slate-500">Registered records</p>
        </a>
        <div class="bg-white border border-emerald-200 rounded-md p-3">
            <div class="flex items-center justify-between"><span class="text-emerald-700 text-[10px] font-bold uppercase">Revenue</span><i class="fas fa-bangladeshi-taka-sign text-emerald-500 text-sm"></i></div>
            <p class="text-lg font-extrabold text-emerald-700 mt-1">৳ {{ number_format($thisMonthRevenue) }}</p>
            <p class="text-[11px] text-slate-500">This month</p>
        </div>
        <div class="bg-white border border-sky-200 rounded-md p-3">
            <div class="flex items-center justify-between"><span class="text-sky-700 text-[10px] font-bold uppercase">Collected</span><i class="fas fa-chart-line text-sky-500 text-sm"></i></div>
            <p class="text-lg font-extrabold text-slate-900 mt-1">৳ {{ number_format($totalRevenue) }}</p>
            <p class="text-[11px] text-slate-500">Total paid</p>
        </div>
        <a href="{{ route('admin.invoices.index') }}" class="bg-white border border-rose-200 rounded-md p-3 hover:border-rose-500 hover:shadow-sm transition">
            <div class="flex items-center justify-between"><span class="text-rose-700 text-[10px] font-bold uppercase">Outstanding</span><i class="fas fa-triangle-exclamation text-rose-500 text-sm"></i></div>
            <p class="text-lg font-extrabold text-rose-700 mt-1">৳ {{ number_format($totalOutstanding) }}</p>
            <p class="text-[11px] text-slate-500">Due balance</p>
        </a>
        <a href="{{ route('admin.prescriptions.index') }}" class="bg-white border border-primary-200 rounded-md p-3 hover:border-primary-500 hover:shadow-sm transition">
            <div class="flex items-center justify-between"><span class="text-primary-700 text-[10px] font-bold uppercase">Prescriptions</span><i class="fas fa-prescription text-primary-500 text-sm"></i></div>
            <p class="text-2xl font-extrabold text-primary-700 mt-1">{{ $totalPrescriptions }}</p>
            <p class="text-[11px] text-slate-500">Issued records</p>
        </a>
    </div>
</div>

{{-- Analytics Comes Before Operational Queues --}}
<div class="flex items-center justify-between mb-2.5">
    <div>
        <h2 class="text-sm font-bold text-slate-900">Clinic Analytics</h2>
        <p class="text-xs text-slate-500">Revenue movement and appointment distribution</p>
    </div>
    <span class="text-[10px] font-mono text-slate-400">Last 12 months</span>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-5">
    <div class="lg:col-span-2 bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <div><h3 class="text-sm font-bold text-slate-900">Revenue Trend</h3><p class="text-xs text-slate-500">Collected payments in Bangladeshi Taka</p></div>
            <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded">৳ BDT</span>
        </div>
        <canvas id="revenueChart" height="155"></canvas>
    </div>
    <div class="bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
        <div class="mb-3"><h3 class="text-sm font-bold text-slate-900">Appointment Status</h3><p class="text-xs text-slate-500">Current scheduling distribution</p></div>
        <canvas id="statusChart" height="170"></canvas>
    </div>
</div>

{{-- Operational Work Queues --}}
<div class="flex items-center justify-between mb-2.5">
    <div class="flex items-center gap-2.5">
        <span class="w-1 h-8 bg-primary-600"></span>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Today's Work Queue</h2>
            <p class="text-xs text-slate-500">Appointments first, then follow-up calls</p>
        </div>
    </div>
    <a href="{{ route('admin.appointments.daily-register') }}" class="inline-flex items-center gap-1.5 bg-primary-600 text-white hover:bg-primary-700 px-3 py-1.5 text-xs font-bold">Open Register <i class="fas fa-arrow-right text-[10px]"></i></a>
</div>
<div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
    {{-- Appointment Queue --}}
    <section class="xl:col-span-7 bg-white rounded-md border border-slate-200 p-4 shadow-2xs">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
            <div><h3 class="text-sm font-bold text-slate-900 flex items-center gap-2"><i class="fas fa-calendar-check text-primary-600"></i> Today's Appointment Queue</h3><p class="text-xs text-slate-500">{{ now()->format('d M Y') }} · Doctor, patient and complaint</p></div>
            <span class="bg-primary-50 border border-primary-200 text-primary-700 text-xs font-mono font-bold px-2 py-1 rounded">{{ $todayAppointments }} total</span>
        </div>
        @if($todayRegister->isEmpty())
            <div class="flex flex-col items-center justify-center text-center py-12 px-4 bg-primary-50/40 border border-dashed border-primary-200">
                <span class="w-14 h-14 bg-primary-600 text-white flex items-center justify-center mb-3"><i class="fas fa-calendar-xmark text-xl"></i></span>
                <p class="text-sm font-bold text-slate-900">No appointments today</p>
                <p class="text-xs text-slate-500 mt-1 mb-4">Add a walk-in patient or check the full register.</p>
                <div class="flex flex-wrap justify-center gap-2">
                    <a href="{{ route('admin.appointments.create') }}" class="inline-flex items-center gap-1.5 bg-primary-600 text-white hover:bg-primary-700 px-3.5 py-2 text-xs font-bold"><i class="fas fa-plus"></i> Walk-in Patient</a>
                    <a href="{{ route('admin.appointments.daily-register') }}" class="inline-flex items-center gap-1.5 bg-white border border-primary-300 text-primary-700 hover:bg-primary-50 px-3.5 py-2 text-xs font-bold"><i class="fas fa-clipboard-list"></i> Daily Register</a>
                </div>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($todayRegister->take(5) as $idx => $apt)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50 -mx-2 px-2 rounded transition">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-md bg-primary-600 text-white text-xs font-mono font-bold flex items-center justify-center flex-shrink-0">#{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0"><div class="flex items-center gap-2 flex-wrap"><a href="{{ route('admin.appointments.show', $apt) }}" class="text-sm font-bold text-slate-900 hover:text-primary-700">{{ $apt->patient_name }}</a><span class="font-mono text-xs text-slate-500">{{ $apt->preferred_time }}</span><span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></div><p class="text-xs text-slate-600 mt-0.5 truncate"><strong class="text-primary-700">{{ $apt->doctor->name ?? 'N/A' }}</strong> · {{ $apt->dental_problem ?: ($apt->department ?: 'General consultation') }}</p></div>
                        </div>
                        <div class="flex items-center gap-1.5 self-end sm:self-center flex-shrink-0"><a href="{{ route('admin.appointments.show', $apt) }}" class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-2.5 py-1.5 rounded text-xs font-bold">Open Visit</a>@if($apt->patient_id)<a href="{{ route('admin.prescriptions.create', ['patient_id' => $apt->patient_id, 'appointment_id' => $apt->id]) }}" class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-2.5 py-1.5 rounded text-xs font-bold">Write Rx</a>@endif</div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between pt-3 mt-2 border-t border-slate-100 text-xs">
                <span class="text-slate-500">Showing {{ min(5, $todayRegister->count()) }} of {{ $todayRegister->count() }}</span>
                <a href="{{ route('admin.appointments.daily-register') }}" class="font-bold text-primary-700 hover:underline">View all <i class="fas fa-arrow-right text-[10px]"></i></a>
            </div>
        @endif
    </section>

    {{-- Follow-Up Queue --}}
    <section class="xl:col-span-5 bg-white rounded-md border border-amber-200 p-4 shadow-2xs">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3"><div><h3 class="text-sm font-bold text-slate-900 flex items-center gap-2"><i class="fas fa-phone-volume text-amber-600"></i> Follow-Up Call Queue</h3><p class="text-xs text-slate-500">Patients due today, overdue or upcoming</p></div></div>
        @if($dashboardFollowUps->isEmpty())
            <div class="flex flex-col items-center justify-center text-center py-12 px-4 bg-amber-50/40 border border-dashed border-amber-200">
                <span class="w-14 h-14 bg-amber-500 text-white flex items-center justify-center mb-3"><i class="fas fa-bell-slash text-xl"></i></span>
                <p class="text-sm font-bold text-slate-900">All follow-ups are clear</p>
                <p class="text-xs text-slate-500 mt-1">No patient calls need attention right now.</p>
            </div>
        @else
            <div class="space-y-2">
                @foreach($dashboardFollowUps->take(5) as $fu)
                    @php $urg = $fu->follow_up_urgency; @endphp
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 hover:shadow-sm transition">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold {{ $urg === 'overdue' ? 'bg-red-100 text-red-700' : ($urg === 'today' ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700') }}">{{ collect(explode(' ', $fu->patient_name))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <a href="{{ route('admin.appointments.show', $fu) }}" class="text-sm font-bold text-slate-900 hover:text-primary-700 truncate">{{ $fu->patient_name }}</a>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $fu->follow_up_badge }}">{{ ucfirst($fu->follow_up_status) }}</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $fu->doctor->name ?? 'Doctor' }} · <span class="font-semibold {{ $urg === 'overdue' ? 'text-red-600' : ($urg === 'today' ? 'text-amber-700' : 'text-slate-600') }}">{{ $fu->next_follow_up_date->format('d M Y') }}</span></p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-700 mt-2.5 truncate">@if($fu->tooth_number)<span class="font-bold text-amber-800">Tooth #{{ $fu->tooth_number }}</span> · @endif{{ $fu->follow_up_notes ?: ($fu->dental_problem ?: 'Scheduled follow-up') }}</p>
                        <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-2 mt-3">
                            <a href="tel:{{ $fu->phone }}" class="followup-action !w-full !h-auto min-w-0 inline-flex items-center justify-center gap-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-2 py-2 text-xs font-bold"><i class="fas fa-phone"></i> <span class="truncate">{{ $fu->phone }}</span></a>
                            @if($fu->follow_up_status !== 'called')
                                <form action="{{ route('admin.appointments.follow-up-called', $fu) }}" method="POST" class="w-full min-w-0">
                                    @csrf @method('PATCH')
                                    <button class="followup-action !w-full !h-auto !min-w-0 !p-2 !rounded-none whitespace-nowrap bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-bold inline-flex items-center justify-center gap-1.5"><i class="fas fa-check"></i> Mark Called</button>
                                </form>
                            @else
                                <span class="followup-action w-full whitespace-nowrap text-xs font-bold text-sky-700 bg-sky-50 px-2 py-2 inline-flex items-center justify-center gap-1.5"><i class="fas fa-check-double"></i> Called</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between pt-3 mt-2 border-t border-slate-100 text-xs">
                <span class="text-slate-500">Showing {{ min(5, $dashboardFollowUps->count()) }} of {{ $dashboardFollowUps->count() }}</span>
                <a href="{{ route('admin.follow-ups.index') }}" class="font-bold text-amber-700 hover:underline">View all <i class="fas fa-arrow-right text-[10px]"></i></a>
            </div>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const revenueData = @json($monthlyRevenue);
    const statusData = @json($appointmentsByStatus);
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: { labels: revenueData.map(d => d.month), datasets: [{ label: 'Revenue (৳)', data: revenueData.map(d => d.revenue), backgroundColor: '#60a5fa', hoverBackgroundColor: '#1674c8', borderRadius: 4, maxBarThickness: 30 }] },
        options: { responsive: true, plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' ৳ ' + Number(ctx.raw).toLocaleString() } } }, scales: { y: { beginAtZero: true, grid: { color: '#e2e8f0' }, ticks: { callback: v => '৳ ' + v.toLocaleString(), font: { size: 10 } } }, x: { grid: { display: false }, ticks: { maxRotation: 45, font: { size: 10 } } } } }
    });
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: { labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'], datasets: [{ data: [statusData.pending, statusData.confirmed, statusData.completed, statusData.cancelled], backgroundColor: ['#fbbf24', '#38bdf8', '#34d399', '#fb7185'], borderWidth: 3, borderColor: '#ffffff' }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12, font: { size: 10 } } } }, cutout: '66%' }
    });
</script>
@endpush
