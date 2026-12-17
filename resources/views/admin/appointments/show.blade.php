@extends('layouts.admin')

@section('title', 'Consultation & Appointment Details')

@section('content')
<div class="mb-6">
    <div class="flex flex-wrap items-center gap-3 mb-2">
        <a href="{{ route('admin.appointments.daily-register', ['date' => $appointment->preferred_date->format('Y-m-d')]) }}" class="text-primary-600 hover:text-primary-700 text-xs font-semibold inline-flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Back to Daily Register ({{ $appointment->preferred_date->format('d M Y') }})
        </a>
        <span class="text-slate-300">|</span>
        <a href="{{ route('admin.appointments.index') }}" class="text-slate-500 hover:text-slate-700 text-xs font-medium">All Appointments</a>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-xl md:text-2xl font-bold text-slate-900">{{ $appointment->patient_name }}</h1>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $appointment->status_badge }}">
                    {{ ucfirst($appointment->status) }}
                </span>
                @if($appointment->patient)
                    <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="text-xs font-mono font-bold bg-primary-50 text-primary-700 px-2.5 py-1 rounded-lg hover:bg-primary-100">
                        {{ $appointment->patient->patient_id }}
                    </a>
                @endif
            </div>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">
                Assigned Doctor: <strong class="text-slate-800">{{ $appointment->doctor->name ?? 'N/A' }}</strong> ({{ $appointment->doctor->specialization ?? 'Dental Surgeon' }})
                · Visit Date: <strong class="text-slate-800">{{ $appointment->preferred_date->format('l, d M Y') }} at {{ $appointment->preferred_time }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($appointment->patient)
                <a href="{{ route('admin.prescriptions.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}"
                   class="bg-primary-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5 shadow-sm">
                    <i class="fas fa-prescription"></i> Write New Prescription & Follow-Up
                </a>
                <a href="{{ route('admin.treatments.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}"
                   class="bg-primary-600 text-white px-3.5 py-2 rounded-xl font-bold hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5">
                    <i class="fas fa-procedures"></i> Record Treatment
                </a>
                <a href="{{ route('admin.tooth-chart.index', ['patient_id' => $appointment->patient_id]) }}"
                   class="bg-white border border-slate-300 text-slate-800 px-3.5 py-2 rounded-md font-semibold hover:bg-slate-50 transition text-xs inline-flex items-center gap-1.5">
                    <i class="fas fa-tooth text-primary-600"></i> Dental Chart
                </a>
            @endif
            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="bg-amber-500 text-white px-3.5 py-2 rounded-xl font-bold hover:bg-amber-600 transition text-xs inline-flex items-center gap-1.5">
                <i class="fas fa-pen"></i> Edit
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Left 2 Columns: Patient Problem, Doctor Consultation & Follow-Up, Previous History --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- 1. Patient & Current Teeth Problem Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-tooth text-primary-600"></i> Current Visit & Teeth Problem
                </h2>
                <span class="text-xs font-semibold uppercase px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                    {{ str_replace('_', ' ', $appointment->visit_type ?? 'new') }} visit
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div class="bg-amber-50/70 border border-amber-200/80 rounded-xl p-3">
                    <label class="block text-[11px] font-bold text-amber-800 uppercase">Affected Tooth / Area</label>
                    <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $appointment->tooth_number ?: 'Not specified yet' }}</p>
                </div>
                <div class="sm:col-span-2 bg-rose-50/60 border border-rose-200/70 rounded-xl p-3">
                    <label class="block text-[11px] font-bold text-rose-800 uppercase">Chief Dental Complaint / Problem</label>
                    <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $appointment->dental_problem ?: ($appointment->department ?: 'General Consultation') }}</p>
                </div>
            </div>

            @if($appointment->tooth_number)
                <div class="mb-4">
                    @php
                        preg_match_all('/\d+/', (string) $appointment->tooth_number, $toothMatches);
                        $selectedUniversalTooth = implode(',', array_values(array_filter(
                            array_map('intval', $toothMatches[0]),
                            fn ($v) => $v >= 1 && $v <= 32
                        )));
                    @endphp
                    @include('components.universal-tooth-selector', ['records' => $appointment->patient?->toothRecords ?? collect(), 'selectedTooth' => $selectedUniversalTooth, 'interactive' => false, 'alpine' => false])
                </div>
            @endif

            @if($appointment->message)
                <div class="bg-slate-50 rounded-xl p-3.5 mb-4 border border-slate-200/60">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Patient's Reported Symptoms / Notes</label>
                    <p class="text-sm text-slate-800">{{ $appointment->message }}</p>
                </div>
            @endif

            {{-- Medical Alerts from Patient Profile --}}
            @if($appointment->patient)
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold text-slate-500">Medical History Alerts:</span>
                    @if($appointment->patient->is_diabetic)
                        <span class="bg-red-100 text-red-800 font-bold px-2.5 py-0.5 rounded-full"><i class="fas fa-triangle-exclamation"></i> Diabetic</span>
                    @endif
                    @if($appointment->patient->is_smoker)
                        <span class="bg-orange-100 text-orange-800 font-bold px-2.5 py-0.5 rounded-full">Smoker</span>
                    @endif
                    @if($appointment->patient->allergies && strtolower($appointment->patient->allergies) !== 'none' && strtolower($appointment->patient->allergies) !== 'none known')
                        <span class="bg-rose-100 text-rose-800 font-bold px-2.5 py-0.5 rounded-full">Allergy: {{ $appointment->patient->allergies }}</span>
                    @endif
                    @if($appointment->patient->medical_conditions && strtolower($appointment->patient->medical_conditions) !== 'none')
                        <span class="bg-amber-100 text-amber-800 font-semibold px-2.5 py-0.5 rounded-full">{{ $appointment->patient->medical_conditions }}</span>
                    @endif
                    @if($appointment->patient->current_medications && strtolower($appointment->patient->current_medications) !== 'none')
                        <span class="bg-sky-100 text-sky-800 font-semibold px-2.5 py-0.5 rounded-full">Meds: {{ $appointment->patient->current_medications }}</span>
                    @endif
                    <span class="text-slate-500 ml-auto">Blood Group: <strong>{{ $appointment->patient->blood_group_display }}</strong></span>
                </div>
            @endif
        </div>

        {{-- 2. Doctor's Consultation Notes & Next Follow-Up Schedule --}}
        <div class="bg-white rounded-2xl border border-primary-200 shadow-xs p-5" x-data="{
            setFollowUpDays(days) {
                const d = new Date();
                d.setDate(d.getDate() + days);
                this.$refs.followUpInput.value = d.toISOString().split('T')[0];
            }
        }">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-user-doctor text-primary-600"></i> Doctor Examination, Diagnosis & Next Follow-Up
                    </h2>
                    <p class="text-xs text-slate-500">Update tooth findings, clinical notes, and set the next follow-up reminder date for admin</p>
                </div>
                @if($appointment->next_follow_up_date)
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $appointment->follow_up_badge }}">
                        Follow-Up: {{ $appointment->next_follow_up_date->format('d M Y') }} ({{ ucfirst($appointment->follow_up_status) }})
                    </span>
                @endif
            </div>

            <form action="{{ route('admin.appointments.update-consultation', $appointment) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Examined Tooth Number(s)</label>
                        <input type="text" name="tooth_number" value="{{ old('tooth_number', $appointment->tooth_number) }}"
                               placeholder="e.g. #46, #11-#12"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Diagnosis / Teeth Problem</label>
                        <input type="text" name="dental_problem" value="{{ old('dental_problem', $appointment->dental_problem) }}"
                               placeholder="e.g. Irreversible Pulpitis on #46 — 1st Sitting RCT done"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Doctor's Clinical Notes & Procedure Summary</label>
                    <textarea name="clinical_notes" rows="3" placeholder="Record clinical examination, RVG X-ray findings, treatment done today..."
                        class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-primary-500">{{ old('clinical_notes', $appointment->clinical_notes) }}</textarea>
                </div>

                {{-- Next Follow-Up Schedule Box --}}
                <div class="p-4 bg-amber-50/60 border border-amber-200 rounded-xl space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="text-xs font-extrabold text-amber-900 uppercase flex items-center gap-1.5">
                            <i class="fas fa-bell text-amber-600"></i> Patient's Next Follow-Up Schedule (Admin Call Reminder)
                        </label>
                        <div class="flex flex-wrap gap-1">
                            <button type="button" @click="setFollowUpDays(3)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-0.5 rounded font-semibold hover:bg-amber-100">+3 Days</button>
                            <button type="button" @click="setFollowUpDays(5)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-0.5 rounded font-semibold hover:bg-amber-100">+5 Days</button>
                            <button type="button" @click="setFollowUpDays(7)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-0.5 rounded font-semibold hover:bg-amber-100">+7 Days</button>
                            <button type="button" @click="setFollowUpDays(14)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-0.5 rounded font-semibold hover:bg-amber-100">+14 Days</button>
                            <button type="button" @click="setFollowUpDays(30)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-0.5 rounded font-semibold hover:bg-amber-100">+1 Month</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Next Follow-Up Date</label>
                            <input type="date" name="next_follow_up_date" x-ref="followUpInput"
                                   value="{{ old('next_follow_up_date', $appointment->next_follow_up_date?->format('Y-m-d')) }}"
                                   class="w-full border border-slate-300 bg-white rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-medium text-slate-700 mb-1">Next Follow-Up Purpose / Instructions</label>
                            <input type="text" name="follow_up_notes"
                                   value="{{ old('follow_up_notes', $appointment->follow_up_notes) }}"
                                   placeholder="e.g. 2nd sitting RCT obturation / Suture removal / Crown delivery"
                                   class="w-full border border-slate-300 bg-white rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-semibold text-slate-700">Visit Status:</label>
                        <select name="status" class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs font-bold">
                            <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed (Seen by Doctor)</option>
                            <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-primary-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-primary-700 transition text-xs inline-flex items-center gap-1.5 shadow-sm">
                        <i class="fas fa-save"></i> Save Consultation & Follow-Up
                    </button>
                </div>
            </form>
        </div>

        {{-- 3. Patient's Complete Prescription & Treatment History (Current + Previous Visits) --}}
        <div id="history-section" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                         <i class="fas fa-history text-primary-600"></i> Patient's Prescriptions & Treatment History
                    </h2>
                    <p class="text-xs text-slate-500">All past and current prescriptions, medications, and dental procedures for {{ $appointment->patient_name }}</p>
                </div>
                @if($appointment->patient)
                    <div class="flex gap-2">
                        <a href="{{ route('admin.prescriptions.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}"
                           class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-3 py-1.5 rounded-lg text-xs font-bold inline-flex items-center gap-1">
                            <i class="fas fa-plus"></i> New Rx
                        </a>
                        <a href="{{ route('admin.treatments.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}"
                            class="bg-primary-50 text-primary-700 hover:bg-primary-100 px-3 py-1.5 rounded-lg text-xs font-bold inline-flex items-center gap-1">
                            <i class="fas fa-plus"></i> Add Treatment
                        </a>
                    </div>
                @endif
            </div>

            {{-- Prescriptions Timeline --}}
            <div class="mb-6">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3 flex items-center justify-between">
                    <span><i class="fas fa-prescription text-primary-600 mr-1"></i> Prescription Records ({{ $previousPrescriptions->count() }})</span>
                </h3>

                @if($previousPrescriptions->isEmpty())
                    <div class="text-center py-5 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        <p class="text-slate-500 text-xs">No prescriptions recorded yet for this patient.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($previousPrescriptions as $rx)
                            <div class="p-4 rounded-xl border {{ $rx->appointment_id === $appointment->id ? 'border-primary-300 bg-primary-50/30' : 'border-slate-200 bg-white' }}">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900">RX-{{ str_pad($rx->id, 5, '0', STR_PAD_LEFT) }}</span>
                                        @if($rx->appointment_id === $appointment->id)
                                            <span class="bg-primary-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Current Visit</span>
                                        @else
                                            <span class="bg-slate-100 text-slate-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">Previous Visit</span>
                                        @endif
                                        @if($rx->tooth_number)
                                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded">Tooth #{{ $rx->tooth_number }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="text-slate-500">{{ $rx->prescription_date->format('d M Y') }} · {{ $rx->doctor->name ?? 'Doctor' }}</span>
                                        <a href="{{ route('admin.prescriptions.print', $rx) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-bold" title="Print"><i class="fas fa-print"></i> Print</a>
                                        <a href="{{ route('admin.prescriptions.edit', $rx) }}" class="text-amber-600 hover:text-amber-800 font-bold" title="Update Rx"><i class="fas fa-pen"></i> Edit</a>
                                    </div>
                                </div>

                                @if($rx->diagnosis || $rx->notes)
                                    <p class="text-xs text-slate-700 mb-2">
                                        @if($rx->diagnosis)<strong>Diagnosis:</strong> {{ $rx->diagnosis }} · @endif
                                        @if($rx->notes)<span>{{ $rx->notes }}</span>@endif
                                    </p>
                                @endif

                                {{-- Medicine Chips --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 mt-2">
                                    @foreach($rx->items as $med)
                                        <div class="text-xs bg-slate-50 border border-slate-200/80 rounded-lg px-2.5 py-1.5 flex items-center justify-between">
                                            <span class="font-semibold text-slate-800">{{ $med->medicine_name }} {{ $med->dosage }}</span>
                                            <span class="text-slate-500 text-[11px]">{{ $med->frequency }} · {{ $med->duration }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                @if($rx->follow_up_date)
                                    <div class="mt-2 pt-2 border-t border-slate-100 text-xs text-primary-700 font-semibold flex items-center gap-1.5">
                                        <i class="fas fa-calendar-check"></i> Next Follow-Up Prescribed: {{ $rx->follow_up_date->format('d M Y') }}
                                        @if($rx->follow_up_notes) <span class="text-slate-500 font-normal">({{ $rx->follow_up_notes }})</span> @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Treatments Timeline --}}
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3">
                    <i class="fas fa-procedures text-emerald-600 mr-1"></i> Clinical Treatment Records ({{ $previousTreatments->count() }})
                </h3>

                @if($previousTreatments->isEmpty())
                    <div class="text-center py-5 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                        <p class="text-slate-500 text-xs">No clinical treatments recorded yet for this patient.</p>
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($previousTreatments as $treatment)
                            <a href="{{ route('admin.treatments.show', $treatment) }}" class="block p-3.5 rounded-xl border {{ $treatment->appointment_id === $appointment->id ? 'border-emerald-300 bg-emerald-50/20' : 'border-slate-200 hover:bg-slate-50' }} transition">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900">{{ $treatment->treatment_type }}</span>
                                        @if($treatment->tooth_number)
                                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded"><i class="fas fa-tooth"></i> #{{ $treatment->tooth_number }}</span>
                                        @endif
                                    </div>
                                    <span class="text-sm font-extrabold text-emerald-600">৳ {{ number_format($treatment->cost) }}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                                    <span><i class="fas fa-calendar"></i> {{ $treatment->treatment_date->format('d M Y') }}</span>
                                    <span><i class="fas fa-user-md"></i> {{ $treatment->doctor->name ?? 'N/A' }}</span>
                                    @if($treatment->description)<span class="text-slate-700">{{ $treatment->description }}</span>@endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- 4. Invoices for this Appointment --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Billing & Invoices</h2>
                @if($appointment->patient)
                    <a href="{{ route('admin.invoices.create', ['patient_id' => $appointment->patient_id, 'appointment_id' => $appointment->id]) }}" class="bg-primary-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-primary-700 transition inline-flex items-center gap-1">
                        <i class="fas fa-plus"></i> Create Invoice
                    </a>
                @endif
            </div>
            @if($appointment->invoices->isEmpty())
                <p class="text-slate-400 text-xs text-center py-4">No invoices generated for this visit yet.</p>
            @else
                <div class="space-y-2">
                    @foreach($appointment->invoices as $invoice)
                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="block p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-bold text-slate-900 font-mono">{{ $invoice->invoice_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $invoice->status_badge }}">{{ ucfirst($invoice->status) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>Total: ৳ {{ number_format($invoice->total) }} | Paid: ৳ {{ number_format($invoice->paid_amount) }}</span>
                                <span>{{ $invoice->invoice_date->format('d M Y') }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Right Sidebar: Admin Follow-Up Call Control, Dental Chart Summary & Quick Actions --}}
    <div class="space-y-5">
        {{-- Admin Follow-Up Call & Reschedule Widget --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <h2 class="text-base font-bold text-slate-900 mb-3 flex items-center gap-2">
                <i class="fas fa-phone-volume text-amber-600"></i> Admin Follow-Up Reminder
            </h2>

            @if($appointment->next_follow_up_date)
                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 mb-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-amber-900">Next Follow-Up:</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $appointment->follow_up_badge }}">
                            {{ ucfirst($appointment->follow_up_status) }}
                        </span>
                    </div>
                    <p class="text-lg font-extrabold text-slate-900 mt-1">{{ $appointment->next_follow_up_date->format('d M Y (l)') }}</p>
                    @if($appointment->follow_up_notes)
                        <p class="text-xs text-slate-700 mt-1">{{ $appointment->follow_up_notes }}</p>
                    @endif
                    @if($appointment->follow_up_called_at)
                        <p class="text-[11px] text-slate-500 mt-1.5"><i class="fas fa-check text-emerald-600"></i> Last called: {{ $appointment->follow_up_called_at->format('d M Y, h:i A') }}</p>
                    @endif
                </div>

                <div class="space-y-2 mb-4">
                    <a href="tel:{{ $appointment->phone }}" class="w-full flex items-center justify-center gap-2 bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-emerald-700 transition">
                        <i class="fas fa-phone"></i> Call Patient ({{ $appointment->phone }})
                    </a>

                    @if($appointment->follow_up_status !== 'called')
                        <form action="{{ route('admin.appointments.follow-up-called', $appointment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full bg-sky-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-sky-700 transition">
                                <i class="fas fa-phone-check mr-1"></i> Mark as Called & Informed
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Quick Reschedule Form --}}
                <form action="{{ route('admin.appointments.follow-up-reschedule', $appointment) }}" method="POST" class="pt-3 border-t border-slate-100 space-y-2.5">
                    @csrf
                    @method('PATCH')
                    <label class="block text-xs font-bold text-slate-700">Reschedule Follow-Up Date</label>
                    <input type="date" name="next_follow_up_date" value="{{ $appointment->next_follow_up_date->format('Y-m-d') }}" required
                           class="w-full border border-slate-300 rounded-lg px-3 py-1.5 text-xs">
                    <input type="text" name="follow_up_notes" value="{{ $appointment->follow_up_notes }}" placeholder="Reason / note..."
                           class="w-full border border-slate-300 rounded-lg px-3 py-1.5 text-xs">
                    <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="book_appointment" value="1" class="rounded border-slate-300 text-primary-600">
                        <span>Also book confirmed appointment on this date</span>
                    </label>
                    <button type="submit" class="w-full bg-amber-500 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-amber-600 transition">
                        <i class="fas fa-calendar-alt mr-1"></i> Update / Reschedule Follow-Up
                    </button>
                </form>
            @else
                <p class="text-xs text-slate-500 mb-3">No follow-up date is scheduled yet. Set a follow-up date in the Doctor Examination form or when writing a Prescription.</p>
                <a href="tel:{{ $appointment->phone }}" class="w-full flex items-center justify-center gap-2 bg-emerald-50 text-emerald-700 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-emerald-100 transition">
                    <i class="fas fa-phone"></i> Call {{ $appointment->phone }}
                </a>
            @endif
        </div>

        {{-- Recorded Tooth Chart Summary --}}
        @if($appointment->patient)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base font-bold text-slate-900">Dental Chart Findings</h2>
                    <a href="{{ route('admin.tooth-chart.index', ['patient_id' => $appointment->patient_id]) }}" class="text-xs font-bold text-primary-600 hover:underline">
                        Open Chart <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                @if($appointment->patient->toothRecords->isEmpty())
                    <p class="text-xs text-slate-400 py-3 text-center">No tooth conditions marked on chart yet.</p>
                @else
                    <div class="space-y-1.5">
                        @foreach($appointment->patient->toothRecords as $tr)
                            <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 text-xs">
                                <span class="font-bold text-slate-900"><i class="fas fa-tooth text-primary-600 mr-1"></i> Tooth #{{ $tr->tooth_number }}</span>
                                <span class="font-semibold text-amber-800 bg-amber-100 px-2 py-0.5 rounded capitalize">{{ $tr->condition }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- Patient Details Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <h2 class="text-base font-bold text-slate-900 mb-3">Patient Information</h2>
            <dl class="space-y-2 text-xs">
                <div class="flex justify-between"><dt class="text-slate-500">Name</dt><dd class="font-bold text-slate-800">{{ $appointment->patient_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Phone</dt><dd class="font-bold text-primary-600">{{ $appointment->phone }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Age / Gender</dt><dd class="text-slate-800">{{ $appointment->age ?: ($appointment->patient?->age ?: '-') }} yrs / {{ ucfirst($appointment->gender ?: ($appointment->patient?->gender ?: '-')) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Address</dt><dd class="text-slate-800 text-right">{{ $appointment->address ?: ($appointment->patient?->address ?: '-') }}</dd></div>
            </dl>
            @if($appointment->patient)
                <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="mt-4 block w-full text-center bg-slate-100 text-slate-700 hover:bg-slate-200 py-2 rounded-xl text-xs font-bold transition">
                    View Full Patient EHR Profile
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
