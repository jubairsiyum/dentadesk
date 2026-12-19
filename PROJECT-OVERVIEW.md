# DentaDesk — Project Overview & Promo Voiceover Script

> Complete feature analysis of the DentaDesk Dental Care system, written for promo video production.
> Every line below is traced to real routes, controllers, models, and views in the codebase.

---

## 1. What DentaDesk Is

DentaDesk is a **complete dental clinic management system** — a Laravel-based platform with two sides:

1. **A public clinic website** — where patients discover the clinic and book appointments.
2. **A clinical admin portal (Clinical ERP)** — where the clinic team runs the entire practice: appointments, patient records, prescriptions, treatments, follow-ups, billing, and settings.

| Layer | What it contains |
| --- | --- |
| Public site | Home, About, Services, Service detail, Doctors, Appointment booking, Contact |
| Admin portal | Dashboard, Daily Register, Appointments, Follow-ups, Patients (EHR), Tooth Chart, Prescriptions, Treatments, Invoices & Billing, Services, Doctors, Contact inbox, Users, Roles & Permissions |
| Core models | User, Role, Permission, Patient, Doctor, Appointment, Prescription, PrescriptionItem, Treatment, ToothRecord, Invoice, InvoiceItem, Service, ContactMessage, ContactInformation |

---

## 2. Feature Breakdown (for scene planning)

