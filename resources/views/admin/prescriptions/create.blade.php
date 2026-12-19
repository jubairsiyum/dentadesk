@extends('layouts.admin')

@section('title', 'Write Prescription & Next Follow-Up')

@section('content')
<div class="mb-6">
    <a href="{{ $selectedAppointment ? route('admin.appointments.show', $selectedAppointment) : route('admin.prescriptions.index') }}" class="text-primary-600 hover:text-primary-700 text-xs font-semibold inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> {{ $selectedAppointment ? 'Back to Consultation' : 'Back to Prescriptions' }}
    </a>
    <h1 class="text-xl md:text-2xl font-bold text-slate-900">Write Doctor Prescription & Next Follow-Up</h1>
    <p class="text-slate-500 text-sm">Record diagnosis, prescribed medications, and schedule the patient's next follow-up date</p>
</div>

@php
    // Pre-selected teeth may come from the dental chart (?tooth=19), a linked
    // appointment ("#3, #14"), or old input — normalize all of them to a list.
    preg_match_all('/\d+/', (string) old('tooth_number', $selectedTooth ?: ($selectedAppointment?->tooth_number ?? '')), $initMatches);
    $initTeeth = array_values(array_map('strval', array_filter(
        array_map('intval', $initMatches[0]),
        fn ($v) => $v >= 1 && $v <= 32
    )));
