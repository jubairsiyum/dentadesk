@extends('layouts.frontend')

@section('title', 'DentaDesk Dental Care — Modern BMDC-Registered Dental Clinic in Jamalpur, Bangladesh')

@section('content')

@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
@endphp

{{-- Light, Smooth, Minimalist Clinical Hero Section --}}
<section class="relative overflow-hidden bg-gradient-to-b from-[#EBF4FA] via-[#F4F9FC] to-white border-b border-slate-200/90">
    <div class="clinical-grid-bg absolute inset-0 opacity-60 pointer-events-none"></div>
    <div class="hero-orb w-72 h-72 bg-sky-200/50 -right-20 -top-20"></div>
    <div class="hero-orb w-52 h-52 bg-emerald-100/70 right-1/3 bottom-0"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            {{-- Left Column: Clinical Introduction & Quick Metrics --}}
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 bg-white border border-sky-200 rounded-md px-3 py-1 mb-5 shadow-2xs">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                    <span class="text-primary-700 text-xs font-mono font-semibold tracking-tight">BMDC REGISTERED CLINICAL PRACTICE · JAMALPUR</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-slate-900 leading-[1.18] tracking-tight mb-4">
                    Precision Dental Care & <br class="hidden sm:inline">
                    <span class="text-primary-600">Digital Patient Follow-Up System</span>
                </h1>

                <p class="text-sm sm:text-base text-slate-600 mb-6 leading-relaxed max-w-xl">
                    Consult BMDC-certified dental specialists for painless rotary root canals, ultrasonic scaling, orthodontic braces, and implants. Every patient visit, tooth chart, prescription, and follow-up date is tracked digitally for seamless care.
                </p>

                <div class="flex flex-wrap items-center gap-3 mb-8">
                    <a href="{{ route('appointment.create') }}"
                       class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-3 text-xs sm:text-sm font-semibold rounded-md transition inline-flex items-center gap-2 shadow-xs">
                        <i class="fas fa-calendar-check"></i>
                        Book Doctor Appointment
                    </a>
                    <a href="tel:{{ $clinicPhoneDigits }}"
                       class="bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 px-5 py-3 text-xs sm:text-sm font-semibold rounded-md transition inline-flex items-center gap-2 shadow-2xs">
                        <i class="fas fa-phone text-primary-600 text-xs"></i>
                        <span class="font-mono">{{ $clinicPhone }}</span>
                    </a>
                    <a href="#fee-estimator"
                       class="text-slate-600 hover:text-primary-700 px-3 py-3 text-xs sm:text-sm font-semibold inline-flex items-center gap-1.5 transition">
                        <i class="fas fa-calculator text-primary-600 text-xs"></i>
                        Treatment Fee Calculator (৳)
                    </a>
                </div>

                {{-- Structured Software-Style Metric Strip --}}
                <div class="grid grid-cols-3 gap-3 max-w-lg">
                    <div class="bg-white border border-slate-200/90 rounded-md p-3 shadow-2xs">
                        <div class="text-xl font-mono font-bold text-slate-900">{{ $doctors->count() }} Specialists</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">BMDC Certified Surgeons</div>
                    </div>
                    <div class="bg-white border border-slate-200/90 rounded-md p-3 shadow-2xs">
                        <div class="text-xl font-mono font-bold text-primary-600">Class-B</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Autoclave Sterile Protocol</div>
                    </div>
                    <div class="bg-white border border-slate-200/90 rounded-md p-3 shadow-2xs">
                        <div class="text-xl font-mono font-bold text-emerald-600">Digital EHR</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Rx & Follow-Up Tracking</div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Software-Style Quick Appointment Registration Panel --}}
            <div class="lg:col-span-5 relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-sky-200/50 via-white/0 to-emerald-100/60 rounded-3xl -z-0"></div>
                <div class="relative bg-white rounded-lg border border-slate-300 shadow-lg shadow-sky-900/10 overflow-hidden">
                    {{-- Window Header Bar --}}
                    <div class="bg-[#EEF3F8] border-b border-slate-200 px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-plus text-primary-600 text-xs"></i>
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Quick Appointment Registration</span>
                        </div>
                        <span class="text-[10px] font-mono bg-white border border-slate-200 text-slate-600 px-2 py-0.5 rounded">Online Queue</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <form action="{{ route('appointment.create') }}" method="GET" class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">1. Select Specialist Doctor</label>
                                <select name="doctor" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                                    <option value="">Any Available BMDC Specialist</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}">{{ $doc->name }} — {{ $doc->specialization }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">2. Teeth Problem / Treatment Needed</label>
                                <select name="service" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                                    <option value="">Select Dental Problem / Service</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">3. Preferred Visit Date</label>
                                <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                       class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm font-mono text-slate-800 focus:border-primary-600 focus:ring-2 focus:ring-primary-500/15 outline-none transition">
                            </div>

                            <button type="submit"
                                    class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2.5 px-4 rounded-md font-semibold text-xs sm:text-sm transition flex items-center justify-center gap-2 shadow-xs">
                                Proceed to Patient & Tooth Details
                                <i class="fas fa-arrow-right text-xs"></i>
                            </button>
                        </form>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                            <span class="flex items-center gap-1"><i class="fas fa-rotate text-primary-600"></i> Auto-links past Rx history</span>
                            <span class="flex items-center gap-1"><i class="fas fa-bell text-emerald-600"></i> Follow-up call reminder</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Clinical Workflow & Hygiene Standards Bar --}}
