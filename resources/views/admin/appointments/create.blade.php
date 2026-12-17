@extends('layouts.admin')

@section('title', 'New Appointment')

@section('content')
@php
    $initialStep = 1;
    if ($errors->hasAny(['doctor_id', 'department', 'dental_problem', 'tooth_number', 'message'])) {
        $initialStep = 2;
    } elseif ($errors->hasAny(['preferred_date', 'preferred_time', 'visit_type', 'status'])) {
        $initialStep = 3;
    }
@endphp

<div class="mb-6 md:mb-8">
    <a href="{{ route('admin.appointments.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium inline-flex items-center gap-1 mb-2">
        <i class="fas fa-arrow-left"></i> Back to Appointments
    </a>
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">New Appointment</h1>
    <p class="text-gray-600 text-sm">Create a new patient appointment</p>
</div>

<form action="{{ route('admin.appointments.store') }}" method="POST" class="grid grid-cols-1 items-start gap-4 md:gap-6 lg:grid-cols-3"
    x-data="{
        step: {{ $initialStep }},
        totalSteps: 3,
        panelHeight: 0,
        preferredTime: '{{ old('preferred_time', '10:30') }}',
        morningSlots: [
            { val: '10:00', label: '10:00 AM' },
            { val: '10:30', label: '10:30 AM' },
            { val: '11:00', label: '11:00 AM' },
            { val: '11:30', label: '11:30 AM' },
            { val: '12:00', label: '12:00 PM' },
            { val: '12:30', label: '12:30 PM' },
            { val: '13:00', label: '1:00 PM' },
            { val: '13:30', label: '1:30 PM' }
        ],
        eveningSlots: [
            { val: '16:30', label: '4:30 PM' },
            { val: '17:00', label: '5:00 PM' },
            { val: '17:30', label: '5:30 PM' },
            { val: '18:00', label: '6:00 PM' },
            { val: '18:30', label: '6:30 PM' },
            { val: '19:00', label: '7:00 PM' },
            { val: '19:30', label: '7:30 PM' },
            { val: '20:00', label: '8:00 PM' }
        ],
        init() {
            this.$watch('step', () => this.syncHeight());
            const observer = new ResizeObserver(() => this.syncHeight());
            for (let s = 1; s <= this.totalSteps; s++) observer.observe(this.$refs['step' + s]);
            this.syncHeight();
        },
        syncHeight() {
            this.$nextTick(() => {
                const panel = this.$refs['step' + this.step];
                if (panel) this.panelHeight = panel.offsetHeight;
            });
        },
        goToStep(target) {
            this.step = target;
        },
        validateStep(stepNumber) {
            const panel = this.$refs['step' + stepNumber];
            const invalid = panel ? [...panel.querySelectorAll('input[required], select[required], textarea[required]')].find(field => !field.checkValidity()) : null;
            if (invalid) {
                this.warn(stepNumber, invalid);
                return false;
            }
            if (stepNumber === 3 && !this.preferredTime) {
                this.warn(stepNumber, null, 'Please select a time slot.');
                return false;
            }
            return true;
        },
        warn(stepNumber, field, message) {
            this.step = stepNumber;
            this.$nextTick(() => {
                const label = field?.labels?.[0]?.textContent.replace('*', '').trim();
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing information',
                    text: message || (label ? label + ' is required.' : 'Please fill in all required fields.'),
                    confirmButtonColor: '#1674c8',
                });
                field?.focus();
            });
        },
        handleSubmit(event) {
            event.preventDefault();
            if (this.step !== this.totalSteps || !this.validateAll()) return;
            Swal.fire({
                icon: 'question',
                title: 'Create appointment?',
                text: 'Please confirm the booking details.',
                showCancelButton: true,
                confirmButtonColor: '#1674c8',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Create',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) this.$el.submit();
            });
        },
        validateAll() {
            for (let s = 1; s <= this.totalSteps; s++) {
                if (!this.validateStep(s)) return false;
            }
            return true;
        },
        nextStep() {
            if (this.step < this.totalSteps && this.validateStep(this.step)) this.step += 1;
        },
        prevStep() {
            if (this.step > 1) this.step -= 1;
        }
    }"
    @submit="handleSubmit($event)">
    @csrf

    <div class="space-y-6 lg:col-span-2">
    {{-- Step Progress --}}
    <div class="rounded-xl border border-blue-100 bg-white p-3 shadow-sm md:p-4">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <button type="button" @click="goToStep(1)"
                class="flex items-center gap-3 rounded-lg border px-4 py-3 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                :class="step === 1 ? 'border-primary-600 bg-primary-50' : 'border-gray-200 bg-white hover:bg-gray-50'">
                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                    :class="step >= 1 ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-500'">1</span>
                <span class="text-sm font-semibold" :class="step >= 1 ? 'text-primary-700' : 'text-gray-400'">Patient</span>
            </button>
            <button type="button" @click="goToStep(2)"
                class="flex items-center gap-3 rounded-lg border px-4 py-3 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                :class="step === 2 ? 'border-primary-600 bg-primary-50' : 'border-gray-200 bg-white hover:bg-gray-50'">
                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                    :class="step >= 2 ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-500'">2</span>
                <span class="text-sm font-semibold" :class="step >= 2 ? 'text-primary-700' : 'text-gray-400'">Doctor & Problem</span>
            </button>
            <button type="button" @click="goToStep(3)"
                class="flex items-center gap-3 rounded-lg border px-4 py-3 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                :class="step === 3 ? 'border-primary-600 bg-primary-50' : 'border-gray-200 bg-white hover:bg-gray-50'">
                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                    :class="step >= 3 ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-500'">3</span>
                <span class="text-sm font-semibold" :class="step >= 3 ? 'text-primary-700' : 'text-gray-400'">Date & Time</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 items-start -mx-1 -my-1 overflow-hidden px-1 py-1 transition-[height] duration-300 ease-out" :style="`height: ${panelHeight + 8}px`">

        {{-- Step 1: Patient --}}
        <div x-ref="step1" class="col-start-1 row-start-1 space-y-4 transition-opacity duration-200 ease-out" :class="step === 1 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Patient Selection</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Existing Patient</label>
                        <div class="relative" id="patient-search-wrapper">
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" id="patient_search" placeholder="Search by name, phone, or patient ID..."
                                    class="w-full border border-gray-300 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                                    autocomplete="off" onfocus="showPatientDropdown()" oninput="filterPatients()">
                                <button type="button" id="patient_clear_btn" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden" onclick="clearPatientSearch()">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                            <input type="hidden" name="patient_id" id="patient_id" value="{{ old('patient_id', $selectedPatientId) }}">
                            <div id="patient_dropdown" class="absolute z-20 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden">
                                @forelse($patients as $patient)
                                    <div class="patient-option px-4 py-3 hover:bg-primary-50 cursor-pointer border-b border-gray-100 last:border-0 transition"
                                        data-id="{{ $patient->id }}"
                                        data-name="{{ $patient->name }}"
                                        data-phone="{{ $patient->phone }}"
                                        data-email="{{ $patient->email ?? '' }}"
                                        data-gender="{{ $patient->gender ?? '' }}"
                                        data-dob="{{ $patient->date_of_birth?->format('Y-m-d') ?? '' }}"
                                        data-address="{{ $patient->address ?? '' }}"
                                        data-search="{{ strtolower($patient->patient_id . ' ' . $patient->name . ' ' . $patient->phone . ' ' . ($patient->email ?? '')) }}"
                                        onclick="selectPatient(this)">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="text-xs font-mono text-primary-600">{{ $patient->patient_id }}</span>
                                                <p class="text-sm font-medium text-gray-900">{{ $patient->name }}</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $patient->phone }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-4 py-3 text-sm text-gray-500 text-center">No patients registered yet.</div>
                                @endforelse
                            </div>
                        </div>
                        <div id="selected-patient-display" class="mt-2 hidden">
                            <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-3 py-1.5 rounded-lg text-sm">
                                <i class="fas fa-user-check"></i>
                                <span id="selected-patient-text"></span>
                                <button type="button" onclick="clearPatientSelection()" class="ml-1 hover:text-primary-900"><i class="fas fa-times text-xs"></i></button>
                            </div>
                        </div>
                        @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="create_new_patient" id="create_new_patient" value="1" {{ old('create_new_patient') ? 'checked' : '' }} onchange="toggleNewPatientFields()" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <span class="text-sm font-medium text-gray-700">Create new patient record</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6" id="patient-details-section">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Patient Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="patient_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="patient_name" id="patient_name" value="{{ old('patient_name') }}" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('patient_name') border-red-500 @enderror">
                        @error('patient_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('phone') border-red-500 @enderror">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                        <select name="gender" id="gender" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('gender') border-red-500 @enderror">
                            <option value="">Select</option>
                            <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('date_of_birth') border-red-500 @enderror">
                        @error('date_of_birth')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <textarea name="address" id="address" rows="2"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                        @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Step 2: Doctor & Problem --}}
        <div x-ref="step2" class="col-start-1 row-start-1 transition-opacity duration-200 ease-out" :class="step === 2 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Doctor & Teeth Problem</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-1">Assign Doctor <span class="text-red-500">*</span></label>
                        <select name="doctor_id" id="doctor_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('doctor_id') border-red-500 @enderror">
                            <option value="">Select Doctor</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} — {{ $doctor->specialization }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-1">Dental Service</label>
                        <input type="text" name="department" id="department" list="service-list" value="{{ old('department') }}" placeholder="Select or type service..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('department') border-red-500 @enderror">
                        <datalist id="service-list">
                            @foreach($services ?? [] as $svc)
                                <option value="{{ $svc->title }}">
                            @endforeach
                        </datalist>
                        @error('department')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="dental_problem" class="block text-sm font-medium text-gray-700 mb-1">Teeth Problem / Chief Complaint</label>
                        <input type="text" name="dental_problem" id="dental_problem" value="{{ old('dental_problem') }}" placeholder="e.g. Severe pain in lower right molar, Cavity, Scaling..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('dental_problem') border-red-500 @enderror">
                        @error('dental_problem')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tooth_number" class="block text-sm font-medium text-gray-700 mb-1">Affected Tooth / Area</label>
                        <input type="text" name="tooth_number" id="tooth_number" value="{{ old('tooth_number') }}" placeholder="e.g. #46, #11-#12, Lower Right Molar..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('tooth_number') border-red-500 @enderror">
                        @error('tooth_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Symptoms / Patient Notes</label>
                        <textarea name="message" id="message" rows="3" placeholder="Additional details about the patient's dental complaint..."
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Step 3: Date & Time --}}
        <div x-ref="step3" class="col-start-1 row-start-1 transition-opacity duration-200 ease-out" :class="step === 3 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
            <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
                <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Date & Time</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="preferred_date" class="block text-sm font-medium text-gray-700 mb-1">Appointment Date <span class="text-red-500">*</span></label>
                        <input type="date" name="preferred_date" id="preferred_date" value="{{ old('preferred_date', request('date', date('Y-m-d'))) }}" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('preferred_date') border-red-500 @enderror">
                        @error('preferred_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Time Slot <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-xl border border-blue-100 bg-[#F7FBFF] p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-1.5">
                                    <i class="fas fa-sun text-amber-500"></i> Morning Chamber
                                </p>
                                <div class="grid grid-cols-2 gap-2">
                                    <template x-for="slot in morningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                            class="py-2.5 px-2 rounded-lg text-xs font-bold border transition"
                                            :class="preferredTime === slot.val ? 'bg-primary-600 text-white border-primary-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-primary-400 hover:bg-primary-50/40'"
                                            x-text="slot.label"></button>
                                    </template>
                                </div>
                                <p class="mt-2 text-[10px] text-slate-400">10:00 AM – 2:00 PM</p>
                            </div>
                            <div class="rounded-xl border border-blue-100 bg-[#F7FBFF] p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-1.5">
                                    <i class="fas fa-moon text-primary-500"></i> Evening Chamber
                                </p>
                                <div class="grid grid-cols-2 gap-2">
                                    <template x-for="slot in eveningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                            class="py-2.5 px-2 rounded-lg text-xs font-bold border transition"
                                            :class="preferredTime === slot.val ? 'bg-primary-600 text-white border-primary-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-primary-400 hover:bg-primary-50/40'"
                                            x-text="slot.label"></button>
                                    </template>
                                </div>
                                <p class="mt-2 text-[10px] text-slate-400">4:30 PM – 8:30 PM</p>
                            </div>
                        </div>
                        <input type="hidden" name="preferred_time" :value="preferredTime">
                        @error('preferred_time')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="visit_type" class="block text-sm font-medium text-gray-700 mb-1">Visit Type</label>
                        <select name="visit_type" id="visit_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                            <option value="new" {{ old('visit_type', 'new') === 'new' ? 'selected' : '' }}>New Visit</option>
                            <option value="follow_up" {{ old('visit_type') === 'follow_up' ? 'selected' : '' }}>Follow-Up Sitting</option>
                            <option value="emergency" {{ old('visit_type') === 'emergency' ? 'selected' : '' }}>Emergency Toothache</option>
                        </select>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('status') border-red-500 @enderror">
                            <option value="confirmed" {{ old('status', 'confirmed') === 'confirmed' ? 'selected' : '' }}>Confirmed (Daily Register)</option>
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    {{-- Actions --}}
    <div class="lg:col-span-1 lg:sticky lg:top-20">
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Actions</h2>
            <div class="space-y-2">
                <button type="button" x-show="step < totalSteps" x-cloak @click="nextStep()"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 transition">
                    Continue <i class="fas fa-arrow-right text-xs"></i>
                </button>
                <button type="submit" x-show="step === totalSteps" x-cloak
                    class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-primary-700 transition">
                    <i class="fas fa-save text-xs"></i> Create Appointment
                </button>
                <button type="button" x-show="step > 1" x-cloak @click="prevStep()"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    <i class="fas fa-arrow-left text-xs"></i> Back
                </button>
                <a href="{{ route('admin.appointments.index') }}" class="block w-full text-center rounded-lg bg-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-300 transition">Cancel</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    function filterPatients() {
        const query = document.getElementById('patient_search').value.toLowerCase().trim();
        const dropdown = document.getElementById('patient_dropdown');
        const options = dropdown.querySelectorAll('.patient-option');
        const clearBtn = document.getElementById('patient_clear_btn');

        clearBtn.classList.toggle('hidden', query === '');

        let hasVisible = false;
        options.forEach(option => {
            const match = option.dataset.search.includes(query);
            option.classList.toggle('hidden', !match);
            if (match) hasVisible = true;
        });

        dropdown.classList.toggle('hidden', !hasVisible && query === '');
        if (query !== '') dropdown.classList.remove('hidden');
    }

    function showPatientDropdown() {
        const query = document.getElementById('patient_search').value.toLowerCase().trim();
        if (query) {
            document.getElementById('patient_dropdown').classList.remove('hidden');
        }
    }

    function selectPatient(el) {
        document.getElementById('patient_id').value = el.dataset.id;
        document.getElementById('patient_search').value = el.dataset.name;
        document.getElementById('patient_dropdown').classList.add('hidden');

        document.getElementById('selected-patient-text').textContent = el.dataset.id + ' — ' + el.dataset.name + ' (' + el.dataset.phone + ')';
        document.getElementById('selected-patient-display').classList.remove('hidden');
        document.getElementById('patient_search').classList.add('hidden');
        document.getElementById('patient_clear_btn').classList.add('hidden');

        document.getElementById('create_new_patient').checked = false;
        document.getElementById('patient_name').value = el.dataset.name || '';
        document.getElementById('phone').value = el.dataset.phone || '';
        document.getElementById('email').value = el.dataset.email || '';
        document.getElementById('gender').value = el.dataset.gender || '';
        document.getElementById('date_of_birth').value = el.dataset.dob || '';
        document.getElementById('address').value = el.dataset.address || '';
    }

    function clearPatientSelection() {
        document.getElementById('patient_id').value = '';
        document.getElementById('selected-patient-display').classList.add('hidden');
        document.getElementById('patient_search').classList.remove('hidden');
        document.getElementById('patient_search').value = '';
        document.getElementById('patient_search').focus();

        document.getElementById('patient_name').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('email').value = '';
        document.getElementById('gender').value = '';
        document.getElementById('date_of_birth').value = '';
        document.getElementById('address').value = '';
    }

    function clearPatientSearch() {
        document.getElementById('patient_search').value = '';
        document.getElementById('patient_clear_btn').classList.add('hidden');
        if (document.getElementById('patient_id').value) {
            clearPatientSelection();
        }
    }

    function toggleNewPatientFields() {
        const isNew = document.getElementById('create_new_patient').checked;

        if (isNew) {
            clearPatientSelection();
        }
    }

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('patient-search-wrapper');
        if (!wrapper.contains(e.target)) {
            document.getElementById('patient_dropdown').classList.add('hidden');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Please check the form', text: 'Some details need attention. Please review the highlighted fields.', confirmButtonColor: '#1674c8' });
        @endif
        @if(old('patient_id', $selectedPatientId))
            (function() {
                const dropdown = document.getElementById('patient_dropdown');
                const selected = dropdown.querySelector('[data-id="{{ old('patient_id', $selectedPatientId) }}"]');
                if (selected) selectPatient(selected);
            })();
        @endif
        toggleNewPatientFields();
    });
</script>
@endpush
@endsection
