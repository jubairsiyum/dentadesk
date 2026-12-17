<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DentalClinicWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function administratorRoleId(): int
    {
        return Role::firstOrCreate(
            ['slug' => 'administrator'],
            ['name' => 'Administrator']
        )->id;
    }

    public function test_online_booking_records_doctor_teeth_problem_and_links_existing_patient(): void
    {
        $doctor = Doctor::create([
            'name' => 'Dr. Sher Shah',
            'qualification' => 'BDS',
            'specialization' => 'Dental Surgeon',
            'registration_number' => 'D-10448',
            'visiting_hours' => 'Sat–Thu: 10:00 AM – 8:30 PM',
        ]);

        $patient = Patient::create([
            'name' => 'Md. Rafiqul Islam',
            'phone' => '01711-452890',
            'gender' => 'male',
        ]);

        $response = $this->post(route('appointment.store'), [
            'patient_name' => 'Md. Rafiqul Islam',
            'phone' => '01711-452890',
            'doctor_id' => $doctor->id,
            'department' => 'Painless Root Canal Treatment (RCT)',
            'tooth_number' => 'Lower Right Molar (#46-#48)',
            'dental_problem' => 'Severe Toothache / Pain',
            'visit_type' => 'follow_up',
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '10:30',
            'message' => 'Severe pain at night',
        ]);

        $response->assertRedirect(route('appointment.create'));

        $appointment = Appointment::first();
        $this->assertNotNull($appointment);
        $this->assertEquals($patient->id, $appointment->patient_id);
        $this->assertEquals($doctor->id, $appointment->doctor_id);
        $this->assertEquals('Severe Toothache / Pain', $appointment->dental_problem);
        $this->assertEquals('Lower Right Molar (#46-#48)', $appointment->tooth_number);

        $this->get(route('login'))->assertOk();
    }

    public function test_doctor_records_multiple_affected_teeth_during_consultation(): void
    {
        $admin = User::factory()->create(['role_id' => $this->administratorRoleId()]);

        $doctor = Doctor::create([
            'name' => 'Dr. Sher Shah',
            'qualification' => 'BDS',
            'specialization' => 'Dental Surgeon',
            'registration_number' => 'D-10448',
            'visiting_hours' => 'Sat–Thu: 10:00 AM – 8:30 PM',
        ]);

        // Public booking stays simple: no tooth chart on the frontend form.
        $response = $this->post(route('appointment.store'), [
            'patient_name' => 'Hasan Mahmud',
            'phone' => '01612-990877',
            'doctor_id' => $doctor->id,
            'dental_problem' => 'Cavity / Tooth Decay',
            'visit_type' => 'new',
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '17:30',
        ]);

        $response->assertRedirect(route('appointment.create'));

        $appointment = Appointment::where('phone', '01612-990877')->firstOrFail();
        $this->assertNull($appointment->tooth_number);

        // Doctor examines the patient and records multiple affected teeth.
        $this->actingAs($admin)
            ->patch(route('admin.appointments.update-consultation', $appointment), [
                'tooth_number' => '#3, #14, #19',
                'dental_problem' => 'Multiple caries: #3, #14, #19',
                'clinical_notes' => 'Composite filling planned for all three teeth.',
                'status' => 'completed',
            ])
            ->assertRedirect();

        $appointment->refresh();
        $this->assertEquals('#3, #14, #19', $appointment->tooth_number);

        // Consultation view highlights every affected tooth on the chart.
        $this->actingAs($admin)
            ->get(route('admin.appointments.show', $appointment))
            ->assertOk()
            ->assertSee('Teeth #3, #14, #19', false);

        // Doctor can start a prescription straight from the dental chart with the tooth pre-selected.
        $this->actingAs($admin)
            ->get(route('admin.prescriptions.create', ['patient_id' => $appointment->patient_id, 'tooth' => '19']))
            ->assertOk();

        // Prescriptions can carry multiple affected teeth as well.
        $this->actingAs($admin)
            ->post(route('admin.prescriptions.store'), [
                'patient_id' => $appointment->patient_id,
                'appointment_id' => $appointment->id,
                'doctor_id' => $doctor->id,
                'prescription_date' => today()->toDateString(),
                'tooth_number' => '3, 14, 19',
                'diagnosis' => 'Multiple caries restored on #3, #14, #19',
                'items' => [
                    [
                        'medicine_name' => 'Tab. Napa Extend',
                        'dosage' => '665mg',
                        'frequency' => '1+0+1',
                        'duration' => '3 Days',
                        'instructions' => 'After meal',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('prescriptions', ['tooth_number' => '3, 14, 19']);
    }

    public function test_doctor_prescription_updates_follow_up_and_admin_can_call_and_reschedule(): void
    {
        $admin = User::factory()->create(['role_id' => $this->administratorRoleId()]);

        $doctor = Doctor::create([
            'name' => 'Dr. Sher Shah',
            'qualification' => 'BDS',
            'specialization' => 'Dental Surgeon',
            'registration_number' => 'D-10448',
            'visiting_hours' => 'Sat–Thu: 10:00 AM – 8:30 PM',
        ]);

        $patient = Patient::create([
            'name' => 'Tasnim Akter',
            'phone' => '01819-334721',
            'gender' => 'female',
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'patient_name' => $patient->name,
            'phone' => $patient->phone,
            'doctor_id' => $doctor->id,
            'tooth_number' => '46',
            'dental_problem' => 'Acute Pulpitis',
            'preferred_date' => today()->toDateString(),
            'preferred_time' => '11:00',
            'status' => 'confirmed',
        ]);

        // 1. Admin views Daily Register & Appointment Consultation Screen
        $this->actingAs($admin)
            ->get(route('admin.appointments.daily-register'))
            ->assertOk()
            ->assertSee('Tasnim Akter')
            ->assertSee('Acute Pulpitis');

        $this->actingAs($admin)
            ->get(route('admin.appointments.show', $appointment))
            ->assertOk()
            ->assertSee('Tasnim Akter');

        // 2. Doctor issues Prescription with Next Follow-Up Date
        $followUpDate = today()->addDays(5)->toDateString();

        $this->actingAs($admin)
            ->post(route('admin.prescriptions.store'), [
                'patient_id' => $patient->id,
                'appointment_id' => $appointment->id,
                'doctor_id' => $doctor->id,
                'prescription_date' => today()->toDateString(),
                'tooth_number' => '46',
                'diagnosis' => 'Acute Pulpitis on #46 — 1st Sitting RCT',
                'notes' => 'Avoid hard food on right side',
                'follow_up_date' => $followUpDate,
                'follow_up_notes' => '2nd Sitting RCT Obturation',
                'items' => [
                    [
                        'medicine_name' => 'Tab. Moxacil 500mg',
                        'dosage' => '500mg',
                        'frequency' => '1+1+1',
                        'duration' => '5 Days',
                        'instructions' => 'After meal',
                    ],
                ],
            ])
            ->assertRedirect();

        $appointment->refresh();
        $this->assertEquals('completed', $appointment->status);
        $this->assertEquals($followUpDate, $appointment->next_follow_up_date->toDateString());
        $this->assertEquals('2nd Sitting RCT Obturation', $appointment->follow_up_notes);
        $this->assertEquals('pending', $appointment->follow_up_status);

        // 3. Admin checks Follow-Up Reminders page
        $this->actingAs($admin)
            ->get(route('admin.follow-ups.index'))
            ->assertOk()
            ->assertSee('Tasnim Akter')
            ->assertSee('2nd Sitting RCT Obturation');

        // 4. Admin calls patient and marks as Called & Informed
        $this->actingAs($admin)
            ->patch(route('admin.appointments.follow-up-called', $appointment))
            ->assertRedirect();

        $appointment->refresh();
        $this->assertEquals('called', $appointment->follow_up_status);
        $this->assertNotNull($appointment->follow_up_called_at);

        // 5. Admin reschedules follow-up date and books a new follow-up appointment
        $newDate = today()->addDays(7)->toDateString();
        $this->actingAs($admin)
            ->patch(route('admin.appointments.follow-up-reschedule', $appointment), [
                'next_follow_up_date' => $newDate,
                'follow_up_notes' => 'Shifted to next week per patient call',
                'book_appointment' => 1,
                'preferred_time' => '17:00',
            ])
            ->assertRedirect();

        $appointment->refresh();
        $this->assertEquals($newDate, $appointment->next_follow_up_date->toDateString());
        $this->assertEquals('completed', $appointment->follow_up_status);

        $this->assertEquals(2, Appointment::where('patient_id', $patient->id)->count());

        // 6. Verify all redesigned light clinical frontend & admin pages render cleanly
        $this->get(route('home'))->assertOk();
        $this->get(route('services.index'))->assertOk();
        $this->get(route('doctors.index'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('contact.index'))->assertOk();
        $this->get(route('appointment.create'))->assertOk();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.tooth-chart.index', ['patient_id' => $patient->id]))->assertOk();
    }
}
