<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\ToothRecordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminToothChartController extends Controller
{
    public function __construct(
        private ToothRecordService $toothRecordService,
    ) {}

    public function index(Request $request)
    {
        $patients = Patient::orderBy('name')->get();
        $selectedPatientId = $request->input('patient_id');
        $teeth = $selectedPatientId ? $this->toothRecordService->getPatientTeeth($selectedPatientId) : collect();

        return view('admin.tooth-chart.index', compact('patients', 'selectedPatientId', 'teeth'));
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tooth_number' => 'required|string|max:10',
            'condition' => 'nullable|string|max:255',
            'treatment' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $record = $this->toothRecordService->updateToothRecord(
            $validated['patient_id'],
            $validated['tooth_number'],
            array_filter([
                'condition' => $validated['condition'] ?? null,
                'treatment' => $validated['treatment'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ])
        );

        return response()->json(['success' => true, 'record' => $record]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tooth_number' => 'required|string|max:10',
        ]);

        $this->toothRecordService->deleteToothRecord($validated['patient_id'], $validated['tooth_number']);

        return response()->json(['success' => true]);
    }
}