<section class="bg-gradient-to-r from-white via-sky-50/60 to-emerald-50/50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="flex items-start gap-3 p-3 rounded-md bg-[#F8FAFC] border border-slate-200/80">
                <div class="w-9 h-9 rounded-md bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clipboard-list text-sm"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-slate-900">1. Daily Serial Register</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Book online or walk in; choose your specialist and specify your tooth complaint.</p>
                </div>
            </div>
            <div class="flex items-start gap-3 p-3 rounded-md bg-[#F8FAFC] border border-slate-200/80">
                <div class="w-9 h-9 rounded-md bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-file-medical text-sm"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-slate-900">2. Past Rx & Tooth Chart</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Doctors review your previous prescriptions, 32-tooth chart, and medical alerts.</p>
                </div>
            </div>
            <div class="flex items-start gap-3 p-3 rounded-md bg-[#F8FAFC] border border-slate-200/80">
                <div class="w-9 h-9 rounded-md bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-prescription text-sm"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-slate-900">3. Updated Prescription</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Receive a printed digital prescription with clear dosage and next sitting date.</p>
                </div>
            </div>
            <div class="flex items-start gap-3 p-3 rounded-md bg-[#F8FAFC] border border-slate-200/80">
                <div class="w-9 h-9 rounded-md bg-primary-50 border border-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-phone-volume text-sm"></i>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-slate-900">4. Follow-Up Call Reminder</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Our desk calls you before your next scheduled sitting or reschedules on request.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Dental Services Grid --}}
@if($services->count() > 0)
<section class="py-14 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4">
            <div>
                <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-primary-50 border border-primary-200 px-2.5 py-0.5 rounded mb-2">Clinical Catalogue</span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Dental Treatments & Procedures</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-xl">Standardized clinical procedures with transparent BDT fees and Class-B autoclave sterilization.</p>
            </div>
            <a href="{{ route('services.index') }}" class="text-slate-700 hover:text-primary-700 text-xs font-semibold inline-flex items-center gap-1.5 bg-white border border-slate-300 px-3.5 py-2 rounded-md shadow-2xs transition self-start md:self-auto">
                View Complete Catalogue <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="bg-white border-y border-slate-200 divide-y divide-slate-200 sm:grid sm:grid-cols-2 sm:divide-y-0 sm:divide-x">
            @foreach($services as $service)
                <div class="group p-4 sm:p-5 hover:bg-primary-50/40 transition flex items-center gap-4">
                    <div class="w-10 h-10 bg-primary-50 border border-primary-100 text-primary-600 rounded-md flex items-center justify-center flex-shrink-0 group-hover:bg-primary-600 group-hover:text-white transition">
                                <i class="{{ $service->icon ?? 'fas fa-tooth' }} text-sm"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-900 truncate">{{ $service->title }}</h3>
                            <span class="hidden lg:inline text-[10px] font-mono text-slate-400">SVC-{{ str_pad($service->id, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed truncate">{{ Str::limit($service->description, 105) }}</p>
                    </div>
                    <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="text-xs font-semibold text-primary-700 hover:text-primary-900 whitespace-nowrap">
                        Book <i class="fas fa-arrow-right text-[9px]"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Light Minimalistic BDT Treatment Cost Estimator --}}
<section id="fee-estimator" class="py-14 bg-white border-y border-slate-200" x-data="{
    selected: ['scaling'],
    items: [
        { id: 'consult', name: 'Consultation & Digital RVG X-Ray', price: 800, duration: '20 mins', tag: 'DIAG' },
        { id: 'scaling', name: 'Ultrasonic Scaling & Polishing', price: 1800, duration: '35 mins', tag: 'PREV' },
        { id: 'filling', name: 'Tooth-Colored Composite Filling (Per Tooth)', price: 2200, duration: '30 mins', tag: 'REST' },
        { id: 'rct', name: 'Painless Rotary Root Canal (RCT)', price: 6500, duration: '45–60 mins', tag: 'ENDO' },
        { id: 'pfm', name: 'PFM Porcelain Crown (Per Unit)', price: 5500, duration: '2 Visits', tag: 'PROS' },
        { id: 'zirconia', name: 'German Zirconia Crown (Per Unit)', price: 12500, duration: '2 Visits', tag: 'CAD' },
        { id: 'wisdom', name: 'Wisdom Tooth Surgical Extraction', price: 5000, duration: '40 mins', tag: 'SURG' },
        { id: 'whitening', name: 'In-Clinic LED Laser Teeth Whitening', price: 8000, duration: '60 mins', tag: 'COSM' }
    ],
    toggle(id) {
        if (this.selected.includes(id)) {
            this.selected = this.selected.filter(i => i !== id);
        } else {
            this.selected.push(id);
        }
    },
    get selectedItems() {
        return this.items.filter(i => this.selected.includes(i.id));
    },
    get totalCost() {
        return this.selectedItems.reduce((sum, i) => sum + i.price, 0);
    },
    get primaryService() {
        return this.selectedItems.length ? this.selectedItems[0].name : 'Dental Consultation & Digital X-Ray';
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-primary-50 border border-primary-200 px-2.5 py-0.5 rounded mb-2">Fee Tariff Calculator</span>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Standard Treatment Cost Estimator (BDT)</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Select procedures below to compute an estimated treatment plan cost prior to clinical consultation.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="item in items" :key="item.id">
                    <button type="button" @click="toggle(item.id)"
                            class="text-left p-3.5 rounded-md border transition flex items-start justify-between gap-3"
                            :class="selected.includes(item.id) ? 'border-primary-600 bg-primary-50/50' : 'border-slate-200 bg-white hover:bg-slate-50'">
                        <div class="flex items-start gap-2.5">
                            <div class="w-4 h-4 rounded border flex items-center justify-center mt-0.5 flex-shrink-0 transition"
                                 :class="selected.includes(item.id) ? 'bg-primary-600 border-primary-600 text-white' : 'border-slate-300 bg-white'">
                                <i class="fas fa-check text-[9px]" x-show="selected.includes(item.id)"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-mono font-semibold text-primary-700 bg-primary-50 px-1.5 py-0.2 rounded" x-text="item.tag"></span>
                                    <span class="text-[11px] text-slate-400 font-mono" x-text="item.duration"></span>
                                </div>
                                <p class="text-xs sm:text-sm font-semibold text-slate-900 mt-1" x-text="item.name"></p>
                            </div>
                        </div>
                        <span class="text-xs sm:text-sm font-mono font-bold text-slate-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                    </button>
                </template>
            </div>

            {{-- Light Software Summary Panel --}}
            <div class="lg:col-span-4 bg-[#F4F8FB] border border-slate-300 rounded-md overflow-hidden">
                <div class="bg-[#E6EEF5] border-b border-slate-300 px-4 py-2.5 flex items-center justify-between">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-800">Estimated Tariff Summary</h3>
                    <span class="text-[11px] font-mono bg-white border border-slate-300 text-primary-700 px-2 py-0.5 rounded font-semibold" x-text="selectedItems.length + ' item(s)'"></span>
                </div>

                <div class="p-5">
                    <div class="space-y-2 min-h-[100px] pb-4 border-b border-slate-200">
                        <template x-if="selectedItems.length === 0">
                            <p class="text-xs text-slate-400 py-6 text-center">Select procedures on the left to calculate tariff.</p>
                        </template>
                        <template x-for="item in selectedItems" :key="item.id">
                            <div class="flex items-center justify-between text-xs gap-2">
                                <span class="text-slate-700 truncate" x-text="item.name"></span>
                                <span class="font-mono font-semibold text-slate-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                            </div>
                        </template>
                    </div>

                    <div class="pt-4">
                        <div class="flex items-baseline justify-between mb-1">
                            <span class="text-xs font-bold uppercase text-slate-600">Approximate Total</span>
                            <span class="text-2xl font-mono font-bold text-primary-700" x-text="'৳' + totalCost.toLocaleString()"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 mb-4">*Exact treatment plan is confirmed after doctor examination & digital RVG X-ray.</p>

                        <a :href="'{{ route('appointment.create') }}?service=' + encodeURIComponent(primaryService)"
                           class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2.5 px-4 rounded-md font-semibold text-xs transition flex items-center justify-center gap-2 shadow-xs">
                            <i class="fas fa-calendar-check"></i>
                            Book Appointment for Selected
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Meet Our Specialists --}}
@if($doctors->count() > 0)
<section class="py-14 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 gap-4">
            <div>
                <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-primary-50 border border-primary-200 px-2.5 py-0.5 rounded mb-2">Medical Directory</span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">BMDC-Registered Dental Surgeons</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1 max-w-xl">Select your preferred consultant based on your specific dental condition.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-slate-700 hover:text-primary-700 text-xs font-semibold inline-flex items-center gap-1.5 bg-white border border-slate-300 px-3.5 py-2 rounded-md shadow-2xs transition self-start md:self-auto">
                All Consultants <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($doctors as $doctor)
                <div class="bg-white rounded-md overflow-hidden border border-slate-200/90 hover:border-primary-400 transition flex flex-col shadow-2xs">
                    <div class="relative h-52 bg-slate-100 overflow-hidden border-b border-slate-200">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-50">
                                <i class="fas fa-user-doctor text-slate-300 text-4xl"></i>
                            </div>
                        @endif
                        <span class="absolute top-2.5 left-2.5 bg-white/95 border border-slate-200 text-slate-800 text-[10px] font-mono font-semibold px-2 py-0.5 rounded shadow-2xs">
                            BMDC {{ $doctor->registration_number }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">{{ $doctor->name }}</h3>
                            <p class="text-xs font-semibold text-primary-600 mt-0.5">{{ $doctor->specialization }}</p>
                            <p class="text-[11px] text-slate-500 mt-1.5 line-clamp-2">{{ $doctor->qualification }}</p>
                            <p class="text-[11px] text-slate-500 font-mono mt-2 pt-2 border-t border-slate-100 flex items-start gap-1.5">
                                <i class="far fa-clock text-primary-600 mt-0.5"></i>
                                <span>{{ $doctor->visiting_hours }}</span>
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2">
                            <a href="{{ route('doctors.show', $doctor) }}" class="flex-1 text-center text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 py-1.5 rounded transition">Details</a>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="flex-1 text-center text-xs font-semibold text-white bg-primary-600 hover:bg-primary-700 py-1.5 rounded transition">Appoint</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Light Minimalist CTA Banner --}}
<section class="bg-gradient-to-r from-[#EBF4FA] via-[#F0F9FF] to-[#E6F4F1] border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white border border-slate-200/90 rounded-lg p-6 sm:p-8 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider">Patient Appointment Desk</span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1 mb-1.5">Need a Dental Check-Up or Follow-Up Sitting?</h2>
                <p class="text-slate-600 text-xs sm:text-sm">
                    Visit us at {{ $clinicAddress }} or register your appointment online. Returning patients are automatically linked to their previous prescriptions and treatment records.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5 flex-shrink-0">
                <a href="{{ route('appointment.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-md transition inline-flex items-center gap-2 shadow-xs">
                    <i class="fas fa-calendar-check"></i> Book Appointment
                </a>
                <a href="tel:{{ $clinicPhoneDigits }}" class="bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 px-5 py-2.5 text-xs sm:text-sm font-mono font-semibold rounded-md transition inline-flex items-center gap-2">
                    <i class="fas fa-phone text-primary-600 text-xs"></i> {{ $clinicPhone }}
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
