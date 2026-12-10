@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6 md:mb-8">
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 text-sm md:text-base">Welcome back, {{ auth()->user()->name }}!</p>
</div>

{{-- Stats Cards Row 1 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-4 md:mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Total Patients</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalPatients }}</p>
            </div>
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-injured text-blue-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Today's Appointments</p>
                <p class="text-2xl font-bold text-gray-900">{{ $todayAppointments }}</p>
            </div>
            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-day text-yellow-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Pending</p>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingAppointments }}</p>
            </div>
            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Treatments (This Month)</p>
                <p class="text-2xl font-bold text-gray-900">{{ $thisMonthTreatments }}</p>
            </div>
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-procedures text-green-600"></i>
            </div>
        </div>
    </div>
</div>

{{-- Stats Cards Row 2 --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-4 md:mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">This Month Revenue</p>
                <p class="text-xl font-bold text-green-600">৳{{ number_format($thisMonthRevenue) }}</p>
            </div>
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-taka-sign text-green-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Total Revenue</p>
                <p class="text-xl font-bold text-gray-900">৳{{ number_format($totalRevenue) }}</p>
            </div>
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-purple-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Outstanding</p>
                <p class="text-xl font-bold text-red-600">৳{{ number_format($totalOutstanding) }}</p>
            </div>
            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Prescriptions</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalPrescriptions }}</p>
            </div>
            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-prescription text-indigo-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-4 md:mb-6">
    {{-- Revenue Chart --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Revenue (Last 12 Months)</h2>
        <canvas id="revenueChart" height="200"></canvas>
    </div>

    {{-- Appointment Status --}}
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Appointments by Status</h2>
        <canvas id="statusChart" height="200"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    {{-- Top Services --}}
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Top Services</h2>
        @forelse($topServices as $service)
            <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                <span class="text-sm text-gray-700">{{ $service->treatment_type }}</span>
                <span class="text-sm font-semibold text-gray-900">{{ $service->count }}</span>
            </div>
        @empty
            <p class="text-gray-500 text-sm text-center py-4">No data yet.</p>
        @endforelse
    </div>

    {{-- Recent Treatments --}}
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Recent Treatments</h2>
        @forelse($recentTreatments as $treatment)
            <div class="py-2 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">{{ $treatment->patient->name ?? 'N/A' }}</span>
                    <span class="text-xs text-gray-500">{{ $treatment->treatment_date->format('M d') }}</span>
                </div>
                <p class="text-xs text-gray-500">{{ $treatment->treatment_type }} — ৳{{ number_format($treatment->cost) }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-sm text-center py-4">No treatments yet.</p>
        @endforelse
    </div>

    {{-- Recent Appointments --}}
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base md:text-lg font-semibold text-gray-900">Recent Appointments</h2>
            <a href="{{ route('admin.appointments.index') }}" class="text-primary-600 hover:text-primary-700 text-xs font-medium">View All</a>
        </div>
        @forelse($recentAppointments as $appointment)
            <div class="py-2 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-900">{{ $appointment->patient_name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $appointment->status_badge }}">{{ ucfirst($appointment->status) }}</span>
                </div>
                <p class="text-xs text-gray-500">{{ $appointment->preferred_date->format('M d') }} at {{ $appointment->preferred_time }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-sm text-center py-4">No appointments yet.</p>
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
                backgroundColor: 'rgba(37, 99, 235, 0.8)',
                borderColor: 'rgb(37, 99, 235)',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => '৳' + v.toLocaleString() } },
                x: { ticks: { maxRotation: 45 } }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: [statusData.pending, statusData.confirmed, statusData.completed, statusData.cancelled],
                backgroundColor: ['#fbbf24', '#3b82f6', '#22c55e', '#ef4444'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } } },
            cutout: '60%',
        }
    });
</script>
@endpush
