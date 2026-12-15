<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePrescriptionRequest;
use App\Http\Requests\Admin\UpdatePrescriptionRequest;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Services\PrescriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminPrescriptionController extends Controller
{
    public function __construct(
        private PrescriptionService $prescriptionService,
    ) {}

    public function index(Request $request)
    {
        $search = $request->input('search');
        $patientId = $request->input('patient_id');
        $prescriptions = $this->prescriptionService->getAllPrescriptions($search, $patientId);

        return view('admin.prescriptions.index', compact('prescriptions', 'search', 'patientId'));
    }

    public function create(Request $request)
    {
        $patients = Patient::with(['prescriptions.items', 'prescriptions.doctor', 'treatments.doctor'])
            ->orderBy('name')
            ->get();
        $doctors = Doctor::all();
        $appointments = Appointment::with(['patient', 'doctor'])->orderBy('preferred_date', 'desc')->get();
        $selectedPatientId = $request->input('patient_id');
        $selectedAppointmentId = $request->input('appointment_id');

        $selectedAppointment = $selectedAppointmentId
            ? Appointment::with(['patient', 'doctor'])->find($selectedAppointmentId)
            : null;

        if ($selectedAppointment && !$selectedPatientId) {
            $selectedPatientId = $selectedAppointment->patient_id;
        }

        $selectedPatient = $selectedPatientId
            ? Patient::with(['prescriptions.items', 'prescriptions.doctor', 'treatments.doctor', 'toothRecords'])->find($selectedPatientId)
            : null;

        // Arriving from the Dental Chart with a tooth clicked: pre-select it on the form.
        $selectedTooth = preg_match('/^(?:[1-9]|[12][0-9]|3[0-2])$/', (string) $request->input('tooth', ''))
            ? (string) $request->input('tooth')
            : '';

        return view('admin.prescriptions.create', compact(
            'patients',
            'doctors',
            'appointments',
            'selectedPatientId',
            'selectedAppointmentId',
            'selectedAppointment',
            'selectedPatient',
            'selectedTooth'
        ));
    }

    public function store(StorePrescriptionRequest $request): RedirectResponse
    {
        $prescription = $this->prescriptionService->createPrescription($request->validated());

        return redirect()->route('admin.prescriptions.show', $prescription->id)
            ->with('success', 'Prescription saved and next follow-up reminder updated.');
    }

    public function show(int $id)
    {
        $prescription = $this->prescriptionService->getPrescriptionById($id);

        return view('admin.prescriptions.show', compact('prescription'));
    }

    public function print(int $id)
    {
        $prescription = $this->prescriptionService->getPrescriptionById($id);

        return view('admin.prescriptions.print', compact('prescription'));
    }

    public function edit(int $id)
    {
        $prescription = $this->prescriptionService->getPrescriptionById($id);
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::all();
        $appointments = Appointment::orderBy('preferred_date', 'desc')->get();

        return view('admin.prescriptions.edit', compact('prescription', 'patients', 'doctors', 'appointments'));
    }

    public function update(UpdatePrescriptionRequest $request, int $id): RedirectResponse
    {
        $prescription = $this->prescriptionService->getPrescriptionById($id);
        $this->prescriptionService->updatePrescription($prescription, $request->validated());

        return redirect()->route('admin.prescriptions.show', $id)
            ->with('success', 'Prescription and follow-up details updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $prescription = $this->prescriptionService->getPrescriptionById($id);
        $this->prescriptionService->deletePrescription($prescription);

        return redirect()->route('admin.prescriptions.index')
            ->with('success', 'Prescription deleted successfully.');
    }
}
