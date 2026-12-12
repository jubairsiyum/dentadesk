<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class AppointmentService
{
    public function getAllAppointments(
        ?string $search = null,
        ?string $status = null,
        ?string $date = null,
        ?int $doctorId = null
    ): LengthAwarePaginator {
        $query = Appointment::with(['doctor', 'patient'])
            ->withCount(['prescriptions', 'treatments']);

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('tooth_number', 'like', "%{$search}%")
                    ->orWhere('dental_problem', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search) {
                        $pq->where('patient_id', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->whereDate('preferred_date', $date);
        }

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        if ($date) {
            return $query->orderBy('preferred_time')->paginate(25)->withQueryString();
        }

        return $query->orderByDesc('preferred_date')->orderBy('preferred_time')->paginate(15)->withQueryString();
    }

    public function getDailyRegister(string $date, ?int $doctorId = null, ?string $status = null): Collection
    {
        $query = Appointment::with([
            'doctor',
            'patient.prescriptions.items',
            'patient.treatments',
            'prescriptions.items',
            'treatments',
        ])->whereDate('preferred_date', $date);

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('preferred_time')->orderBy('id')->get();
    }

    public function getAppointmentById(int $id): Appointment
    {
        return Appointment::with(['doctor', 'patient'])->findOrFail($id);
    }

    public function createAppointment(array $data): Appointment
    {
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }

        // Auto-link or auto-create Patient by phone if patient_id is empty
        if (empty($data['patient_id']) && !empty($data['phone'])) {
            $existingPatient = Patient::where('phone', $data['phone'])->first();
            if ($existingPatient) {
                $data['patient_id'] = $existingPatient->id;
                if (empty($data['visit_type'])) {
                    $data['visit_type'] = 'follow_up';
                }
                if (empty($data['age']) && $existingPatient->age) {
                    $data['age'] = $existingPatient->age;
                }
                if (empty($data['gender']) && $existingPatient->gender) {
                    $data['gender'] = $existingPatient->gender;
                }
                if (empty($data['address']) && $existingPatient->address) {
                    $data['address'] = $existingPatient->address;
                }
            } else {
                $newPatient = Patient::create([
                    'name' => $data['patient_name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'date_of_birth' => $data['date_of_birth'] ?? null,
                    'address' => $data['address'] ?? null,
                ]);
                $data['patient_id'] = $newPatient->id;
                if (empty($data['visit_type'])) {
                    $data['visit_type'] = 'new';
                }
            }
        }

        if (!empty($data['next_follow_up_date']) && (empty($data['follow_up_status']) || $data['follow_up_status'] === 'none')) {
            $data['follow_up_status'] = 'pending';
        }

        unset($data['date_of_birth']);

        return Appointment::create($data);
    }

    public function updateAppointment(Appointment $appointment, array $data): Appointment
    {
        if (!empty($data['next_follow_up_date']) && ($appointment->follow_up_status === 'none' || empty($appointment->follow_up_status)) && empty($data['follow_up_status'])) {
            $data['follow_up_status'] = 'pending';
        }

        unset($data['date_of_birth']);

        $appointment->update($data);

        // Sync follow-up date to linked prescription if present
        if (array_key_exists('next_follow_up_date', $data) && $appointment->prescriptions()->exists()) {
            $latestRx = $appointment->prescriptions()->latest('id')->first();
            if ($latestRx) {
                $latestRx->update([
                    'follow_up_date' => $data['next_follow_up_date'],
                    'follow_up_notes' => $data['follow_up_notes'] ?? $latestRx->follow_up_notes,
                    'follow_up_status' => $appointment->fresh()->follow_up_status,
                ]);
            }
        }

        return $appointment->fresh();
    }

    public function updateStatus(Appointment $appointment, string $status): Appointment
    {
        $appointment->update(['status' => $status]);

        return $appointment->fresh();
    }

    public function deleteAppointment(Appointment $appointment): bool
    {
        return $appointment->delete();
    }

    public function getTotalCount(): int
    {
        return Appointment::count();
    }

    public function getTodayCount(): int
    {
        return Appointment::whereDate('preferred_date', today())->count();
    }

    public function getPendingCount(): int
    {
        return Appointment::where('status', 'pending')->count();
    }

    public function getRecentAppointments(int $limit = 5)
    {
        return Appointment::with(['doctor', 'patient'])
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getFollowUpStats(): array
    {
        $today = today()->toDateString();
        $next7Days = today()->addDays(7)->toDateString();

        $baseQuery = Appointment::whereNotNull('next_follow_up_date')
            ->where('follow_up_status', '!=', 'completed');

        $overdue = (clone $baseQuery)->whereDate('next_follow_up_date', '<', $today)->count();
        $dueToday = (clone $baseQuery)->whereDate('next_follow_up_date', $today)->count();
        $upcoming7Days = (clone $baseQuery)
            ->whereDate('next_follow_up_date', '>', $today)
            ->whereDate('next_follow_up_date', '<=', $next7Days)
            ->count();
        $needsCallCount = (clone $baseQuery)
            ->whereIn('follow_up_status', ['pending', 'rescheduled'])
            ->whereDate('next_follow_up_date', '<=', $next7Days)
            ->count();
        $calledCount = Appointment::whereNotNull('next_follow_up_date')
            ->where('follow_up_status', 'called')
            ->count();

        return [
            'overdue' => $overdue,
            'today' => $dueToday,
            'upcoming_7_days' => $upcoming7Days,
            'needs_call' => $needsCallCount,
            'called' => $calledCount,
            'urgent_total' => $overdue + $dueToday,
            'actionable_total' => $overdue + $dueToday + $upcoming7Days,
        ];
    }

    public function getFollowUpReminders(
        string $filter = 'actionable',
        ?int $doctorId = null,
        ?string $search = null
    ): LengthAwarePaginator {
        $today = today()->toDateString();
        $next7Days = today()->addDays(7)->toDateString();

        $query = Appointment::with(['doctor', 'patient', 'prescriptions.items', 'treatments'])
            ->whereNotNull('next_follow_up_date');

        match ($filter) {
            'overdue' => $query->whereDate('next_follow_up_date', '<', $today)
                ->where('follow_up_status', '!=', 'completed'),
            'today' => $query->whereDate('next_follow_up_date', $today)
                ->where('follow_up_status', '!=', 'completed'),
            'upcoming' => $query->whereDate('next_follow_up_date', '>', $today)
                ->where('follow_up_status', '!=', 'completed'),
            'called' => $query->where('follow_up_status', 'called'),
            'completed' => $query->where('follow_up_status', 'completed'),
            'all' => null,
            default => $query->whereDate('next_follow_up_date', '<=', $next7Days)
                ->where('follow_up_status', '!=', 'completed'),
        };

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tooth_number', 'like', "%{$search}%")
                    ->orWhere('follow_up_notes', 'like', "%{$search}%")
                    ->orWhereHas('patient', function (Builder $pq) use ($search) {
                        $pq->where('patient_id', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        return $query->orderBy('next_follow_up_date')->orderBy('preferred_time')->paginate(15)->withQueryString();
    }

    public function getDashboardFollowUps(int $limit = 6): Collection
    {
        return Appointment::with(['doctor', 'patient', 'prescriptions.items', 'treatments'])
            ->whereNotNull('next_follow_up_date')
            ->where('follow_up_status', '!=', 'completed')
            ->whereDate('next_follow_up_date', '<=', today()->addDays(7)->toDateString())
            ->orderBy('next_follow_up_date')
            ->take($limit)
            ->get();
    }

    public function markFollowUpCalled(Appointment $appointment, ?string $notes = null): Appointment
    {
        $updateData = [
            'follow_up_status' => 'called',
            'follow_up_called_at' => now(),
        ];
        if ($notes !== null && trim($notes) !== '') {
            $updateData['follow_up_notes'] = $notes;
        }

        $appointment->update($updateData);

        if ($appointment->prescriptions()->exists()) {
            $appointment->prescriptions()->latest('id')->first()?->update([
                'follow_up_status' => 'called',
                'follow_up_called_at' => now(),
                'follow_up_notes' => $updateData['follow_up_notes'] ?? $appointment->follow_up_notes,
            ]);
        }

        return $appointment->fresh();
    }

    public function rescheduleFollowUp(
        Appointment $appointment,
        string $newDate,
        ?string $notes = null,
        bool $createNewAppointment = false,
        string $preferredTime = '10:30'
    ): Appointment {
        $updatedNotes = $notes !== null && trim($notes) !== '' ? $notes : $appointment->follow_up_notes;

        $appointment->update([
            'next_follow_up_date' => $newDate,
            'follow_up_notes' => $updatedNotes,
            'follow_up_status' => $createNewAppointment ? 'completed' : 'rescheduled',
            'follow_up_called_at' => now(),
        ]);

        if ($appointment->prescriptions()->exists()) {
            $appointment->prescriptions()->latest('id')->first()?->update([
                'follow_up_date' => $newDate,
                'follow_up_notes' => $updatedNotes,
                'follow_up_status' => $createNewAppointment ? 'completed' : 'rescheduled',
                'follow_up_called_at' => now(),
            ]);
        }

        if ($createNewAppointment) {
            $this->createAppointment([
                'patient_id' => $appointment->patient_id,
                'patient_name' => $appointment->patient_name,
                'phone' => $appointment->phone,
                'email' => $appointment->email,
                'age' => $appointment->age,
                'gender' => $appointment->gender,
                'address' => $appointment->address,
                'doctor_id' => $appointment->doctor_id,
                'department' => $appointment->department,
                'tooth_number' => $appointment->tooth_number,
                'dental_problem' => $updatedNotes ? "Follow-up: {$updatedNotes}" : ($appointment->dental_problem ?: 'Scheduled Follow-up Visit'),
                'visit_type' => 'follow_up',
                'preferred_date' => $newDate,
                'preferred_time' => $preferredTime,
                'message' => "Follow-up from visit on {$appointment->preferred_date->format('d M Y')}. " . ($updatedNotes ?? ''),
                'status' => 'confirmed',
            ]);
        }

        return $appointment->fresh();
    }
}
