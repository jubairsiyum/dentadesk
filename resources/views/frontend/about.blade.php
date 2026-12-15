@extends('layouts.frontend')

@section('title', 'About DentaDesk Dental Care — Jamalpur, Bangladesh')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
@endphp

<section class="bg-gradient-to-b from-[#EBF4FA] to-white border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-white border border-sky-200 px-2.5 py-0.5 rounded mb-2">Clinic Profile</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">About DentaDesk Dental Care</h1>
        <p class="text-slate-600 text-xs sm:text-sm max-w-2xl mt-1">Delivering ethical, hospital-grade dentistry to families across Jamalpur and Mymensingh Division with modern digital technology.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-primary-600 font-bold text-xs uppercase tracking-widest">Our Story</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900 mt-2 mb-5">Modern Dental Care, Rooted in Trust</h2>
                <p class="text-slate-600 leading-relaxed mb-4 text-sm sm:text-base">
                    Located at {{ $clinicAddress }}, DentaDesk Dental Care was founded to bring Dhaka-standard clinical dentistry closer to the people of Jamalpur and neighboring upazilas — without compromising on sterilization, diagnostics, or compassionate patient communication.
                </p>
                <p class="text-slate-600 leading-relaxed mb-6 text-sm sm:text-base">
                    Our multidisciplinary team of BMDC-registered dental surgeons covers everything from preventive ultrasonic scaling and painless single-sitting rotary root canals to orthodontic braces, Zirconia crowns, wisdom tooth surgery, and dental implants.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="p-4 rounded-xl bg-primary-50/70 border border-primary-100">
                        <p class="text-2xl font-extrabold text-primary-700">9+ Yrs</p>
                        <p class="text-xs text-slate-600 mt-0.5">Clinical Leadership</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                        <p class="text-2xl font-extrabold text-slate-900">4 Specialists</p>
                        <p class="text-xs text-slate-600 mt-0.5">BMDC Registered Team</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('appointment.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition inline-flex items-center gap-2">
                        <i class="fas fa-calendar-check text-xs"></i> Book Appointment
                    </a>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="border border-slate-300 text-slate-700 hover:bg-slate-50 px-6 py-3 rounded-xl font-bold text-sm transition inline-flex items-center gap-2">
                        <i class="fas fa-phone text-primary-600 text-xs"></i> {{ $clinicPhone }}
                    </a>
                </div>
            </div>

            <div class="relative">
                <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=900&q=80" alt="DentaDesk Dental Clinic" class="rounded-2xl shadow-xl w-full object-cover">
                <div class="absolute -bottom-5 -left-5 hidden sm:flex items-center gap-3 bg-white p-4 rounded-2xl shadow-xl border border-slate-100">
                    <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <i class="fas fa-shield-virus text-lg"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Class-B Autoclave Verified</p>
                        <p class="text-[11px] text-slate-500">100% sealed sterile instruments</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="py-16 bg-slate-50/70 border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center mb-5">
                    <i class="fas fa-bullseye text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Our Mission</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    To make modern, painless, and ethically priced dental care accessible to every family in Jamalpur and surrounding districts through digital records and genuine patient education.
                </p>
            </div>
            <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center mb-5">
                    <i class="fas fa-eye text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Our Vision</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    To set the regional benchmark for sterile dental care, specialist-led oral surgery, and transparent digital patient experience in Bangladesh.
                </p>
            </div>
            <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-5">
                    <i class="fas fa-heart-pulse text-xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Patient Promise</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Clear explanations in Bangla or English, written BDT estimates before treatment, digital tooth charts, and attentive post-procedure follow-up.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
