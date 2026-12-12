<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAppointmentRequest;
use App\Http\Requests\Admin\UpdateAppointmentRequest;
use App\Http\Requests\Admin\UpdateAppointmentStatusRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Service;
use App\Services\AppointmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    public function __construct(
        private AppointmentService $appointmentService,
    ) {}

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $date = $request->input('date');
        $doctorId = $request->input('doctor_id') ? (int) $request->input('doctor_id') : null;

        $appointments = $this->appointmentService->getAllAppointments($search, $status, $date, $doctorId);
        $doctors = Doctor::orderBy('name')->get();

        return view('admin.appointments.index', compact('appointments', 'search', 'status', 'date', 'doctorId', 'doctors'));
    }

    public function dailyRegister(Request $request)
    {
        $date = $request->input('date', today()->toDateString());
        $doctorId = $request->input('doctor_id') ? (int) $request->input('doctor_id') : null;
        $status = $request->input('status');

        $registerEntries = $this->appointmentService->getDailyRegister($date, $doctorId, $status);
        $doctors = Doctor::orderBy('name')->get();

        return view('admin.appointments.daily-register', compact('registerEntries', 'date', 'doctorId', 'status', 'doctors'));
    }

    public function followUps(Request $request)
    {
        $filter = $request->input('filter', 'actionable');
        $doctorId = $request->input('doctor_id') ? (int) $request->input('doctor_id') : null;
        $search = $request->input('search');

        $followUps = $this->appointmentService->getFollowUpReminders($filter, $doctorId, $search);
        $stats = $this->appointmentService->getFollowUpStats();
        $doctors = Doctor::orderBy('name')->get();

        return view('admin.appointments.follow-ups', compact('followUps', 'stats', 'filter', 'doctorId', 'search', 'doctors'));
    }

    public function create(Request $request)
    {
        $doctors = Doctor::all();
        $services = Service::all();
        $patients = Patient::withCount(['prescriptions', 'treatments', 'appointments'])->orderBy('name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('admin.appointments.create', compact('doctors', 'services', 'patients', 'selectedPatientId'));
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $patientId = $data['patient_id'] ?? null;
        $createNewPatient = $data['create_new_patient'] ?? false;

        if ($createNewPatient || !$patientId) {
            $existingPatient = !empty($data['phone'])
                ? Patient::where('phone', $data['phone'])->first()
                : null;

            if ($existingPatient && !$createNewPatient) {
                $data['patient_id'] = $existingPatient->id;
            } else {
                $patientData = [
                    'name' => $data['patient_name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'address' => $data['address'] ?? null,
                ];

                $patient = Patient::create($patientData);
                $data['patient_id'] = $patient->id;
            }
        } else {
            $data['patient_id'] = $patientId;
        }

        unset($data['create_new_patient']);

        $appointment = $this->appointmentService->createAppointment($data);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment registered successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load([
            'doctor',
            'patient.prescriptions.items',
            'patient.prescriptions.doctor',
            'patient.treatments.doctor',
            'patient.toothRecords',
            'treatments.doctor',
            'prescriptions.items',
            'prescriptions.doctor',
            'invoices',
        ]);

        // Load previous prescriptions & treatments for this patient (including from earlier visits)
        $previousPrescriptions = $appointment->patient
            ? $appointment->patient->prescriptions()->with(['items', 'doctor', 'appointment'])->latest('prescription_date')->latest('id')->get()
            : collect();

        $previousTreatments = $appointment->patient
            ? $appointment->patient->treatments()->with(['doctor', 'appointment'])->latest('treatment_date')->latest('id')->get()
            : collect();

        return view('admin.appointments.show', compact('appointment', 'previousPrescriptions', 'previousTreatments'));
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load(['doctor', 'patient']);
        $doctors = Doctor::all();
        $services = Service::all();
        $patients = Patient::orderBy('name')->get();

        return view('admin.appointments.edit', compact('appointment', 'doctors', 'services', 'patients'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validated();

        $patientId = $data['patient_id'] ?? null;
        $createNewPatient = $data['create_new_patient'] ?? false;

        if ($createNewPatient || !$patientId) {
            $existingPatient = !empty($data['phone'])
                ? Patient::where('phone', $data['phone'])->first()
                : null;

            if ($existingPatient && !$createNewPatient) {
                $data['patient_id'] = $existingPatient->id;
            } else {
                $patientData = [
                    'name' => $data['patient_name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'address' => $data['address'] ?? null,
                ];

                $patient = Patient::create($patientData);
                $data['patient_id'] = $patient->id;
            }
        } else {
            $data['patient_id'] = $patientId;
        }

        unset($data['create_new_patient']);

        $this->appointmentService->updateAppointment($appointment, $data);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, Appointment $appointment): RedirectResponse
    {
        $this->appointmentService->updateStatus($appointment, $request->validated()['status']);

        return back()->with('success', 'Appointment status updated successfully.');
    }

    public function updateConsultation(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'tooth_number' => ['nullable', 'string', 'max:100'],
            'dental_problem' => ['nullable', 'string', 'max:255'],
            'clinical_notes' => ['nullable', 'string', 'max:2000'],
            'next_follow_up_date' => ['nullable', 'date'],
            'follow_up_notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:pending,confirmed,completed,cancelled'],
        ]);

        if (!empty($validated['next_follow_up_date']) && in_array($appointment->follow_up_status, ['none', null, ''], true)) {
            $validated['follow_up_status'] = 'pending';
        } elseif (empty($validated['next_follow_up_date'])) {
            $validated['follow_up_status'] = 'none';
        }

        if (empty($validated['status'])) {
            unset($validated['status']);
        }

        $this->appointmentService->updateAppointment($appointment, $validated);

        return redirect()->route('admin.appointments.show', $appointment)
            ->with('success', 'Doctor consultation notes and next follow-up schedule saved.');
    }

    public function markFollowUpCalled(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'follow_up_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->appointmentService->markFollowUpCalled($appointment, $validated['follow_up_notes'] ?? null);

        return back()->with('success', "Marked {$appointment->patient_name} as called & informed for follow-up.");
    }

    public function rescheduleFollowUp(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'next_follow_up_date' => ['required', 'date'],
            'follow_up_notes' => ['nullable', 'string', 'max:1000'],
            'book_appointment' => ['nullable', 'boolean'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
        ]);

        $bookNow = (bool) ($validated['book_appointment'] ?? false);
        $preferredTime = $validated['preferred_time'] ?? '10:30';

        $this->appointmentService->rescheduleFollowUp(
            $appointment,
            $validated['next_follow_up_date'],
            $validated['follow_up_notes'] ?? null,
            $bookNow,
            $preferredTime
        );

        $msg = $bookNow
            ? "Follow-up rescheduled to {$validated['next_follow_up_date']} and a new confirmed appointment has been added to the register."
            : "Follow-up date for {$appointment->patient_name} rescheduled to {$validated['next_follow_up_date']}.";

        return back()->with('success', $msg);
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->appointmentService->deleteAppointment($appointment);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }
}
