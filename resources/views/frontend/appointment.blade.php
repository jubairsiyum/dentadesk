@extends('layouts.frontend')

@section('title', 'Book Appointment — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
    $preDoctor = old('doctor_id', request('doctor', $doctors->first()->id ?? ''));
    $preService = old('department', request('service', ''));
    $preDate = old('preferred_date', request('date', date('Y-m-d')));
    $preTime = old('preferred_time', '10:30');
@endphp

{{-- Light Minimalistic Header --}}
<section class="bg-gradient-to-b from-[#EBF4FA] to-white border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2 bg-white border border-sky-200 text-primary-700 text-[11px] font-mono font-semibold px-2.5 py-0.5 rounded mb-2">
            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
            ONLINE APPOINTMENT REGISTRATION · AUTO-LINKS PAST HISTORY
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Patient Appointment Registration</h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-1 max-w-2xl">
            Select your specialist doctor, specify your teeth problem, and choose a convenient morning or evening chamber slot.
        </p>
    </div>
</section>

{{-- Interactive Booking Section --}}
<section id="appointment-form" class="py-14 bg-slate-50/70" x-data="{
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
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Booking Form --}}
            <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-10">
                <form action="{{ route('appointment.store') }}" method="POST" class="space-y-8">
                    @csrf

                    {{-- Step 1: Patient Info --}}
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-primary-600 text-white text-xs font-bold flex items-center justify-center">1</span>
                                <h2 class="text-lg font-bold text-slate-900">Patient Details</h2>
                            </div>
                            <span class="text-xs text-slate-500 hidden sm:inline">Returning patients: enter your registered phone number</span>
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
                    <div class="pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-7 h-7 rounded-lg bg-primary-600 text-white text-xs font-bold flex items-center justify-center">2</span>
                            <h2 class="text-lg font-bold text-slate-900">Choose Doctor & Teeth Problem</h2>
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

                            <div>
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

                    {{-- Step 3: Interactive Date & Time Slot Picker --}}
                    <div class="pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-7 h-7 rounded-lg bg-primary-600 text-white text-xs font-bold flex items-center justify-center">3</span>
                            <h2 class="text-lg font-bold text-slate-900">Preferred Date & Time Slot</h2>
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

                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5 flex items-center gap-1.5">
                                    <i class="fas fa-sun text-amber-500"></i> Morning Chamber (10:00 AM – 2:00 PM)
                                </p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    <template x-for="slot in morningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                                class="py-2.5 px-3 rounded-xl text-xs font-bold border transition"
                                                :class="preferredTime === slot.val ? 'bg-primary-600 text-white border-primary-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-primary-400 hover:bg-primary-50/40'"
                                                x-text="slot.label"></button>
                                    </template>
                                </div>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5 flex items-center gap-1.5">
                                    <i class="fas fa-moon text-primary-500"></i> Evening Chamber (4:30 PM – 8:30 PM)
                                </p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    <template x-for="slot in eveningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                                class="py-2.5 px-3 rounded-xl text-xs font-bold border transition"
                                                :class="preferredTime === slot.val ? 'bg-primary-600 text-white border-primary-600 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-primary-400 hover:bg-primary-50/40'"
                                                x-text="slot.label"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                        @error('preferred_time')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    {{-- Step 4: Detailed Symptoms / Previous History Note --}}
                    <div class="pt-6 border-t border-slate-100">
                        <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">Detailed Symptoms or Previous Treatment Note <span class="text-slate-400 font-normal">(Optional)</span></label>
                        <textarea name="message" id="message" rows="3"
                                  placeholder="e.g. Throbbing pain in lower right molar for 3 days, sensitivity to cold water, or coming for 2nd sitting RCT..."
                                  class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition">{{ old('message') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white px-7 py-4 rounded-xl font-bold text-sm transition shadow-lg shadow-primary-600/25 flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-check"></i>
                            Confirm Appointment Request
                        </button>
                        <a href="tel:{{ $clinicPhoneDigits }}" class="sm:w-auto flex items-center justify-center gap-2 border border-slate-300 text-slate-700 hover:bg-slate-50 px-6 py-4 rounded-xl font-bold text-sm transition">
                            <i class="fas fa-phone text-primary-600 text-xs"></i>
                            Call {{ $clinicPhone }}
                        </a>
                    </div>
                </form>
            </div>

            {{-- Light Software Live Booking Summary Sidebar --}}
            <div class="lg:col-span-4 space-y-4 sticky top-20">
                <div class="bg-[#F4F8FB] border border-slate-300 rounded-lg overflow-hidden shadow-2xs">
                    <div class="bg-[#E6EEF5] border-b border-slate-300 px-4 py-2.5 flex items-center justify-between">
                        <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800">Registration Summary</h3>
                        <span class="text-[10px] font-mono bg-white border border-slate-300 text-emerald-700 px-2 py-0.5 rounded font-semibold">Live Slip</span>
                    </div>

                    <dl class="space-y-3 p-5 text-xs">
                        <div class="flex justify-between gap-2 pb-2 border-b border-slate-200/70">
                            <dt class="text-slate-500">Patient Name</dt>
                            <dd class="font-semibold text-right text-slate-900" x-text="patientName || 'Not entered'"></dd>
                        </div>
                        <div class="flex justify-between gap-2 pb-2 border-b border-slate-200/70">
                            <dt class="text-slate-500">Assigned Doctor</dt>
                            <dd class="font-semibold text-right text-primary-700" x-text="selectedDoctor ? selectedDoctor.name : 'Not selected'"></dd>
                        </div>
                        <div class="flex justify-between gap-2 pb-2 border-b border-slate-200/70">
                            <dt class="text-slate-500">Teeth Problem</dt>
                            <dd class="font-semibold text-right text-slate-800" x-text="dentalProblem || serviceName || 'General Consultation'"></dd>
                        </div>
                        <div class="flex justify-between gap-2 pb-2 border-b border-slate-200/70">
                            <dt class="text-slate-500">Appointment Date</dt>
                            <dd class="font-mono font-semibold text-right text-slate-900" x-text="preferredDate || 'Select date'"></dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-slate-500">Chamber Slot</dt>
                            <dd class="font-mono font-bold text-right text-primary-700" x-text="timeLabel"></dd>
                        </div>
                    </dl>

                    <div class="px-5 py-3 bg-white border-t border-slate-200 text-[11px] text-slate-500 space-y-1.5">
                        <p class="flex items-start gap-2"><i class="fas fa-history text-primary-600 mt-0.5"></i><span>Returning patient? Your mobile number links your previous prescriptions & treatments automatically.</span></p>
                        <p class="flex items-start gap-2"><i class="fas fa-location-dot text-primary-600 mt-0.5"></i><span>{{ $clinicAddress }}</span></p>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-slate-200 p-4">
                    <h4 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-1">Emergency Toothache Desk</h4>
                    <p class="text-xs text-slate-500 mb-2.5">For acute tooth pain or swelling, call our chamber reception directly.</p>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="inline-flex items-center gap-1.5 text-xs font-mono font-bold text-primary-600 hover:text-primary-700">
                        <i class="fas fa-phone-volume"></i> {{ $clinicPhone }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
