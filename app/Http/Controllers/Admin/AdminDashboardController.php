<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\Invoice;
use App\Models\Appointment;
use App\Services\AppointmentService;
use App\Services\DoctorService;
use App\Services\ServiceService;
use App\Services\InvoiceService;
use App\Services\TreatmentService;
use App\Services\PrescriptionService;

class AdminDashboardController extends Controller
{
    public function __construct(
        private DoctorService $doctorService,
        private ServiceService $serviceService,
        private AppointmentService $appointmentService,
        private InvoiceService $invoiceService,
        private TreatmentService $treatmentService,
        private PrescriptionService $prescriptionService,
    ) {}

    public function index()
    {
        $totalDoctors = $this->doctorService->getDoctorCount();
        $totalServices = $this->serviceService->getServiceCount();
        $totalAppointments = $this->appointmentService->getTotalCount();
        $todayAppointments = $this->appointmentService->getTodayCount();
        $pendingAppointments = $this->appointmentService->getPendingCount();
        $recentAppointments = $this->appointmentService->getRecentAppointments(10);

        $todayRegister = $this->appointmentService->getDailyRegister(today()->toDateString());
        $followUpStats = $this->appointmentService->getFollowUpStats();
        $dashboardFollowUps = $this->appointmentService->getDashboardFollowUps(6);

        $totalPatients = Patient::count();
        $totalTreatments = $this->treatmentService->getTotalCount();
        $thisMonthTreatments = $this->treatmentService->getThisMonthCount();
        $totalPrescriptions = $this->prescriptionService->getTotalCount();
        $thisMonthPrescriptions = $this->prescriptionService->getThisMonthCount();

        $totalRevenue = $this->invoiceService->getTotalRevenue();
        $totalOutstanding = $this->invoiceService->getTotalOutstanding();
        $thisMonthRevenue = $this->invoiceService->getThisMonthRevenue();
        $monthlyRevenue = $this->invoiceService->getMonthlyRevenue(12);

        $appointmentsByStatus = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        $recentTreatments = $this->treatmentService->getRecentTreatments(5);

        $topServices = Treatment::select('treatment_type', \DB::raw('count(*) as count'))
            ->groupBy('treatment_type')
            ->orderByDesc('count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'totalServices',
            'totalAppointments',
            'todayAppointments',
            'pendingAppointments',
            'recentAppointments',
            'todayRegister',
            'followUpStats',
            'dashboardFollowUps',
            'totalPatients',
            'totalTreatments',
            'thisMonthTreatments',
            'totalPrescriptions',
            'thisMonthPrescriptions',
            'totalRevenue',
            'totalOutstanding',
            'thisMonthRevenue',
            'monthlyRevenue',
            'appointmentsByStatus',
            'recentTreatments',
            'topServices',
        ));
    }
}
