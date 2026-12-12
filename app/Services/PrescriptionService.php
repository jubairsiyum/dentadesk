<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PrescriptionService
{
    public function getAllPrescriptions(?string $search = null, ?int $patientId = null): LengthAwarePaginator
    {
        $query = Prescription::with(['patient', 'doctor', 'appointment', 'items']);

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('diagnosis', 'like', "%{$search}%")
                    ->orWhere('tooth_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('patient_id', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        return $query->latest('prescription_date')->latest('id')->paginate(15)->withQueryString();
    }

    public function getPrescriptionById(int $id): Prescription
    {
        return Prescription::with(['patient.prescriptions.items', 'patient.treatments.doctor', 'doctor', 'appointment', 'items'])->findOrFail($id);
    }

    public function createPrescription(array $data): Prescription
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        if (!empty($data['follow_up_date']) && empty($data['follow_up_status'])) {
            $data['follow_up_status'] = 'pending';
        }

        // If appointment_id is not explicitly selected, try linking to today's/latest active appointment for this patient
        if (empty($data['appointment_id']) && !empty($data['patient_id'])) {
            $latestAppointment = Appointment::where('patient_id', $data['patient_id'])
                ->orderByDesc('preferred_date')
                ->first();
            if ($latestAppointment) {
                $data['appointment_id'] = $latestAppointment->id;
            }
        }

        $prescription = Prescription::create($data);

        foreach ($items as $item) {
            $prescription->items()->create($item);
        }

        $this->syncFollowUpToAppointment($prescription);

        return $prescription->load('items');
    }

    public function updatePrescription(Prescription $prescription, array $data): Prescription
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        if (!empty($data['follow_up_date']) && ($prescription->follow_up_status === 'none' || empty($prescription->follow_up_status))) {
            $data['follow_up_status'] = 'pending';
        } elseif (empty($data['follow_up_date'])) {
            $data['follow_up_status'] = 'none';
        }

        $prescription->update($data);

        $prescription->items()->delete();
        foreach ($items as $item) {
            $prescription->items()->create($item);
        }

        $prescription = $prescription->fresh()->load('items');
        $this->syncFollowUpToAppointment($prescription);

        return $prescription;
    }

    protected function syncFollowUpToAppointment(Prescription $prescription): void
    {
        if (!$prescription->appointment_id) {
            return;
        }

        $appointment = Appointment::find($prescription->appointment_id);
        if (!$appointment) {
            return;
        }

        $update = [
            'status' => $appointment->status === 'cancelled' ? 'cancelled' : 'completed',
        ];

        if ($prescription->tooth_number && empty($appointment->tooth_number)) {
            $update['tooth_number'] = $prescription->tooth_number;
        }

        if ($prescription->diagnosis && empty($appointment->dental_problem)) {
            $update['dental_problem'] = $prescription->diagnosis;
        }

        if ($prescription->follow_up_date) {
            $update['next_follow_up_date'] = $prescription->follow_up_date->format('Y-m-d');
            $update['follow_up_notes'] = $prescription->follow_up_notes;
            if (in_array($appointment->follow_up_status, ['none', null, ''], true)) {
                $update['follow_up_status'] = 'pending';
            }
        }

        $appointment->update($update);
    }

    public function deletePrescription(Prescription $prescription): bool
    {
        return $prescription->delete();
    }

    public function getTotalCount(): int
    {
        return Prescription::count();
    }

    public function getThisMonthCount(): int
    {
        return Prescription::whereMonth('prescription_date', now()->month)
            ->whereYear('prescription_date', now()->year)
            ->count();
    }
}
