<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTreatmentRequest;
use App\Http\Requests\Admin\UpdateTreatmentRequest;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Services\TreatmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminTreatmentController extends Controller
{
    public function __construct(
        private TreatmentService $treatmentService,
    ) {}

    public function index(Request $request)
    {
        $search = $request->input('search');
        $patientId = $request->input('patient_id');
        $treatments = $this->treatmentService->getAllTreatments($search, $patientId);

        return view('admin.treatments.index', compact('treatments', 'search', 'patientId'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::all();
        $appointments = Appointment::orderBy('preferred_date', 'desc')->get();
        $selectedPatientId = $request->input('patient_id');
        $selectedAppointmentId = $request->input('appointment_id');

        return view('admin.treatments.create', compact('patients', 'doctors', 'appointments', 'selectedPatientId', 'selectedAppointmentId'));
    }

    public function store(StoreTreatmentRequest $request): RedirectResponse
    {
        $this->treatmentService->createTreatment($request->validated());

        return redirect()->route('admin.treatments.index')
            ->with('success', 'Treatment record created successfully.');
    }

    public function show(int $id)
    {
        $treatment = $this->treatmentService->getTreatmentById($id);

        return view('admin.treatments.show', compact('treatment'));
    }

    public function edit(int $id)
    {
        $treatment = $this->treatmentService->getTreatmentById($id);
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::all();
        $appointments = Appointment::orderBy('preferred_date', 'desc')->get();

        return view('admin.treatments.edit', compact('treatment', 'patients', 'doctors', 'appointments'));
    }

    public function update(UpdateTreatmentRequest $request, int $id): RedirectResponse
    {
        $treatment = $this->treatmentService->getTreatmentById($id);
        $this->treatmentService->updateTreatment($treatment, $request->validated());

        return redirect()->route('admin.treatments.show', $id)
            ->with('success', 'Treatment record updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $treatment = $this->treatmentService->getTreatmentById($id);
        $this->treatmentService->deleteTreatment($treatment);

        return redirect()->route('admin.treatments.index')
            ->with('success', 'Treatment record deleted successfully.');
    }
}
