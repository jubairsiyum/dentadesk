@extends('layouts.frontend')

@section('title', 'Book Appointment — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicAddress = $contactInfo->address ?? 'EndowTech, Shyamoli Cinema Hall Building, Level-08, Shyamoli Square, Dhaka';
    $preDoctor = old('doctor_id', request('doctor', $doctors->first()->id ?? ''));
    $preService = old('department', request('service', ''));
    $preDate = old('preferred_date', request('date', date('Y-m-d')));
    $preTime = old('preferred_time', '10:30');

    $initialStep = 1;
    if ($errors->has('doctor_id') || $errors->has('department') || $errors->has('dental_problem')) {
        $initialStep = 2;
    } elseif ($errors->has('preferred_date') || $errors->has('preferred_time') || $errors->has('message')) {
        $initialStep = 3;
    }
@endphp

{{-- Light Minimalistic Header --}}
<section class="bg-gradient-to-b from-[#DCEBFA] via-[#EDF5FD] to-[#F4F8FE] border-b border-blue-100 py-10">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="inline-flex items-center gap-2 bg-white border border-sky-200 text-primary-700 text-[11px] font-mono font-semibold px-2.5 py-0.5 rounded mb-2">
            ONLINE APPOINTMENT REGISTRATION · AUTO-LINKS PAST HISTORY
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Patient Appointment Registration</h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-1 max-w-2xl">
            Book your dental visit in three quick steps: patient details, doctor & problem, then your preferred date & time.
        </p>
    </div>
</section>

{{-- Interactive Multi-Step Booking Section --}}
<section id="appointment-form" class="py-14 bg-slate-50/70" x-data="{
    step: {{ $initialStep }},
    totalSteps: 3,
    doctorId: '{{ $preDoctor }}',
    serviceName: @js($preService),
    dentalProblem: @js(old('dental_problem', '')),

    visitType: @js(old('visit_type', 'new')),
    preferredDate: '{{ $preDate }}',
    preferredTime: '{{ $preTime }}',
    patientName: @js(old('patient_name', '')),
    commonProblems: [
        'Severe Toothache / Pain',
        'Cavity / Tooth Decay',
        'Root Canal (RCT) / Cap',
        'Bleeding or Swollen Gums',
        'Wisdom Tooth Pain / Swelling',
        'Broken / Chipped Tooth',
        'Sensitivity to Hot / Cold',
        'Routine Scaling & Polishing',
        'Braces / Teeth Alignment',
        'Follow-up / Check-up Visit'
    ],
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
    doctors: @js($doctors->map(fn($d) => ['id' => (string)$d->id, 'name' => $d->name, 'spec' => $d->specialization, 'hours' => $d->visiting_hours])->values()),
    get selectedDoctor() {
        return this.doctors.find(d => d.id === String(this.doctorId)) || null;
    },
    get timeLabel() {
        const all = [...this.morningSlots, ...this.eveningSlots];
        const found = all.find(s => s.val === this.preferredTime);
        return found ? found.label : (this.preferredTime || 'Not selected');
    },
    validateStep(stepNumber) {
        const panel = this.$refs['step' + stepNumber];
        if (!panel) return true;
        const fields = panel.querySelectorAll('input[required], select[required], textarea[required]');
        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }
        return true;
    },
    goToStep(target) {
        if (target === this.step) return;
        this.step = target;
        this.scrollToFormTop();
    },
    panelHeight: 0,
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
    validateAll() {
        for (let s = 1; s <= this.totalSteps; s++) {
            const panel = this.$refs['step' + s];
            const invalid = panel ? [...panel.querySelectorAll('input[required], select[required], textarea[required]')].find(field => !field.checkValidity()) : null;
            if (invalid) {
                this.step = s;
                this.scrollToFormTop();
                this.$nextTick(() => invalid.reportValidity());
                return false;
            }
        }
        return true;
    },
    nextStep() {
        if (this.step < this.totalSteps && this.validateStep(this.step)) {
            this.step += 1;
            this.scrollToFormTop();
        }
    },
    prevStep() {
        if (this.step > 1) {
            this.step -= 1;
            this.scrollToFormTop();
        }
    },
    scrollToFormTop() {
        this.$nextTick(() => {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.$refs.formCard?.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        });
    }
}">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Multi-Step Booking Form --}}
            <div x-ref="formCard" class="lg:col-span-8 scroll-mt-24 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-8 lg:p-10">
                @if($errors->any())
                    <div class="mb-6 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-700">
                        <i class="fas fa-circle-exclamation mt-0.5 text-red-500"></i>
                        <span>Some details need attention. Please review the highlighted fields below.</span>
                    </div>
                @endif

                {{-- Step Progress --}}
                <div class="mb-7 rounded-xl border border-blue-100 bg-[#F7FBFF] p-4 sm:p-5">
                    <div class="flex items-center">
                        <button type="button" @click="goToStep(1)" :aria-current="step === 1 ? 'step' : null"
                                class="flex cursor-pointer items-center gap-2 rounded-xl border px-4 py-3.5 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                                :class="step === 1 ? 'border-[#1674C8] bg-[#EAF4FD]' : 'border-blue-100 bg-white hover:bg-[#F0F7FD]'">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                                  :class="step >= 1 ? 'bg-[#1674C8] text-white' : 'bg-slate-200 text-slate-500'">1</span>
                            <span class="hidden text-xs font-semibold sm:block" :class="step >= 1 ? 'text-[#155D9F]' : 'text-slate-400'">Patient Details</span>
                        </button>
                        <div class="mx-2 h-px flex-1 transition-colors sm:mx-3" :class="step > 1 ? 'bg-[#1674C8]' : 'bg-slate-200'"></div>
                        <button type="button" @click="goToStep(2)" :aria-current="step === 2 ? 'step' : null"
                                class="flex cursor-pointer items-center gap-2 rounded-xl border px-4 py-3.5 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                                :class="step === 2 ? 'border-[#1674C8] bg-[#EAF4FD]' : 'border-blue-100 bg-white hover:bg-[#F0F7FD]'">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                                  :class="step >= 2 ? 'bg-[#1674C8] text-white' : 'bg-slate-200 text-slate-500'">2</span>
                            <span class="hidden text-xs font-semibold sm:block" :class="step >= 2 ? 'text-[#155D9F]' : 'text-slate-400'">Doctor & Problem</span>
                        </button>
                        <div class="mx-2 h-px flex-1 transition-colors sm:mx-3" :class="step > 2 ? 'bg-[#1674C8]' : 'bg-slate-200'"></div>
                        <button type="button" @click="goToStep(3)" :aria-current="step === 3 ? 'step' : null"
                                class="flex cursor-pointer items-center gap-2 rounded-xl border px-4 py-3.5 text-left transition focus:outline-none focus:ring-2 focus:ring-blue-300"
                                :class="step === 3 ? 'border-[#1674C8] bg-[#EAF4FD]' : 'border-blue-100 bg-white hover:bg-[#F0F7FD]'">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold transition"
                                  :class="step >= 3 ? 'bg-[#1674C8] text-white' : 'bg-slate-200 text-slate-500'">3</span>
                            <span class="hidden text-xs font-semibold sm:block" :class="step >= 3 ? 'text-[#155D9F]' : 'text-slate-400'">Date & Time</span>
                        </button>
                    </div>
                </div>

                <form action="{{ route('appointment.store') }}" method="POST" class="space-y-4" @submit="if (step !== totalSteps || !validateAll()) $event.preventDefault()">
                    @csrf

                    <div class="grid grid-cols-1 items-start -mx-1 -my-1 overflow-hidden px-1 py-1 transition-[height] duration-300 ease-out" :style="`height: ${panelHeight + 8}px`">
                    {{-- Step 1: Patient Details --}}
                    <div x-ref="step1" class="col-start-1 row-start-1 transition-opacity duration-200 ease-out" :class="step === 1 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
                        <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Patient Details</h2>
                                <p class="text-xs text-slate-500">Returning patients: use your registered phone number to auto-link past records.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="patient_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name *</label>
                                <input type="text" name="patient_name" id="patient_name" x-model="patientName"
                                       placeholder="e.g. Md. Rafiqul Islam"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('patient_name') border-red-500 @enderror"
                                       required>
                                @error('patient_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Mobile Number (BD) *</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                       placeholder="017XX-XXXXXX"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('phone') border-red-500 @enderror"
                                       required>
                                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="age" class="block text-xs font-semibold text-slate-700 mb-1.5">Age <span class="text-slate-400 font-normal">(Yrs)</span></label>
                                    <input type="number" name="age" id="age" value="{{ old('age') }}" min="1" max="120"
                                           placeholder="e.g. 32"
                                           class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition">
                                </div>
                                <div>
                                    <label for="gender" class="block text-xs font-semibold text-slate-700 mb-1.5">Gender</label>
                                    <select name="gender" id="gender"
                                            class="w-full border border-slate-300 rounded-xl px-3 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition">
                                        <option value="">Select</option>
                                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="visit_type" class="block text-xs font-semibold text-slate-700 mb-1.5">Visit Type</label>
                                <select name="visit_type" id="visit_type" x-model="visitType"
                                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition">
                                    <option value="new">New Consultation</option>
                                    <option value="follow_up">Follow-Up / Next Sitting</option>
                                    <option value="emergency">Urgent Toothache / Emergency</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address <span class="text-slate-400 font-normal">(Optional)</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       placeholder="name@example.com"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('email') border-red-500 @enderror">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Step 2: Specialist & Tooth Problem --}}
                    <div x-ref="step2" class="col-start-1 row-start-1 transition-opacity duration-200 ease-out" :class="step === 2 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-slate-900">Choose Doctor & Teeth Problem</h2>
                            <p class="text-xs text-slate-500">Pick your preferred BMDC specialist and tell us about your dental concern.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="doctor_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Choose Specialist Doctor *</label>
                                <select name="doctor_id" id="doctor_id" x-model="doctorId"
                                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('doctor_id') border-red-500 @enderror"
                                        required>
                                    <option value="">Choose a doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->name }} — {{ $doctor->specialization }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="department" class="block text-xs font-semibold text-slate-700 mb-1.5">Dental Service / Department</label>
                                <select name="department" id="department" x-model="serviceName"
                                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('department') border-red-500 @enderror">
                                    <option value="">Select a dental service</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                    @endforeach
                                </select>
                                @error('department')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="dental_problem" class="block text-xs font-semibold text-slate-700 mb-1.5">What is the Problem in Your Teeth?</label>
                                <input type="text" name="dental_problem" id="dental_problem" x-model="dentalProblem"
                                       placeholder="Select below or type problem (e.g. Molar pain)"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('dental_problem') border-red-500 @enderror">
                                @error('dental_problem')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            {{-- Quick Problem Chips --}}
                            <div class="md:col-span-2">
                                <p class="text-[11px] font-semibold text-slate-500 mb-2">Quick Select Common Teeth Problems:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="prob in commonProblems" :key="prob">
                                        <button type="button" @click="dentalProblem = prob"
                                                class="px-3 py-1.5 rounded-lg text-xs font-medium border transition"
                                                :class="dentalProblem === prob ? 'bg-primary-600 text-white border-primary-600' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-primary-400'"
                                                x-text="prob"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Step 3: Date, Time & Optional Note --}}
                    <div x-ref="step3" class="col-start-1 row-start-1 transition-opacity duration-200 ease-out" :class="step === 3 ? 'opacity-100' : 'invisible opacity-0 pointer-events-none'">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-slate-900">Preferred Date & Time Slot</h2>
                            <p class="text-xs text-slate-500">Choose a convenient morning or evening chamber slot for your visit.</p>
                        </div>

                        <div class="mb-5 max-w-xs">
                            <label for="preferred_date" class="block text-xs font-semibold text-slate-700 mb-1.5">Select Date *</label>
                            <input type="date" name="preferred_date" id="preferred_date" x-model="preferredDate"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('preferred_date') border-red-500 @enderror"
                                   required>
                            @error('preferred_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <input type="hidden" name="preferred_time" :value="preferredTime" required>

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
                        @error('preferred_time')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror

                        <div class="mt-5">
                            <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">Detailed Symptoms or Previous Treatment Note <span class="text-slate-400 font-normal">(Optional)</span></label>
                            <textarea name="message" id="message" rows="3"
                                      placeholder="e.g. Throbbing pain in lower right molar for 3 days, sensitivity to cold water, or coming for 2nd sitting RCT..."
                                      class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition">{{ old('message') }}</textarea>
                        </div>
                    </div>
                    </div>

                    {{-- Navigation & Submit --}}
                    <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-2.5">
                            <button type="button" x-show="step > 1" x-cloak @click="prevStep()"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-3 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                <i class="fas fa-arrow-left text-[10px]"></i> Back
                            </button>
                            <a href="tel:{{ $clinicPhoneDigits }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-3 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                                <i class="fas fa-phone text-primary-600 text-[11px]"></i> <span class="hidden sm:inline">{{ $clinicPhone }}</span><span class="sm:hidden">Call</span>
                            </a>
                        </div>
                        <div class="flex-1 sm:flex sm:justify-end">
                            <button type="button" x-show="step < totalSteps" x-cloak @click="nextStep()"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#1674C8] px-7 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0D5EA8]">
                                Continue <i class="fas fa-arrow-right text-xs"></i>
                            </button>
                            <button type="submit" x-show="step === totalSteps" x-cloak
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-[#DC2626] px-7 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#B91C1C]">
                                <i class="fas fa-calendar-check"></i>
                                Confirm Appointment Request
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Light Software Live Booking Summary Sidebar --}}
            <div class="lg:col-span-4 space-y-4 sticky top-20">
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-2.5 bg-gradient-to-r from-[#0756A5] via-[#1674C8] to-[#3997DE] px-5 py-4 text-white">
                        <i class="fas fa-clipboard-list text-sm"></i>
                        <h3 class="text-sm font-semibold">Registration Summary</h3>
                    </div>

                    <dl class="divide-y divide-slate-100 px-5 text-xs">
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-600"><i class="fas fa-user text-[11px]"></i></span>
                            <dt class="flex-1 text-slate-500">Patient</dt>
                            <dd class="truncate text-right font-semibold text-slate-900" x-text="patientName || 'Not entered'"></dd>
                        </div>
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-violet-100 text-violet-600"><i class="fas fa-user-doctor text-[11px]"></i></span>
                            <dt class="flex-1 text-slate-500">Doctor</dt>
                            <dd class="truncate text-right font-semibold text-violet-700" x-text="selectedDoctor ? selectedDoctor.name : 'Not selected'"></dd>
                        </div>
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600"><i class="fas fa-tooth text-[11px]"></i></span>
                            <dt class="flex-1 text-slate-500">Problem</dt>
                            <dd class="truncate text-right font-semibold text-slate-900" x-text="dentalProblem || serviceName || 'General Consultation'"></dd>
                        </div>
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600"><i class="fas fa-calendar-day text-[11px]"></i></span>
                            <dt class="flex-1 text-slate-500">Date</dt>
                            <dd class="text-right font-mono font-semibold text-slate-900" x-text="preferredDate || 'Not selected'"></dd>
                        </div>
                        <div class="flex items-center gap-3 py-3">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600"><i class="fas fa-clock text-[11px]"></i></span>
                            <dt class="flex-1 text-slate-500">Time</dt>
                            <dd class="text-right font-mono font-semibold text-emerald-700" x-text="timeLabel"></dd>
                        </div>
                    </dl>

                    <div class="flex items-start gap-2.5 border-t border-slate-100 bg-[#F4F8FD] px-5 py-3 text-xs text-slate-600">
                        <i class="fas fa-location-dot mt-0.5 text-[#1674C8]"></i>
                        <span>{{ $clinicAddress }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div>
                        <p class="text-xs font-semibold text-slate-900">Emergency Toothache</p>
                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $clinicPhone }}</p>
                    </div>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-[#1674C8] text-white transition hover:bg-[#0D5EA8]">
                        <i class="fas fa-phone text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
