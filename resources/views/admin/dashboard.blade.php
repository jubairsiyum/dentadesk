@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
{{-- Clean Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-stone-900">Chamber Overview</h1>
        <p class="text-sm text-stone-500 mt-0.5">
            {{ $todayAppointments }} appointments scheduled today · {{ $pendingAppointments }} pending confirmation
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.tooth-chart.index') }}" class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 px-3.5 py-2 rounded-lg text-xs font-medium transition">
            <i class="fas fa-tooth text-primary-700 mr-1.5"></i>Dental Chart
        </a>
        <a href="{{ route('admin.prescriptions.create') }}" class="bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 px-3.5 py-2 rounded-lg text-xs font-medium transition">
            <i class="fas fa-prescription text-primary-700 mr-1.5"></i>Write Rx
        </a>
        <a href="{{ route('admin.appointments.create') }}" class="bg-primary-700 hover:bg-primary-800 text-white px-3.5 py-2 rounded-lg text-xs font-medium transition">
            + Add Serial
        </a>
    </div>
</div>

{{-- Practice Summary Metrics --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
    <a href="{{ route('admin.patients.index') }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Total Patients</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $totalPatients }}</p>
    </a>
    <a href="{{ route('admin.appointments.index') }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Today's Serials</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $todayAppointments }}</p>
    </a>
    <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Pending Requests</p>
        <p class="text-2xl font-bold text-amber-700 mt-1">{{ $pendingAppointments }}</p>
    </a>
    <a href="{{ route('admin.treatments.index') }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Treatments (This Month)</p>
        <p class="text-2xl font-bold text-stone-900 mt-1">{{ $thisMonthTreatments }}</p>
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <p class="text-xs text-stone-500">Monthly Collection</p>
        <p class="text-xl font-bold text-primary-800 mt-1">৳{{ number_format($thisMonthRevenue) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <p class="text-xs text-stone-500">Total Collected</p>
        <p class="text-xl font-bold text-stone-900 mt-1">৳{{ number_format($totalRevenue) }}</p>
    </div>
    <a href="{{ route('admin.invoices.index') }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Due Balance</p>
        <p class="text-xl font-bold text-red-700 mt-1">৳{{ number_format($totalOutstanding) }}</p>
    </a>
    <a href="{{ route('admin.prescriptions.index') }}" class="bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-300 transition">
        <p class="text-xs text-stone-500">Prescriptions Issued</p>
        <p class="text-xl font-bold text-stone-900 mt-1">{{ $totalPrescriptions }}</p>
    </a>
</div>

{{-- Charts --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-stone-900">Monthly Collection (BDT)</h2>
            <span class="text-xs text-stone-500">Last 12 months</span>
        </div>
        <canvas id="revenueChart" height="185"></canvas>
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <h2 class="text-sm font-semibold text-stone-900 mb-4">Appointments by Status</h2>
        <canvas id="statusChart" height="185"></canvas>
    </div>
</div>

{{-- Activity Lists --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-stone-900">Most Common Procedures</h2>
            <a href="{{ route('admin.treatments.index') }}" class="text-primary-700 hover:underline text-xs font-medium">All</a>
        </div>
        @forelse($topServices as $service)
            <div class="flex items-center justify-between py-2.5 text-sm {{ !$loop->last ? 'border-b border-stone-100' : '' }}">
                <span class="text-stone-700 truncate pr-2">{{ $service->treatment_type }}</span>
                <span class="font-semibold text-stone-900">{{ $service->count }}</span>
            </div>
        @empty
            <p class="text-stone-400 text-sm py-6 text-center">No treatments recorded yet.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-stone-900">Recent Treatments</h2>
            <a href="{{ route('admin.treatments.index') }}" class="text-primary-700 hover:underline text-xs font-medium">View all</a>
        </div>
        @forelse($recentTreatments as $treatment)
            <div class="py-2.5 {{ !$loop->last ? 'border-b border-stone-100' : '' }}">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium text-stone-900">{{ $treatment->patient->name ?? 'N/A' }}</span>
                    <span class="font-semibold text-stone-800">৳{{ number_format($treatment->cost) }}</span>
                </div>
                <p class="text-xs text-stone-500 mt-0.5">{{ $treatment->treatment_type }} · {{ $treatment->treatment_date->format('d M') }}</p>
            </div>
        @empty
            <p class="text-stone-400 text-sm py-6 text-center">No treatments yet.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-stone-900">Recent Appointments</h2>
            <a href="{{ route('admin.appointments.index') }}" class="text-primary-700 hover:underline text-xs font-medium">View all</a>
        </div>
        @forelse($recentAppointments->take(6) as $appointment)
            <a href="{{ route('admin.appointments.show', $appointment) }}" class="block py-2.5 hover:bg-stone-50 -mx-2 px-2 rounded-lg transition {{ !$loop->last ? 'border-b border-stone-100' : '' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-stone-900">{{ $appointment->patient_name }}</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-medium {{ $appointment->status_badge }}">{{ ucfirst($appointment->status) }}</span>
                </div>
                <p class="text-xs text-stone-500 mt-0.5">{{ $appointment->preferred_date->format('d M Y') }} · {{ $appointment->preferred_time }}</p>
            </a>
        @empty
            <p class="text-stone-400 text-sm py-6 text-center">No appointments yet.</p>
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
                label: 'Collection (৳)',
                data: revenueData.map(d => d.revenue),
                backgroundColor: '#296963',
                hoverBackgroundColor: '#1f534e',
                borderRadius: 4,
                maxBarThickness: 32,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ৳' + Number(ctx.raw).toLocaleString() } }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f5f5f4' }, ticks: { callback: v => '৳' + v.toLocaleString(), font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { maxRotation: 45, font: { size: 11 } } }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: [statusData.pending, statusData.confirmed, statusData.completed, statusData.cancelled],
                backgroundColor: ['#d97706', '#2563eb', '#296963', '#dc2626'],
                borderWidth: 2,
                borderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14, font: { size: 11 } } } },
            cutout: '62%',
        }
    });
</script>
@endpush