@endphp
<form action="{{ route('admin.prescriptions.store') }}" method="POST" id="prescription-form" x-data="{
    toothNumbers: @js($initTeeth),
    lastTooth: @js($initTeeth ? end($initTeeth) : ''),
    toggleTooth(n) {
        const i = this.toothNumbers.indexOf(n);
        if (i === -1) {
            this.toothNumbers.push(n);
            this.toothNumbers.sort((a, b) => a - b);
            this.lastTooth = n;
        } else {
            this.toothNumbers.splice(i, 1);
        }
    },
    setFollowUpDays(days) {
        const d = new Date();
        d.setDate(d.getDate() + days);
        this.$refs.followUpDate.value = d.toISOString().split('T')[0];
    }
}">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 lg:h-[calc(100vh_-_14rem)]">
        <div class="lg:col-span-2 space-y-5 lg:min-h-0 lg:overflow-y-auto lg:pr-1">
            {{-- Basic Information & Diagnosis --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                <h2 class="text-base font-bold text-slate-900 mb-4">Patient, Doctor & Dental Diagnosis</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="patient_id" class="block text-xs font-semibold text-slate-700 mb-1">Patient <span class="text-red-500">*</span></label>
                        <select name="patient_id" id="patient_id" required
                                onchange="window.location.href='{{ route('admin.prescriptions.create') }}?patient_id=' + this.value + '{{ $selectedAppointmentId ? '&appointment_id='.$selectedAppointmentId : '' }}'"
                                class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 @error('patient_id') border-red-500 @enderror">
                            <option value="">Select Patient</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', $selectedPatientId) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->patient_id }} — {{ $patient->name }} ({{ $patient->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="doctor_id" class="block text-xs font-semibold text-slate-700 mb-1">Prescribing Doctor <span class="text-red-500">*</span></label>
                        <select name="doctor_id" id="doctor_id" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 @error('doctor_id') border-red-500 @enderror">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ old('doctor_id', $selectedAppointment?->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="appointment_id" class="block text-xs font-semibold text-slate-700 mb-1">Linked Appointment</label>
                        <select name="appointment_id" id="appointment_id" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                            <option value="">Select Appointment (optional)</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}" {{ old('appointment_id', $selectedAppointmentId) == $appointment->id ? 'selected' : '' }}>
                                    {{ $appointment->preferred_date->format('d M Y') }} — {{ $appointment->patient_name }} ({{ $appointment->doctor->name ?? '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="prescription_date" class="block text-xs font-semibold text-slate-700 mb-1">Prescription Date <span class="text-red-500">*</span></label>
                        <input type="date" name="prescription_date" id="prescription_date" value="{{ old('prescription_date', date('Y-m-d')) }}" required
                            class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div class="sm:col-span-2">
                        <input type="hidden" name="tooth_number" id="tooth_number" :value="toothNumbers.join(', ')">
                        @include('components.universal-tooth-selector', ['records' => $selectedPatient?->toothRecords ?? collect(), 'selectedTooth' => old('tooth_number', $selectedTooth ?: ($selectedAppointment?->tooth_number ?? '')), 'interactive' => true, 'alpine' => true, 'multi' => true])
                    </div>

                    <div class="sm:col-span-2">
                        <label for="diagnosis" class="block text-xs font-semibold text-slate-700 mb-1">Diagnosis / Teeth Problem</label>
                        <input type="text" name="diagnosis" id="diagnosis" value="{{ old('diagnosis', $selectedAppointment?->dental_problem) }}"
                            placeholder="e.g. Acute Apical Periodontitis on #46 — 1st Sitting Rotary RCT completed"
                            class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Clinical Advice / Post-Op Instructions</label>
                        <textarea name="notes" id="notes" rows="2" placeholder="e.g. Avoid chewing hard food on right side. Warm saline rinse 3 times daily..."
                            class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-primary-500">{{ old('notes', $selectedAppointment?->clinical_notes) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Medicine Items --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Prescribed Medications (Rx)</h2>
                    <button type="button" onclick="addMedicineRow()" class="bg-primary-50 text-primary-700 px-3 py-1.5 rounded-lg font-bold hover:bg-primary-100 transition text-xs inline-flex items-center gap-1.5">
                        <i class="fas fa-plus text-xs"></i> Add Medicine
                    </button>
                </div>
                <div id="medicine-items" class="space-y-3">
                    <div class="medicine-row grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-3.5 bg-slate-50 border border-slate-200/70 rounded-xl relative" data-index="0">
                        <div class="sm:col-span-2 lg:col-span-1">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Medicine Name <span class="text-red-500">*</span></label>
                            <input type="text" name="items[0][medicine_name]" required placeholder="e.g. Tab. Moxacil 500mg"
                                class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Dosage</label>
                            <input type="text" name="items[0][dosage]" placeholder="e.g. 500mg"
                                class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Frequency</label>
                            <input type="text" name="items[0][frequency]" placeholder="e.g. 1+0+1"
                                class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Duration</label>
                            <input type="text" name="items[0][duration]" placeholder="e.g. 5 Days"
                                class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="button" onclick="removeMedicineRow(this)" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm" title="Remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Instructions</label>
                            <input type="text" name="items[0][instructions]" placeholder="e.g. After meal"
                                class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                </div>
                <p id="items-error" class="text-red-500 text-xs mt-2 hidden">At least one medicine item is required.</p>
                @error('items')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

        </div>

        {{-- Right Column: Follow-Up Reminder + Submit Actions (sticky) + Patient's Previous Prescriptions & Treatment History --}}
        <div class="flex flex-col gap-5 lg:min-h-0">
            <div class="space-y-5 shrink-0">
            {{-- Next Follow-Up Schedule (Admin Reminder Trigger) --}}
            <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-5">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="text-sm font-bold text-amber-950 flex items-center gap-2">
                        <span class="w-7 h-7 bg-amber-500 text-white flex items-center justify-center"><i class="fas fa-bell text-xs"></i></span>
                        Next Follow-Up
                    </h2>
                    <div class="flex gap-1">
                        <button type="button" @click="setFollowUpDays(3)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-1 font-bold hover:bg-amber-100">+3d</button>
                        <button type="button" @click="setFollowUpDays(5)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-1 font-bold hover:bg-amber-100">+5d</button>
                        <button type="button" @click="setFollowUpDays(7)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-1 font-bold hover:bg-amber-100">+7d</button>
                        <button type="button" @click="setFollowUpDays(14)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-1 font-bold hover:bg-amber-100">+14d</button>
                        <button type="button" @click="setFollowUpDays(30)" class="text-[11px] bg-white border border-amber-300 text-amber-800 px-2 py-1 font-bold hover:bg-amber-100">+1M</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="follow_up_date" class="block text-xs font-semibold text-slate-800 mb-1">Next Follow-Up Date</label>
                        <input type="date" name="follow_up_date" id="follow_up_date" x-ref="followUpDate"
                               value="{{ old('follow_up_date', $selectedAppointment?->next_follow_up_date?->format('Y-m-d')) }}"
                               class="w-full border border-amber-300 bg-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label for="follow_up_notes" class="block text-xs font-semibold text-slate-800 mb-1">Next Follow-Up Purpose / Instructions</label>
                        <input type="text" name="follow_up_notes" id="follow_up_notes"
                               value="{{ old('follow_up_notes', $selectedAppointment?->follow_up_notes) }}"
                               placeholder="e.g. 2nd sitting RCT obturation / Suture removal / Crown trial"
                               class="w-full border border-amber-300 bg-white rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                <h2 class="text-base font-bold text-slate-900 mb-3">Save & Print</h2>
                <div class="space-y-2.5">
                    <button type="submit" class="w-full bg-primary-600 text-white px-4 py-3 rounded-xl font-bold hover:bg-primary-700 transition text-sm shadow-sm">
                        <i class="fas fa-save mr-1"></i> Save Prescription & Follow-Up
                    </button>
                    <a href="{{ route('admin.prescriptions.index') }}" class="block w-full text-center bg-slate-100 text-slate-700 px-4 py-2.5 rounded-xl font-semibold hover:bg-slate-200 transition text-xs">
                        Cancel
                    </a>
                </div>
            </div>

            </div>

            {{-- Patient Previous Prescriptions & Treatments Reference Panel --}}
            <div x-data="{ expanded: false }" @keydown.escape.window="expanded = false" :class="expanded ? 'fixed inset-0 m-auto z-50 w-[min(60rem,calc(100vw_-_3rem))] h-[calc(100vh_-_3rem)] shadow-2xl p-8' : 'flex-1 min-h-0'" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col overflow-hidden">
                <div class="flex items-center justify-between gap-2 mb-1 flex-shrink-0">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-history text-primary-600"></i> Patient's Past History
                    </h2>
                    <button type="button" @click="expanded = !expanded" class="text-[11px] font-bold text-primary-700 bg-primary-50 hover:bg-primary-100 px-2.5 py-1 rounded-lg inline-flex items-center gap-1.5">
                        <i class="fas" :class="expanded ? 'fa-compress' : 'fa-expand'"></i>
                        <span x-text="expanded ? 'Close' : 'Expand'"></span>
                    </button>
                </div>
                <div class="flex-1 min-h-0 overflow-y-auto pr-1">

                @if($selectedPatient)
                    <p class="text-xs text-slate-500 mb-3">{{ $selectedPatient->name }} ({{ $selectedPatient->patient_id }})</p>

                    {{-- Medical Alerts --}}
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @if($selectedPatient->is_diabetic)
                            <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Diabetic</span>
                        @endif
                        @if($selectedPatient->allergies && strtolower($selectedPatient->allergies) !== 'none')
                            <span class="bg-rose-100 text-rose-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Allergy: {{ $selectedPatient->allergies }}</span>
                        @endif
                        @if($selectedPatient->current_medications && strtolower($selectedPatient->current_medications) !== 'none')
                            <span class="bg-sky-100 text-sky-800 text-[10px] font-semibold px-2 py-0.5 rounded-full">Meds: {{ $selectedPatient->current_medications }}</span>
                        @endif
                    </div>

                    {{-- Past Prescriptions --}}
                    <div class="mb-4">
                        <h3 class="text-[11px] font-extrabold text-slate-500 uppercase mb-2">Previous Prescriptions ({{ $selectedPatient->prescriptions->count() }})</h3>
                        @forelse($selectedPatient->prescriptions->take(4) as $prevRx)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 mb-2 text-xs">
                                <div class="flex items-center justify-between font-bold text-slate-800">
                                    <span>{{ $prevRx->prescription_date->format('d M Y') }}</span>
                                    <a href="{{ route('admin.prescriptions.show', $prevRx) }}" target="_blank" class="text-primary-600 hover:underline text-[11px]">View</a>
                                </div>
                                @if($prevRx->diagnosis)
                                    <p class="text-[11px] text-slate-600 mt-0.5">{{ $prevRx->diagnosis }}</p>
                                @endif
                                <p class="text-[11px] text-slate-500 mt-1">
                                    @foreach($prevRx->items as $it)
                                        {{ $it->medicine_name }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No previous prescriptions.</p>
                        @endforelse
                    </div>

                    {{-- Past Treatments --}}
                    <div>
                        <h3 class="text-[11px] font-extrabold text-slate-500 uppercase mb-2">Previous Treatments ({{ $selectedPatient->treatments->count() }})</h3>
                        @forelse($selectedPatient->treatments->take(4) as $prevTx)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 mb-2 text-xs">
                                <div class="flex items-center justify-between font-bold text-slate-800">
                                    <span>{{ $prevTx->treatment_type }}</span>
                                    @if($prevTx->tooth_number)
                                        <span class="text-amber-700">#{{ $prevTx->tooth_number }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $prevTx->treatment_date->format('d M Y') }} · {{ $prevTx->doctor->name ?? '' }}</p>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No previous treatments.</p>
                        @endforelse
                    </div>
                @else
                    <p class="text-xs text-slate-400 py-4">Select a patient above to view their previous prescriptions, allergies, and dental treatment history.</p>
                @endif
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    let medicineIndex = 1;

    function addMedicineRow() {
        const container = document.getElementById('medicine-items');
        const html = `
            <div class="medicine-row grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 p-3.5 bg-slate-50 border border-slate-200/70 rounded-xl relative" data-index="${medicineIndex}">
                <div class="sm:col-span-2 lg:col-span-1">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Medicine Name <span class="text-red-500">*</span></label>
                    <input type="text" name="items[${medicineIndex}][medicine_name]" required placeholder="e.g. Tab. Napa Extend"
                        class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dosage</label>
                    <input type="text" name="items[${medicineIndex}][dosage]" placeholder="e.g. 665mg"
                        class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Frequency</label>
                    <input type="text" name="items[${medicineIndex}][frequency]" placeholder="e.g. 1+0+1"
                        class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Duration</label>
                    <input type="text" name="items[${medicineIndex}][duration]" placeholder="e.g. 5 Days"
                        class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="flex items-end">
                    <button type="button" onclick="removeMedicineRow(this)" class="w-full bg-red-50 text-red-700 px-3 py-2 rounded-lg font-medium hover:bg-red-100 transition text-sm" title="Remove">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="sm:col-span-2 lg:col-span-5">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Instructions</label>
                    <input type="text" name="items[${medicineIndex}][instructions]" placeholder="e.g. After meal"
                        class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        medicineIndex++;
        document.getElementById('items-error').classList.add('hidden');
    }

    function removeMedicineRow(btn) {
        const container = document.getElementById('medicine-items');
        const rows = container.querySelectorAll('.medicine-row');
        if (rows.length <= 1) {
            Swal.fire({
                icon: 'warning',
                title: 'Cannot Remove',
                text: 'At least one medicine item is required.',
                confirmButtonColor: '#0d9488',
            });
            return;
        }
        btn.closest('.medicine-row').remove();
    }
</script>
@endpush
@endsection
