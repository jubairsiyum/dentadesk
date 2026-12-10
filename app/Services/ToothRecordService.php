<?php

namespace App\Services;

use App\Models\ToothRecord;
use Illuminate\Support\Collection;

class ToothRecordService
{
    public function getPatientTeeth(int $patientId): Collection
    {
        return ToothRecord::where('patient_id', $patientId)->get();
    }

    public function updateToothRecord(int $patientId, string $toothNumber, array $data): ToothRecord
    {
        return ToothRecord::updateOrCreate(
            ['patient_id' => $patientId, 'tooth_number' => $toothNumber],
            $data
        );
    }

    public function deleteToothRecord(int $patientId, string $toothNumber): bool
    {
        return ToothRecord::where('patient_id', $patientId)
            ->where('tooth_number', $toothNumber)
            ->delete() > 0;
    }

    public function clearPatientTeeth(int $patientId): bool
    {
        return ToothRecord::where('patient_id', $patientId)->delete() > 0;
    }
}
