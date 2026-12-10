<?php

namespace App\Services;

use App\Models\Treatment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TreatmentService
{
    public function getAllTreatments(?string $search = null, ?int $patientId = null): LengthAwarePaginator
    {
        $query = Treatment::with(['patient', 'doctor']);

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('treatment_type', 'like', "%{$search}%")
                    ->orWhere('tooth_number', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('patient_id', 'like', "%{$search}%");
                    });
            });
        }

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        return $query->latest('treatment_date')->paginate(15);
    }

    public function getTreatmentById(int $id): Treatment
    {
        return Treatment::with(['patient', 'doctor', 'appointment'])->findOrFail($id);
    }

    public function createTreatment(array $data): Treatment
    {
        return Treatment::create($data);
    }

    public function updateTreatment(Treatment $treatment, array $data): Treatment
    {
        $treatment->update($data);
        return $treatment->fresh();
    }

    public function deleteTreatment(Treatment $treatment): bool
    {
        return $treatment->delete();
    }

    public function getTotalCount(): int
    {
        return Treatment::count();
    }

    public function getTotalRevenue(): float
    {
        return (float) Treatment::sum('cost');
    }

    public function getThisMonthCount(): int
    {
        return Treatment::whereMonth('treatment_date', now()->month)
            ->whereYear('treatment_date', now()->year)
            ->count();
    }

    public function getRecentTreatments(int $limit = 5)
    {
        return Treatment::with(['patient', 'doctor'])
            ->latest('treatment_date')
            ->take($limit)
            ->get();
    }
}
