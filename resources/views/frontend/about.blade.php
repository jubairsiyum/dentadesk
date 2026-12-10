@extends('layouts.frontend')

@section('title', 'Our Chamber — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000';
@endphp

<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-clinic-700 uppercase tracking-wide mb-2">About Us</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight mb-2">A calm, clean dental chamber in Jamalpur</h1>
        <p class="text-sm sm:text-base text-stone-600 max-w-2xl">Good dentistry starts with listening carefully, keeping instruments spotless, and being honest about what a patient actually needs.</p>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4">
                <h2 class="font-serif text-2xl sm:text-3xl text-stone-900">Why we built DentaDesk</h2>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Located at {{ $clinicAddress }}, DentaDesk Dental Care was started so families in Jamalpur and nearby upazilas would not have to travel to Dhaka just for a painless root canal, a properly fitted Zirconia crown, or orthodontic braces.
                </p>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Every visit begins with a proper check-up and, when needed, a low-radiation digital RVG X-ray shown right on screen. We explain your options in Bangla or English and share a clear BDT fee before starting any treatment.
                </p>
                <div class="pt-3 flex flex-wrap gap-3">
                    <a href="{{ route('appointment.create') }}" class="bg-clinic-700 hover:bg-clinic-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">Book a Serial</a>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="border border-stone-300 text-stone-800 px-5 py-2.5 rounded-lg text-sm font-medium">Call {{ $clinicPhone }}</a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <div class="rounded-xl overflow-hidden border border-stone-200">
                    <img src="https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=1000&q=80" alt="DentaDesk Dental Care" class="w-full h-80 object-cover">
                </div>
            </div>
        </div>

        <div class="mt-14 pt-12 border-t border-stone-200 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-base font-semibold text-stone-900 mb-2">Strict Sterilization</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Every handpiece and surgical tool is ultrasonically cleaned and sealed in Class-B autoclave packets opened right in front of you.</p>
            </div>
            <div>
                <h3 class="text-base font-semibold text-stone-900 mb-2">Digital Patient Records</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Your tooth chart, X-rays, prescriptions, and treatment history stay organized so follow-ups are always smooth.</p>
            </div>
            <div>
                <h3 class="text-base font-semibold text-stone-900 mb-2">Fair, Clear Pricing</h3>
                <p class="text-sm text-stone-600 leading-relaxed">No surprise charges. We accept Cash, bKash, Nagad, and cards, with monthly installments for braces and implants.</p>
            </div>
        </div>
    </div>
</section>
@endsection
