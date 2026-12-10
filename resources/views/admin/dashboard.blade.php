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
                You have <strong class="text-white">{{ $todayAppointments }}</strong> appointments today and <strong class="text-amber-300">{{ $pendingAppointments }}</strong> pending requests awaiting confirmation.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.appointments.create') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5 shadow">
                <i class="fas fa-calendar-plus"></i> New Appointment
            </a>
            <a href="{{ route('admin.tooth-chart.index') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-tooth"></i> Dental Chart
            </a>
            <a href="{{ route('admin.prescriptions.create') }}" class="bg-white/10 hover:bg-white/20 text-white border border-white/15 px-4 py-2.5 rounded-xl text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fas fa-prescription"></i> New Rx
            </a>
        </div>
    </div>
</div>

{{-- Primary KPI Row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    <a href="{{ route('admin.patients.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-primary-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Total Patients</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $totalPatients }}</p>
            </div>
            <div class="w-11 h-11 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.appointments.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-amber-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Today's Appointments</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $todayAppointments }}</p>
            </div>
            <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition">
                <i class="fas fa-calendar-day"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-orange-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Pending Requests</p>
                <p class="text-2xl md:text-3xl font-extrabold text-orange-600 mt-1">{{ $pendingAppointments }}</p>
            </div>
            <div class="w-11 h-11 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.treatments.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-emerald-300 hover:shadow-md transition group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Treatments (Month)</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">{{ $thisMonthTreatments }}</p>
            </div>
            <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                <i class="fas fa-procedures"></i>
            </div>
        </div>
    </a>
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

{{-- Activity Lists --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Top Treatments --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 md:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Top Procedures</h2>
            <a href="{{ route('admin.treatments.index') }}" class="text-primary-600 hover:text-primary-700 text-xs font-semibold">All</a>
        </div>
        @forelse($topServices as $service)
            <div class="flex items-center justify-between py-2.5 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <span class="text-xs sm:text-sm font-medium text-slate-700 truncate pr-2">{{ $service->treatment_type }}</span>
                <span class="text-xs font-bold bg-primary-50 text-primary-700 px-2.5 py-1 rounded-full">{{ $service->count }}</span>
            </div>
        @empty
            <p class="text-slate-400 text-sm text-center py-6">No treatment records yet.</p>
        @endforelse
    </div>

    {{-- Recent Treatments --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 md:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Recent Treatments</h2>
            <a href="{{ route('admin.treatments.index') }}" class="text-primary-600 hover:text-primary-700 text-xs font-semibold">View All</a>
        </div>
        @forelse($recentTreatments as $treatment)
            <div class="py-2.5 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-900">{{ $treatment->patient->name ?? 'N/A' }}</span>
                    <span class="text-xs font-bold text-emerald-600">৳{{ number_format($treatment->cost) }}</span>
                </div>
                <div class="flex items-center justify-between mt-0.5 text-xs text-slate-500">
                    <span class="truncate pr-2">{{ $treatment->treatment_type }}</span>
                    <span class="flex-shrink-0">{{ $treatment->treatment_date->format('d M') }}</span>
                </div>
            </div>
        @empty
            <p class="text-slate-400 text-sm text-center py-6">No treatments yet.</p>
        @endforelse
    </div>

    {{-- Recent Appointments --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 md:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Recent Appointments</h2>
            <a href="{{ route('admin.appointments.index') }}" class="text-primary-600 hover:text-primary-700 text-xs font-semibold">View All</a>
        </div>
        @forelse($recentAppointments->take(6) as $appointment)
            <a href="{{ route('admin.appointments.show', $appointment) }}" class="block py-2.5 hover:bg-slate-50 -mx-2 px-2 rounded-lg transition {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-900">{{ $appointment->patient_name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $appointment->status_badge }}">{{ ucfirst($appointment->status) }}</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">{{ $appointment->preferred_date->format('d M Y') }} · {{ $appointment->preferred_time }} · {{ Str::limit($appointment->department, 24) }}</p>
            </a>
        @empty
            <p class="text-slate-400 text-sm text-center py-6">No appointments yet.</p>
        @endforelse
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