### 2.1 Public Clinic Website
- **Home page** — hero with animated tooth mascot, quick booking form (specialist + treatment + date), services grid, interactive BDT treatment cost estimator, specialist carousel (draggable deck), about + map section. *(routes/web.php → HomeController, home.blade.php)*
- **Services catalogue** — list of treatments with descriptions and fees; each service has its own detail page. *(ServiceController, services/*.blade.php)*
- **Doctor directory** — BMDC-registered specialists with profiles, qualifications, and visiting hours. *(DoctorController)*
- **Appointment booking** — patients pick a specialist, treatment, and preferred date/time; appointment lands in the admin queue. *(AppointmentController → AppointmentService)*
- **Contact & map** — contact form (messages flow into the admin inbox), clinic address, Google Maps embed, WhatsApp / phone links. *(ContactController)*
- **Top status bar** — live "Chamber Open/Closed" indicator computed from Dhaka time and chamber hours.

### 2.2 Admin Dashboard (Overview Console)
- Live summary cards: today's appointments, follow-ups needing attention, pending requests, registered patients, this-month revenue, total collected, outstanding dues, prescriptions issued. *(AdminDashboardController)*
- Analytics charts: 12-month revenue trend (bar) + appointment status distribution (doughnut). *(Chart.js)*
- **Today's Work Queue** — appointment queue first, then the follow-up call queue (up to 5 each, with "View all" links).

### 2.3 Daily Patient Register
- Serial-wise daily queue for any date: serial & time, patient + past history, doctor, teeth problem/complaint, Rx & next follow-up, status, consultation actions.
- Prev/next day navigation, doctor/status filters, walk-in registration.
- Summary tiles: total serials, waiting/pending, confirmed queue, seen by doctor. *(appointments.daily-register)*

### 2.4 Appointments Lifecycle
- Full CRUD for appointments; visit types (new / follow-up), status flow (pending → confirmed → completed / cancelled).
- **Consultation screen** (appointment details): examined tooth numbers, diagnosis, clinical notes, status update, and the next follow-up date + purpose in the same form. *(appointments.update-consultation)*
- Medical history alerts surfaced during consultation: diabetic, smoker, allergies, conditions, current medications, blood group. *(show.blade.php)*
- Patient's complete prescription & treatment history inline on the consultation page.

### 2.5 Follow-Up Reminder System (the signature feature)
- Every appointment can carry a **next follow-up date + purpose** (e.g. "2nd sitting RCT obturation / Suture removal").
- Dedicated **Follow-Up Reminders & Patient Call List** page with segmented filters: Overdue, Due Today, Upcoming (7 days), Called/Informed, Completed, All. *(follow-ups.index, AppointmentService::getFollowUps)*
- Stat tiles: overdue count, due today, upcoming, called & informed.
- One-click actions per row: **Mark Called & Informed** (records `follow_up_called_at`), **Reschedule follow-up** (with optional "also book appointment on this date"), direct call link, WhatsApp link.
- Follow-up status badges everywhere: pending / called / rescheduled / completed; overdue highlighted in red.
- Quick +3d/+5d/+7d/+14d/+1M date shortcuts when scheduling.

### 2.6 Patient EHR Records
- Patient list with ID (PAT-YYYY-NNNN), name, contact, gender, age, blood group, appointment count.
- Patient profile: personal details, allergies, medical conditions, current medications, diabetic/smoker flags, and their **complete history** — appointments, prescriptions, treatments.
- EHR links directly into tooth chart and prescription writing.

### 2.7 32-Tooth Chart
- Interactive universal (FDI/universal numbering) dental arch diagram — click any tooth to record condition & treatment.
- Color-coded states: cavity, filled, crown, missing (and healthy). *(components/universal-tooth-selector, tooth-chart views)*
- Records persist per patient and surface in consultation, prescriptions, and history.

### 2.8 Prescriptions (Rx)
- Write prescriptions per patient/doctor/appointment with multiple medicine items: name, dosage, frequency, duration, instructions.
- Auto-linked to the appointment's next follow-up date (changing it syncs the latest Rx).
- Print-ready prescription layout. *(prescriptions.print)*
- Prescription history per patient on consultation and past-history panels.

### 2.9 Treatments
- Record clinical treatments: type, tooth number, date, doctor, cost, description.
- Treatment history list + per-patient treatment records feeding billing.

### 2.10 Invoices & Billing (BDT)
- Invoice creation from appointment/treatment context; line items with qty, unit price, totals.
- Payment recording (partial or full), invoice status badges: Paid / Partial / Unpaid.
- Balance due, amount paid, grand total; printable invoice; payment history. *(invoices.payment, invoices.print)*

### 2.11 Clinic Settings & Contact Inbox
- Editable clinic contact info: address, phone, email, WhatsApp, Facebook, Google Maps embed. *(contact.update)*
- Inbox of website contact messages with "mark replied" and delete.

### 2.12 Doctors & Services Management
- CRUD for doctors (BMDC registration numbers, specialization, visiting hours) and services (fees shown on the site).

### 2.13 Users, Roles & Permissions
- Role & permission management with granular per-module permissions (dashboard, appointments, patients, prescriptions, treatments, invoices, tooth chart, doctors, services, contact, users, roles). *(routes/admin.php `permission:` middleware)*
- Logged-in top bar shows role; sidebar links render per permission.

### 2.14 Platform Polish
- SweetAlert2 confirmations & flash toasts across all admin actions.
- Floating rounded sidebar with color-coded icon tiles per section.
- Tooth-loader page transition animation.
- Endow Tech branding in footer of both public site and admin portal.

---

## 3. Promo Voiceover Script (English)

> ~90 seconds at a natural pace. Each block maps to one scene/segment.

### Scene 1 — Hook (0:00–0:07)
> "DentaDesk — a complete dental clinic management system for modern dental practices in Bangladesh."

### Scene 2 — Public Website (0:07–0:20)
> "It starts with a clean public website. Patients explore services with transparent fees, meet BMDC-registered specialists, and book their own appointments online. A treatment cost estimator shows exactly what a procedure will cost — before they ever walk in."

### Scene 3 — Admin Dashboard (0:20–0:29)
> "Behind it runs a powerful admin portal. The dashboard shows the whole clinic at a glance — today's appointments, follow-ups needing attention, revenue, and patient counts."

### Scene 4 — Daily Register (0:29–0:38)
> "The Daily Patient Register organizes the day's queue — serials, doctors, complaints, and consultation actions, all in one view."

### Scene 5 — Appointments & Consultation (0:38–0:50)
> "Every appointment is tracked from booking to completion. Doctors record tooth findings, diagnosis, and clinical notes — and set the next follow-up date in the same screen."

### Scene 6 — Patient EHR & Tooth Chart (0:50–1:03)
> "Each patient has a complete digital EHR — contact details, allergies, medical alerts, and a 32-tooth chart where every tooth's condition is recorded."

### Scene 7 — Prescriptions & Billing (1:03–1:14)
> "Prescriptions are written digitally — medicines, dosage, and instructions, ready to print. Treatments link directly to billing, with invoices, payment history, and clear balances."

### Scene 8 — Follow-Up System (1:14–1:27)
> "The follow-up system is the heart of DentaDesk. Overdue, due-today, and upcoming reminders queue automatically. Admin calls, marks it called, or reschedules — in one click."

### Scene 9 — Security (1:27–1:33)
> "Role-based permissions keep it secure — admins, doctors, and reception each see exactly what they need."

### Scene 10 — End Card (1:33–1:40)
> "From the first booking to the final payment, DentaDesk keeps every detail connected. DentaDesk Dental Care — developed by Endow Tech."

---

## 4. Short 30-Second Cut (social version)

> "DentaDesk — a complete dental clinic management system.
> Patients book appointments online with transparent fees.
> The admin portal tracks appointments, patient EHRs, 32-tooth charts, prescriptions, treatments, and billing.
> Follow-up reminders keep every patient on schedule.
> DentaDesk Dental Care — developed by Endow Tech."

---

## 5. Bangla Voiceover Script (ভার্সন)

### Scene 1 — Hook
> "DentaDesk — আধুনিক ডেন্টাল ক্লিনিকের জন্য একটি সম্পূর্ণ ম্যানেজমেন্ট সিস্টেম।"

### Scene 2 — Public Website
> "এটি শুরু হয় একটি পরিষ্কার পাবলিক ওয়েবসাইট দিয়ে। রোগীরা স্বচ্ছ ফি-সহ সার্ভিস দেখতে পারে, BMDC-রেজিস্টার্ড স্পেশালিস্টদের খুঁজে পারে, এবং নিজেরাই অ্যাপয়েন্টমেন্ট বুক করতে পারে। ভিজিটের আগেই ট্রিটমেন্ট কস্ট এস্টিমেটর থেকে খরচের ধারণা পাওয়া যায়।"

### Scene 3 — Admin Dashboard
> "এর পেছনে রয়েছে একটি শক্তিশালী অ্যাডমিন পোর্টাল। ড্যাশবোর্ডে পুরো ক্লিনিকের সারসংক্ষেপ এক নজরে — আজকের অ্যাপয়েন্টমেন্ট, ফলো-আপ, রেভিনিউ ও রোগীর সংখ্যা।"

### Scene 4 — Daily Register
> "ডেইলি পেশেন্ট রেজিস্টার দিনের সিরিয়াল গুছিয়ে রাখে — সিরিয়াল, ডাক্তার, সমস্যা এবং কনসালটেশন অ্যাকশন এক জায়গায়।"

### Scene 5 — Appointments & Consultation
> "প্রতিটি অ্যাপয়েন্টমেন্ট বুকিং থেকে সমাপ্তি পর্যন্ত ট্র্যাক হয়। ডাক্তার টুথ ফাইন্ডিং, ডায়াগনোসিস ও ক্লিনিক্যাল নোট লিখেন — এবং একই স্ক্রিনে পরবর্তী ফলো-আপ ডেট সেট করেন।"

### Scene 6 — Patient EHR & Tooth Chart
> "প্রতিটি রোগীর জন্য সম্পূর্ণ ডিজিটাল EHR — যোগাযোগ, অ্যালার্জি, মেডিকেল এলার্ট এবং ৩২ টুথ চার্ট, যেখানে প্রতিটি দাঁতের অবস্থা রেকর্ড হয়।"

### Scene 7 — Prescriptions & Billing
> "প্রেসক্রিপশন ডিজিটালভাবে লেখা হয় — ওষুধ, ডোজ, নির্দেশনা সহ, প্রিন্ট-রেডি। ট্রিটমেন্ট সরাসরি বিলিংয়ের সাথে যুক্ত — ইনভয়েস, পেমেন্ট হিস্ট্রি ও ব্যালেন্স সহ।"

### Scene 8 — Follow-Up System
> "ফলো-আপ সিস্টেম হলো DentaDesk-এর প্রাণ। ওভারডিউ, আজকের ও আসন্ন রিমাইন্ডার স্বয়ংক্রিয়ভাবে কিউ-তে চলে আসে। অ্যাডমিন কল করে, Mark Called চাপে, বা এক ক্লিকে রিশিডিউল করে।"

### Scene 9 — Security
> "রোল-ভিত্তিক পারমিশন সিস্টেমটি সুরক্ষিত রাখে — অ্যাডমিন, ডাক্তার ও রিসেপশন প্রত্যেকে ঠিক যতটুকু প্রয়োজন, ততটুকুই দেখে।"

### Scene 10 — End Card
> "প্রথম বুকিং থেকে চূড়ান্ত পেমেন্ট — প্রতিটি তথ্য থাকে যুক্ত। DentaDesk Dental Care — developed by Endow Tech."

---

## 6. Suggested Visual Order (shot list)

| # | Screen | Duration | Why it's here |
| --- | --- | --- | --- |
| 1 | Public home hero (animated tooth) | 5–6s | Instant brand recognition |
| 2 | Quick booking form + services grid | 6s | Patient-facing value |
| 3 | Treatment cost estimator interacting | 4s | Unique differentiator |
| 4 | Admin login → dashboard reveal | 5s | "Behind the scenes" |
| 5 | Dashboard summary cards + charts | 5s | Business overview |
| 6 | Daily register table | 5s | Daily workflow |
| 7 | Consultation screen (tooth findings + follow-up) | 6s | Clinical depth |
| 8 | Patient EHR profile | 4s | Data completeness |
| 9 | 32-tooth chart interaction | 5s | Most visual, memorable |
| 10 | Prescription form / print view | 4s | Clinical output |
| 11 | Invoice + payment history | 4s | Business closure |
| 12 | Follow-up call list + Mark Called | 6s | Signature feature |
| 13 | Roles/permissions glimpse | 3s | Trust/security |
| 14 | End card: DentaDesk + Endow Tech + endowtech.net | 6s | Branding |

---

## 7. Key Selling Points (one-liners for captions)

- Book online with transparent BDT fees
- One dashboard for the whole clinic
- Digital patient EHR with medical alerts
- Interactive 32-tooth dental chart
- Digital prescriptions, print-ready
- Treatments linked to invoices & payments
- Automated follow-up call reminders
- Role-based access control
- Built by Endow Tech

---

*Analysis source: routes/web.php, routes/admin.php, app/Http/Controllers/*, app/Models/*, app/Services/AppointmentService.php, resources/views/**
