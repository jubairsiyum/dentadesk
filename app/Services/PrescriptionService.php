<?php

namespace App\Services;

use App\Models\Prescription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PrescriptionService
{
    public function getAllPrescriptions(?string $search = null, ?int $patientId = null): LengthAwarePaginator
    {
        $query = Prescription::with(['patient', 'doctor']);

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->whereHas('patient', function (Builder $pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%")
                        ->orWhere('patient_id', 'like', "%{$search}%");
                });
            });
        }

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        return $query->latest('prescription_date')->paginate(15);
    }

    public function getPrescriptionById(int $id): Prescription
    {
        return Prescription::with(['patient', 'doctor', 'appointment', 'items'])->findOrFail($id);
    }

    public function createPrescription(array $data): Prescription
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $prescription = Prescription::create($data);

        foreach ($items as $item) {
            $prescription->items()->create($item);
        }

        return $prescription->load('items');
    }

    public function updatePrescription(Prescription $prescription, array $data): Prescription
    {
        $items = $data['items'] ?? [];
        unset($data['items']);

        $prescription->update($data);

        $prescription->items()->delete();
        foreach ($items as $item) {
            $prescription->items()->create($item);
        }

        return $prescription->fresh()->load('items');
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
