<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ContactInformation;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Service;
use App\Models\ToothRecord;
use App\Models\Treatment;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BangladeshDentalClinicSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Contact Information (Real Bangladeshi Dental Center Setup)
        ContactInformation::updateOrCreate(
            ['id' => 1],
            [
                'phone' => '01638-209228',
                'email' => 'care@dentadesk.com.bd',
                'address' => 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh',
                'whatsapp' => '8801638209228',
                'facebook' => 'https://facebook.com/dentadesk.jamalpur',
                'google_map_embed' => '<iframe src="https://www.google.com/maps?q=Jamalpur+Sadar,+Bangladesh&output=embed" class="w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            ]
        );

        // 2. BMDC-Registered Bangladeshi Dental Specialists
        $doctorsData = [
            [
                'registration_number' => 'D-10448',
                'name' => 'Dr. Sher Shah',
                'photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=600&q=80',
                'qualification' => 'BDS (SOMC), PGT (Oral & Maxillofacial Surgery, MMC)',
                'specialization' => 'Chief Dental Surgeon & Implantologist',
                'visiting_hours' => 'Sat–Thu: 10:00 AM – 2:00 PM & 4:30 PM – 8:30 PM',
                'bio' => 'Dr. Sher Shah is a BMDC-registered Chief Dental Surgeon (Reg. D-10448) who completed his BDS from Sylhet MAG Osmani Medical College and postgraduate training in Oral & Maxillofacial Surgery at Mymensingh Medical College. With over 9 years of clinical experience in painless root canal therapy, impacted wisdom tooth surgery, and dental implants, he leads DentaDesk Dental Care in Jamalpur.',
            ],
            [
                'registration_number' => 'D-11892',
                'name' => 'Dr. Farzana Yasmin',
                'photo' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600&q=80',
                'qualification' => 'BDS (Dhaka Dental College), PGT (Orthodontics)',
                'specialization' => 'Orthodontist & Cosmetic Dentist',
                'visiting_hours' => 'Sat, Mon, Wed: 4:00 PM – 8:30 PM',
                'bio' => 'Dr. Farzana Yasmin graduated from Dhaka Dental College (DDC) and specializes in metal & ceramic braces, clear aligners, smile design, and aesthetic composite veneers. She is known for her gentle chairside manner with teenagers and adult orthodontic patients across Jamalpur and Mymensingh.',
            ],
            [
                'registration_number' => 'D-09654',
                'name' => 'Dr. Tanvir Ahmed Chowdhury',
                'photo' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=600&q=80',
                'qualification' => 'BDS (RU), MS (Conservative Dentistry & Endodontics, BSMMU)',
                'specialization' => 'Root Canal & Endodontic Specialist',
                'visiting_hours' => 'Sun, Tue, Thu: 10:30 AM – 2:00 PM & 5:00 PM – 8:30 PM',
                'bio' => 'Dr. Tanvir Ahmed Chowdhury holds an MS in Conservative Dentistry & Endodontics from Bangabandhu Sheikh Mujib Medical University (BSMMU). He specializes in single-sitting rotary root canal treatments, re-RCT, post-and-core build-ups, and tooth-colored biomimetic restorations.',
            ],
            [
                'registration_number' => 'D-12415',
                'name' => 'Dr. Nusrat Jahan Mim',
                'photo' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=600&q=80',
                'qualification' => 'BDS (Chittagong Medical College), MPH',
                'specialization' => 'Pediatric & Preventive Dental Surgeon',
                'visiting_hours' => 'Sat–Thu: 10:00 AM – 2:00 PM',
                'bio' => 'Dr. Nusrat Jahan Mim focuses on anxiety-free pediatric dentistry, fluoride protection, pit-and-fissure sealants, ultrasonic scaling, and preventive oral hygiene counseling for families and expectant mothers.',
            ],
        ];

        $doctors = [];
        foreach ($doctorsData as $index => $doc) {
            if ($index === 0) {
                $existing = Doctor::where('registration_number', '10448')
                    ->orWhere('registration_number', 'D-10448')
                    ->first();
                if ($existing) {
                    $existing->update($doc);
                    $doctors[] = $existing;
                    continue;
                }
            }
            $doctors[] = Doctor::updateOrCreate(
                ['registration_number' => $doc['registration_number']],
                $doc
            );
        }

        // 3. Comprehensive Bangladeshi Dental Services
        $servicesData = [
            [
                'title' => 'Dental Consultation & Digital X-Ray',
                'description' => "Comprehensive oral examination, periodontal screening, and low-radiation digital RVG X-ray diagnostics. Our BMDC-registered surgeons walk you through your tooth chart, explain every finding clearly in Bangla or English, and provide a transparent written treatment plan in BDT before any procedure begins.\n\nTypical Consultation Fee: ৳500 – ৳800 (includes digital check-up).",
                'icon' => 'fas fa-stethoscope',
                'image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=900&q=80',
            ],
            [
                'title' => 'Ultrasonic Scaling & Polishing',
                'description' => "Gentle, painless ultrasonic scaling to remove stubborn plaque, calculus (tartar), tea/coffee/betel-leaf stains, and bleeding-gum triggers, followed by fluoride paste polishing for smoother enamel and fresher breath.\n\nRecommended every 6 months. Typical Fee: ৳1,500 – ৳2,500.",
                'icon' => 'fas fa-tooth',
                'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=900&q=80',
            ],
            [
                'title' => 'Painless Root Canal Treatment (RCT)',
                'description' => "Modern single-sitting and multi-sitting rotary endodontics using electronic apex locators and biocompatible sealers. Save your natural infected or aching tooth comfortably under local anesthesia with strict Class-B autoclave instrument sterilization.\n\nTypical Fee: ৳5,500 – ৳8,500 depending on anterior or molar tooth.",
                'icon' => 'fas fa-syringe',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=900&q=80',
            ],
            [
                'title' => 'Tooth-Colored Composite Filling',
                'description' => "High-strength nano-hybrid light-cure composite fillings (3M / GC Japan) shade-matched seamlessly to your natural teeth. Ideal for cavities, chipped front teeth, and replacing old silver amalgam fillings.\n\nTypical Fee: ৳1,500 – ৳3,000 per tooth.",
                'icon' => 'fas fa-shield-halved',
                'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?w=900&q=80',
            ],
            [
                'title' => 'Zirconia & Porcelain Crown / Bridge',
                'description' => "Precision CAD/CAM German Zirconia, E-Max all-ceramic, and Porcelain-Fused-to-Metal (PFM) dental crowns and bridges to protect root-canal-treated teeth or replace missing teeth with natural translucency and bite strength.\n\nTypical Fee: PFM ৳5,500 · Zirconia ৳12,000 – ৳16,000 per unit.",
                'icon' => 'fas fa-crown',
                'image' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?w=900&q=80',
            ],
            [
                'title' => 'Braces & Orthodontic Aligners',
                'description' => "Customized orthodontic treatment for crowded teeth, gaps, overbite, and jaw alignment using metal self-ligating braces, aesthetic ceramic braces, or removable clear aligners with flexible monthly EMI installments.\n\nTypical Package: ৳35,000 – ৳65,000 (monthly installment available).",
                'icon' => 'fas fa-face-smile',
                'image' => 'https://images.unsplash.com/photo-1571772996211-2f02c9727629?w=900&q=80',
            ],
            [
                'title' => 'Wisdom Tooth & Oral Surgery',
                'description' => "Atraumatic painless extractions, surgical removal of impacted third molars (wisdom teeth), cyst enucleation, and minor oral surgical procedures performed under strict sterile protocols with complete post-operative care.\n\nTypical Fee: Simple Extraction ৳1,200 – ৳2,000 · Surgical Wisdom Tooth ৳4,500 – ৳7,500.",
                'icon' => 'fas fa-band-aid',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=900&q=80',
            ],
            [
                'title' => 'Dental Implants & Smile Whitening',
                'description' => "Permanent Korean and Swiss titanium dental implants for single or multiple missing teeth, alongside safe in-clinic LED laser teeth whitening and pediatric preventive care for children.\n\nTypical Fee: Laser Whitening ৳8,000 · Dental Implant from ৳45,000.",
                'icon' => 'fas fa-wand-magic-sparkles',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=900&q=80',
            ],
        ];

        // Clean legacy generic service titles if they exist without breaking references
        $legacyTitles = ['Dental Consultation', 'Oral Care', 'Dental Treatment', 'Dental Surgery'];
        Service::whereIn('title', $legacyTitles)->delete();

        foreach ($servicesData as $svc) {
            Service::updateOrCreate(['title' => $svc['title']], $svc);
        }

        // Only seed clinical transactional records once so re-seeding stays idempotent
        if (Patient::count() > 0) {
            $this->populateFollowUpAndToothDetails();
            return;
        }

        // 4. Realistic Bangladeshi Patients (Jamalpur & Mymensingh region)
        $patientsData = [
            ['name' => 'Md. Rafiqul Islam', 'phone' => '01711-452890', 'email' => 'rafiqul.islam@gmail.com', 'gender' => 'male', 'dob' => '1982-04-14', 'blood' => 'B+', 'address' => 'Station Road, Jamalpur Sadar', 'is_diabetic' => true, 'is_smoker' => false, 'allergies' => 'None known', 'medical_conditions' => 'Type 2 Diabetes (controlled on Metformin)', 'current_medications' => 'Comet 500mg BD'],
            ['name' => 'Tasnim Akter', 'phone' => '01819-334721', 'email' => 'tasnim.akter96@gmail.com', 'gender' => 'female', 'dob' => '1996-09-22', 'blood' => 'O+', 'address' => 'Dewanpara, Jamalpur-2000', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'Penicillin (mild rash)', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Mahmudul Hasan', 'phone' => '01715-882104', 'email' => 'mahmud.hasan.bd@gmail.com', 'gender' => 'male', 'dob' => '1991-01-10', 'blood' => 'A+', 'address' => 'Medical Road, Jamalpur', 'is_diabetic' => false, 'is_smoker' => true, 'allergies' => 'None', 'medical_conditions' => 'Occasional acidity', 'current_medications' => 'Sergel 20mg SOS'],
            ['name' => 'Farhana Rahman', 'phone' => '01912-667340', 'email' => 'farhana.rahman@gmail.com', 'gender' => 'female', 'dob' => '1988-11-05', 'blood' => 'AB+', 'address' => 'Shafi Mia Bazar, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Kamrul Hasan Bhuiyan', 'phone' => '01712-908451', 'email' => 'kamrul.bhuiyan@gmail.com', 'gender' => 'male', 'dob' => '1975-06-18', 'blood' => 'O+', 'address' => 'College Road, Sarishabari, Jamalpur', 'is_diabetic' => true, 'is_smoker' => true, 'allergies' => 'Aspirin', 'medical_conditions' => 'Hypertension & Diabetes', 'current_medications' => 'Osartil 50mg, Comet XR 500mg'],
            ['name' => 'Nusrat Sultana', 'phone' => '01674-229183', 'email' => 'nusrat.sultana@gmail.com', 'gender' => 'female', 'dob' => '2001-03-29', 'blood' => 'B+', 'address' => 'Melandah Bazar, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Ashraful Alam', 'phone' => '01718-543219', 'email' => 'ashraful.alam85@gmail.com', 'gender' => 'male', 'dob' => '1985-08-12', 'blood' => 'A+', 'address' => 'Faujdar More, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Sadia Afrin', 'phone' => '01841-776502', 'email' => 'sadia.afrin@gmail.com', 'gender' => 'female', 'dob' => '1999-12-03', 'blood' => 'O-', 'address' => 'BGB Camp Road, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'Sulfa drugs', 'medical_conditions' => 'Mild anemia', 'current_medications' => 'Iron & Folic Acid'],
            ['name' => 'Md. Moniruzzaman', 'phone' => '01716-391045', 'email' => 'moniruzzaman.jp@gmail.com', 'gender' => 'male', 'dob' => '1979-02-27', 'blood' => 'B+', 'address' => 'Bakshiganj Pourashava, Jamalpur', 'is_diabetic' => false, 'is_smoker' => true, 'allergies' => 'None', 'medical_conditions' => 'Mild hypertension', 'current_medications' => 'Bizoran 5/20mg'],
            ['name' => 'Rumana Akter', 'phone' => '01914-812390', 'email' => 'rumana.akter@gmail.com', 'gender' => 'female', 'dob' => '1993-07-16', 'blood' => 'A-', 'address' => 'Islampur Station Road, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Tariqul Islam', 'phone' => '01720-654981', 'email' => 'tariqul.islam@gmail.com', 'gender' => 'male', 'dob' => '1995-05-09', 'blood' => 'O+', 'address' => 'Patgram Road, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Sharmin Akter', 'phone' => '01681-445092', 'email' => 'sharmin.akter@gmail.com', 'gender' => 'female', 'dob' => '1990-10-21', 'blood' => 'B+', 'address' => 'Nandina Bazar, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
            ['name' => 'Jahangir Alam', 'phone' => '01711-789320', 'email' => 'jahangir.alam@gmail.com', 'gender' => 'male', 'dob' => '1969-11-30', 'blood' => 'AB+', 'address' => 'Charpara, Mymensingh', 'is_diabetic' => true, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'Diabetes Mellitus', 'current_medications' => 'Linagliptin 5mg OD'],
            ['name' => 'Nafisa Tabassum', 'phone' => '01832-119847', 'email' => 'nafisa.tabassum@gmail.com', 'gender' => 'female', 'dob' => '2006-04-08', 'blood' => 'O+', 'address' => 'Amlapara, Jamalpur', 'is_diabetic' => false, 'is_smoker' => false, 'allergies' => 'None', 'medical_conditions' => 'None', 'current_medications' => 'None'],
        ];

        $patients = [];
        foreach ($patientsData as $idx => $p) {
            $patients[] = Patient::create([
                'patient_id' => 'PAT-' . date('Y') . '-' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT),
                'name' => $p['name'],
                'phone' => $p['phone'],
                'email' => $p['email'],
                'gender' => $p['gender'],
                'date_of_birth' => $p['dob'],
                'blood_group' => $p['blood'],
                'address' => $p['address'],
                'is_diabetic' => $p['is_diabetic'],
                'is_smoker' => $p['is_smoker'],
                'allergies' => $p['allergies'],
                'medical_conditions' => $p['medical_conditions'],
                'current_medications' => $p['current_medications'],
                'medical_notes' => 'Registered at DentaDesk Dental Care, Jamalpur.',
            ]);
        }

        // 5. Appointments (Past 6 months, Today, and Upcoming)
        $now = Carbon::now();
        $appointmentBlueprints = [
            // Historical completed appointments for revenue & chart history
            [0, 0, 'Painless Root Canal Treatment (RCT)', $now->copy()->subMonths(5)->day(12), '11:00', 'completed', 'Severe pain in lower right molar.', 'Rotary RCT completed in tooth #46. Advised Zirconia crown.'],
            [1, 1, 'Braces & Orthodontic Aligners', $now->copy()->subMonths(5)->day(20), '17:00', 'completed', 'Want to fix front upper teeth spacing.', 'Ceramic braces bonded upper arch. Next follow-up in 4 weeks.'],
            [2, 0, 'Ultrasonic Scaling & Polishing', $now->copy()->subMonths(4)->day(8), '10:30', 'completed', 'Gum bleeding during brushing & tea stains.', 'Full-mouth ultrasonic scaling & polishing done. Advised Hexisol mouthwash.'],
            [3, 2, 'Tooth-Colored Composite Filling', $now->copy()->subMonths(4)->day(19), '18:00', 'completed', 'Sensitivity to cold water on upper premolar.', 'Class II light-cure composite restoration on #14.'],
            [4, 0, 'Wisdom Tooth & Oral Surgery', $now->copy()->subMonths(3)->day(6), '11:30', 'completed', 'Swelling and pain near lower right wisdom tooth.', 'Impacted #48 surgically extracted under LA. 2 sutures placed.'],
            [5, 1, 'Braces & Orthodontic Aligners', $now->copy()->subMonths(3)->day(15), '16:30', 'completed', 'Monthly wire tightening and band check.', 'Archwire upgraded to 0.016 NiTi. Good oral hygiene.'],
            [6, 2, 'Painless Root Canal Treatment (RCT)', $now->copy()->subMonths(2)->day(10), '17:30', 'completed', 'Throbbing pain at night on upper molar.', 'Single-sitting RCT completed on #16 with apex locator verification.'],
            [7, 3, 'Ultrasonic Scaling & Polishing', $now->copy()->subMonths(2)->day(22), '12:00', 'completed', 'Routine 6-month dental check-up and cleaning.', 'Scaling & fluoride polishing completed. Healthy gingiva.'],
            [8, 0, 'Zirconia & Porcelain Crown / Bridge', $now->copy()->subMonths(1)->day(5), '11:00', 'completed', 'Crown placement after root canal.', 'German Zirconia crown cemented on #46. Occlusion checked.'],
            [9, 2, 'Tooth-Colored Composite Filling', $now->copy()->subMonths(1)->day(14), '18:30', 'completed', 'Small black spot on front tooth.', 'Aesthetic composite restoration on #11 & #12.'],
            [10, 0, 'Dental Implants & Smile Whitening', $now->copy()->subMonths(1)->day(24), '16:00', 'completed', 'LED teeth whitening before wedding.', 'In-clinic laser whitening (3 cycles). Shade improved by 4 levels.'],
            [11, 3, 'Dental Consultation & Digital X-Ray', $now->copy()->subDays(12), '10:30', 'completed', 'Mild toothache while chewing.', 'Digital RVG X-ray taken. Early caries in #45; scheduled filling.'],
            [12, 0, 'Zirconia & Porcelain Crown / Bridge', $now->copy()->subDays(6), '11:30', 'completed', '3-unit PFM bridge cementation.', '3-unit PFM bridge fitted smoothly. Diabetic healing monitored.'],
            [13, 1, 'Braces & Orthodontic Aligners', $now->copy()->subDays(3), '17:00', 'completed', 'Initial orthodontic assessment for teen.', 'Impressions and OPG reviewed. Metal braces planned.'],

            // Today's appointments (so Dashboard shows active daily schedule)
            [0, 0, 'Zirconia & Porcelain Crown / Bridge', $now->copy(), '10:30', 'confirmed', 'Follow-up crown fit check for tooth #46.', 'Ready for final bite check.'],
            [3, 2, 'Painless Root Canal Treatment (RCT)', $now->copy(), '11:30', 'confirmed', 'Second visit obturation for #47.', 'Canal dry and asymptomatic.'],
            [6, 3, 'Ultrasonic Scaling & Polishing', $now->copy(), '16:30', 'pending', 'Routine scaling & gum care.', null],
            [11, 0, 'Tooth-Colored Composite Filling', $now->copy(), '18:00', 'pending', 'Composite filling for #45 cavity.', null],

            // Upcoming & cancelled
            [2, 0, 'Dental Consultation & Digital X-Ray', $now->copy()->addDays(1), '10:00', 'confirmed', 'Check-up for sensitivity.', null],
            [5, 1, 'Braces & Orthodontic Aligners', $now->copy()->addDays(2), '17:00', 'confirmed', 'Monthly braces adjustment.', null],
            [9, 0, 'Wisdom Tooth & Oral Surgery', $now->copy()->addDays(3), '11:00', 'pending', 'Lower wisdom tooth pain since 3 days.', null],
            [4, 2, 'Dental Consultation & Digital X-Ray', $now->copy()->subDays(9), '17:30', 'cancelled', 'Rescheduled due to family travel.', 'Patient called to reschedule next week.'],
        ];

        $appointments = [];
        foreach ($appointmentBlueprints as $bp) {
            [$pIdx, $dIdx, $dept, $date, $time, $status, $msg, $notes] = $bp;
            $patient = $patients[$pIdx];
            $doctor = $doctors[$dIdx];
            $appointments[] = Appointment::create([
                'patient_id' => $patient->id,
                'patient_name' => $patient->name,
                'phone' => $patient->phone,
                'email' => $patient->email,
                'age' => $patient->age,
                'gender' => $patient->gender,
                'address' => $patient->address,
                'doctor_id' => $doctor->id,
                'department' => $dept,
                'preferred_date' => $date->toDateString(),
                'preferred_time' => $time,
                'message' => $msg,
                'clinical_notes' => $notes,
                'status' => $status,
            ]);
        }

        // 6. Treatments & Matching Invoices (with BDT pricing and monthly spread for Chart.js)
        $treatmentBlueprints = [
            [0, 0, 0, $now->copy()->subMonths(5)->day(12), 'Rotary Root Canal Treatment (RCT)', '46', 'Complete rotary endodontic therapy with apex locator & Gutta-Percha obturation.', 6500, 'paid', 'bKash'],
            [1, 1, 1, $now->copy()->subMonths(5)->day(20), 'Ceramic Braces (Initial Bonding)', '11-16', 'Upper arch ceramic orthodontic brackets & initial NiTi archwire.', 18000, 'partial', 'Cash'],
            [2, 2, 0, $now->copy()->subMonths(4)->day(8), 'Ultrasonic Scaling & Polishing', 'Full', 'Full-mouth ultrasonic calculus removal and fluoride polishing.', 1800, 'paid', 'Cash'],
            [3, 3, 2, $now->copy()->subMonths(4)->day(19), 'Light-Cure Composite Filling', '14', '3M Filtek shade A2 composite restoration.', 2200, 'paid', 'Nagad'],
            [4, 4, 0, $now->copy()->subMonths(3)->day(6), 'Surgical Wisdom Tooth Extraction', '48', 'Atraumatic surgical removal of horizontally impacted #48.', 5500, 'paid', 'Cash'],
            [5, 5, 1, $now->copy()->subMonths(3)->day(15), 'Orthodontic Follow-Up & Wire Change', 'All', 'Monthly adjustment & elastic ligature replacement.', 2500, 'paid', 'bKash'],
            [6, 6, 2, $now->copy()->subMonths(2)->day(10), 'Rotary Root Canal Treatment (RCT)', '16', 'Single-sitting rotary RCT on maxillary first molar.', 7000, 'paid', 'Card'],
            [7, 7, 3, $now->copy()->subMonths(2)->day(22), 'Ultrasonic Scaling & Polishing', 'Full', 'Preventive scaling and gingival massage.', 1500, 'paid', 'bKash'],
            [8, 8, 0, $now->copy()->subMonths(1)->day(5), 'German Zirconia Crown', '46', 'CAD/CAM Zirconia crown cementation post-RCT.', 12500, 'paid', 'bKash'],
            [9, 9, 2, $now->copy()->subMonths(1)->day(14), 'Light-Cure Composite Filling', '11, 12', 'Cosmetic composite build-up on upper incisors.', 4000, 'paid', 'Cash'],
            [10, 10, 0, $now->copy()->subMonths(1)->day(24), 'LED Laser Teeth Whitening', 'Full', '3-cycle in-clinic professional whitening.', 8000, 'paid', 'Card'],
            [11, 11, 3, $now->copy()->subDays(12), 'Consultation & Digital RVG X-Ray', '45', 'Clinical examination and periapical digital X-ray.', 800, 'paid', 'Cash'],
            [12, 12, 0, $now->copy()->subDays(6), 'PFM 3-Unit Dental Bridge', '44-46', 'Porcelain-fused-to-metal 3-unit bridge restoration.', 16500, 'partial', 'bKash'],
            [13, 13, 1, $now->copy()->subDays(3), 'Orthodontic Assessment & Study Cast', 'Full', 'Alginate impression, study model & treatment blueprint.', 2000, 'paid', 'Nagad'],
            [0, 14, 0, $now->copy()->subDays(2), 'Ultrasonic Scaling & Polishing', 'Full', 'Pre-crown periodontal maintenance scaling.', 1800, 'unpaid', null],
            [3, 15, 2, $now->copy()->subDays(1), 'Rotary Root Canal Treatment (RCT)', '47', 'Access opening, biomechanical preparation & intracanal dressing.', 6500, 'partial', 'Cash'],
        ];

        $treatments = [];
        foreach ($treatmentBlueprints as $idx => $tb) {
            [$pIdx, $aIdx, $dIdx, $date, $type, $tooth, $desc, $cost, $invStatus, $payMethod] = $tb;
            $treatment = Treatment::create([
                'patient_id' => $patients[$pIdx]->id,
                'appointment_id' => $appointments[$aIdx]->id,
                'doctor_id' => $doctors[$dIdx]->id,
                'treatment_date' => $date->toDateString(),
                'treatment_type' => $type,
                'tooth_number' => $tooth,
                'description' => $desc,
                'cost' => $cost,
                'notes' => 'Procedure completed smoothly under sterile protocol.',
            ]);
            $treatments[] = $treatment;

            $discount = ($cost >= 10000) ? 500 : 0;
            $total = $cost - $discount;
            $paidAmount = match ($invStatus) {
                'paid' => $total,
                'partial' => round($total * 0.6),
                default => 0,
            };

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . $date->format('Y') . '-' . str_pad($idx + 1, 5, '0', STR_PAD_LEFT),
                'patient_id' => $patients[$pIdx]->id,
                'appointment_id' => $appointments[$aIdx]->id,
                'invoice_date' => $date->toDateString(),
                'subtotal' => $cost,
                'discount' => $discount,
                'tax' => 0,
                'total' => $total,
                'status' => $invStatus,
                'payment_method' => $payMethod,
                'paid_amount' => $paidAmount,
                'paid_date' => $paidAmount > 0 ? $date->toDateString() : null,
                'notes' => $payMethod ? "Payment received via {$payMethod}." : 'Payment pending at next visit.',
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'treatment_id' => $treatment->id,
                'description' => $type . ($tooth ? " (Tooth: {$tooth})" : ''),
                'quantity' => 1,
                'unit_price' => $cost,
                'total' => $cost,
            ]);
        }

        // 7. Realistic Bangladeshi Dental Prescriptions
        $prescriptionBlueprints = [
            [0, 0, 0, $now->copy()->subMonths(5)->day(12), 'Avoid chewing hard food on the right side until crown placement.', [
                ['Tab. Moxacil 500mg (Amoxicillin)', '500mg', '1+1+1', '5 Days', 'After meal'],
                ['Tab. Amodis 400mg (Metronidazole)', '400mg', '1+1+1', '5 Days', 'After meal'],
                ['Tab. Rolac 10mg (Ketorolac)', '10mg', '1+0+1', '3 Days', 'After meal if pain'],
                ['Cap. Sergel 20mg (Esomeprazole)', '20mg', '1+0+1', '5 Days', '30 mins before meal'],
            ]],
            [4, 4, 0, $now->copy()->subMonths(3)->day(6), 'Apply cold compress outside cheek for 24 hrs. Do not spit or rinse vigorously today. Suture removal after 7 days.', [
                ['Tab. Cef-3 200mg (Cefixime)', '200mg', '1+0+1', '5 Days', 'After meal'],
                ['Tab. Tory 90mg (Etoricoxib)', '90mg', '0+0+1', '5 Days', 'After dinner'],
                ['Cap. Seclo 20mg (Omeprazole)', '20mg', '1+0+1', '7 Days', 'Before meal'],
                ['Orostar Chlorhexidine 0.2% Mouthwash', '10ml', '1+0+1', '7 Days', 'Gentle rinse starting next day'],
            ]],
            [2, 2, 0, $now->copy()->subMonths(4)->day(8), 'Brush twice daily with soft-bristle toothbrush using modified Bass technique.', [
                ['Orostar Chlorhexidine 0.2% Mouthwash', '10ml', '1+0+1', '14 Days', 'Rinse for 30 seconds after brushing'],
                ['Oracure Gum Gel', 'Topical', '1+0+1', '10 Days', 'Massage gently on gums after meal'],
            ]],
            [6, 6, 2, $now->copy()->subMonths(2)->day(10), 'Crown measurement scheduled in 10 days.', [
                ['Tab. Napa Extend 665mg (Paracetamol)', '665mg', '1+1+1', '3 Days', 'After meal'],
                ['Cap. Sergel 20mg (Esomeprazole)', '20mg', '1+0+1', '5 Days', 'Before meal'],
            ]],
            [3, 15, 2, $now->copy()->subDays(1), 'Complete antibiotic course. Report immediately if facial swelling occurs.', [
                ['Tab. Fimoxyl 500mg (Amoxicillin)', '500mg', '1+1+1', '5 Days', 'After meal'],
                ['Tab. Flagyl 400mg (Metronidazole)', '400mg', '1+1+1', '5 Days', 'After meal'],
                ['Tab. Napa 500mg (Paracetamol)', '500mg', '1+1+1', '3 Days', 'After meal for pain'],
                ['Cap. Sergel 20mg', '20mg', '1+0+1', '5 Days', 'Before meal'],
            ]],
        ];

        foreach ($prescriptionBlueprints as $pb) {
            [$pIdx, $aIdx, $dIdx, $date, $notes, $items] = $pb;
            $prescription = Prescription::create([
                'patient_id' => $patients[$pIdx]->id,
                'appointment_id' => $appointments[$aIdx]->id,
                'doctor_id' => $doctors[$dIdx]->id,
                'prescription_date' => $date->toDateString(),
                'notes' => $notes,
            ]);
            foreach ($items as $item) {
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_name' => $item[0],
                    'dosage' => $item[1],
                    'frequency' => $item[2],
                    'duration' => $item[3],
                    'instructions' => $item[4],
                ]);
            }
        }

        // 8. Interactive Dental (Tooth) Chart Records
        $toothRecords = [
            [$patients[0]->id, '46', 'crown', 'RCT + Zirconia Crown', 'Asymptomatic post-cementation'],
            [$patients[0]->id, '16', 'filled', 'Composite Filling', 'Class I occlusal composite'],
            [$patients[0]->id, '48', 'missing', 'Extracted earlier', 'Healed ridge'],
            [$patients[0]->id, '14', 'cavity', 'Planned Composite Filling', 'Small mesial caries detected on RVG'],
            [$patients[2]->id, '17', 'sensitive', 'Desensitizing Paste', 'Mild cervical abrasion'],
            [$patients[2]->id, '46', 'filled', 'Composite Filling', 'Stable restoration'],
            [$patients[3]->id, '14', 'filled', 'Light-Cure Composite', 'Completed without sensitivity'],
            [$patients[3]->id, '47', 'cavity', 'Rotary RCT in progress', 'Second sitting scheduled today'],
            [$patients[4]->id, '48', 'missing', 'Surgical Extraction', 'Impacted wisdom tooth removed'],
            [$patients[4]->id, '45', 'crown', 'PFM Crown', 'Good marginal seal'],
            [$patients[6]->id, '16', 'crown', 'Post-RCT Crown Advised', 'Single-sitting RCT completed'],
            [$patients[8]->id, '46', 'crown', 'German Zirconia Crown', 'Shade A2'],
            [$patients[9]->id, '11', 'filled', 'Cosmetic Composite', 'Incisal edge repaired'],
            [$patients[9]->id, '48', 'impacted', 'Surgical Extraction Planned', 'Mesioangular impaction'],
        ];

        foreach ($toothRecords as [$pid, $num, $cond, $treat, $note]) {
            ToothRecord::updateOrCreate(
                ['patient_id' => $pid, 'tooth_number' => $num],
                ['condition' => $cond, 'treatment' => $treat, 'notes' => $note]
            );
        }

        // 9. Contact Messages (Realistic BD Patient Inquiries)
        $messages = [
            ['name' => 'Sajjad Hossain', 'email' => 'sajjad.hossain@gmail.com', 'phone' => '01719-443210', 'subject' => 'Root Canal & Zirconia Crown Cost', 'message' => 'Assalamu Alaikum. Amar lower molar e pain hocche. Root canal ar Zirconia cap er total khoroch koto porbe janaben please?', 'status' => 'unread'],
            ['name' => 'Maliha Rahman', 'email' => 'maliha.rahman@gmail.com', 'phone' => '01822-990124', 'subject' => 'Braces Monthly Installment Query', 'message' => 'Hello, I want to start ceramic braces with Dr. Farzana Yasmin. Do you offer monthly installment plans and accept bKash?', 'status' => 'unread'],
            ['name' => 'Md. Zakirul Islam', 'email' => 'zakirul.jp@gmail.com', 'phone' => '01714-556890', 'subject' => 'Friday Emergency Toothache', 'message' => 'Is the clinic open on Friday afternoon for emergency tooth extraction or pain relief?', 'status' => 'read'],
            ['name' => 'Tahmina Begum', 'email' => 'tahmina.b@gmail.com', 'phone' => '01911-334512', 'subject' => 'Kids Dental Check-up (Age 7)', 'message' => 'Would like to bring my 7-year-old son for a cavity check with Dr. Nusrat Jahan Mim this Saturday morning.', 'status' => 'replied'],
        ];

        foreach ($messages as $m) {
            ContactMessage::create($m);
        }

        $this->populateFollowUpAndToothDetails();
    }

    protected function populateFollowUpAndToothDetails(): void
    {
        $now = Carbon::now();
        $appointments = Appointment::orderBy('id')->get();
        if ($appointments->isEmpty()) {
            return;
        }

        $toothUpdates = [
            0 => ['46', 'Severe pain in lower right molar (Acute Pulpitis)', 'new', $now->copy()->subMonths(4)->toDateString(), 'Zirconia crown preparation', 'completed'],
            1 => ['11-23', 'Front upper teeth spacing & crowding', 'new', $now->copy()->addDays(2)->toDateString(), 'Monthly orthodontic wire adjustment', 'pending'],
            2 => ['Full Mouth', 'Gum bleeding & calculus tartar', 'new', null, null, 'none'],
            3 => ['14', 'Class II deep caries & cold sensitivity', 'new', null, null, 'none'],
            4 => ['48', 'Impacted lower right wisdom tooth pericoronitis', 'emergency', $now->copy()->subDays(1)->toDateString(), 'Suture removal & healing check', 'pending'],
            5 => ['Upper Arch', 'Orthodontic archwire upgrade', 'follow_up', $now->copy()->addDays(1)->toDateString(), 'Elastic chain & bracket check', 'called'],
            6 => ['16', 'Irreversible pulpitis on upper right molar', 'emergency', $now->copy()->toDateString(), 'Post-RCT Zirconia crown measurement', 'pending'],
            11 => ['45', 'Early occlusal caries detected on RVG', 'new', $now->copy()->toDateString(), 'Light-cure composite filling sitting', 'pending'],
            12 => ['44-46', '3-Unit PFM Bridge trial & diabetic gum check', 'follow_up', $now->copy()->addDays(4)->toDateString(), 'Post-cementation bite & occlusion review', 'pending'],
            13 => ['Full Arch', 'Teen orthodontic braces bonding', 'new', $now->copy()->addDays(5)->toDateString(), 'Metal braces bonding sitting', 'called'],
            14 => ['46', 'Follow-up crown fit check for tooth #46', 'follow_up', $now->copy()->addDays(14)->toDateString(), 'Routine crown occlusion check', 'pending'],
            15 => ['47', 'Second visit obturation for #47 RCT', 'follow_up', $now->copy()->addDays(7)->toDateString(), 'Crown preparation after RCT', 'pending'],
            16 => ['Full Mouth', 'Ultrasonic scaling & bleeding gums', 'new', null, null, 'none'],
            17 => ['45', 'Composite filling for #45 cavity', 'follow_up', null, null, 'none'],
        ];

        foreach ($toothUpdates as $idx => [$tooth, $problem, $visitType, $fuDate, $fuNotes, $fuStatus]) {
            if (isset($appointments[$idx])) {
                $appointments[$idx]->update([
                    'tooth_number' => $tooth,
                    'dental_problem' => $problem,
                    'visit_type' => $visitType,
                    'next_follow_up_date' => $fuDate,
                    'follow_up_notes' => $fuNotes,
                    'follow_up_status' => $fuStatus,
                    'follow_up_called_at' => $fuStatus === 'called' ? $now->copy()->subHours(5) : null,
                ]);
            }
        }

        $prescriptions = Prescription::orderBy('id')->get();
        $rxUpdates = [
            0 => ['46', 'Acute Pulpitis on #46 — 1st Sitting Rotary RCT', $now->copy()->subMonths(4)->toDateString(), 'Zirconia Crown Preparation', 'completed'],
            1 => ['48', 'Surgically Impacted #48 Extraction', $now->copy()->subDays(1)->toDateString(), 'Suture removal after 7 days', 'pending'],
            2 => ['Full Mouth', 'Chronic Generalized Gingivitis', null, null, 'none'],
            3 => ['16', 'Single-Sitting RCT on Maxillary First Molar #16', $now->copy()->toDateString(), 'Post-RCT Crown Measurement', 'pending'],
            4 => ['47', 'Biomechanical Preparation on #47 (RCT)', $now->copy()->addDays(7)->toDateString(), 'Final Obturation & Crown Prep', 'pending'],
        ];

        foreach ($rxUpdates as $idx => [$tooth, $diag, $fuDate, $fuNotes, $fuStatus]) {
            if (isset($prescriptions[$idx])) {
                $prescriptions[$idx]->update([
                    'tooth_number' => $tooth,
                    'diagnosis' => $diag,
                    'follow_up_date' => $fuDate,
                    'follow_up_notes' => $fuNotes,
                    'follow_up_status' => $fuStatus,
                ]);
            }
        }
    }
}
