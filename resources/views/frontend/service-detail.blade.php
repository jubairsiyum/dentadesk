@extends('layouts.frontend')

@section('title', $service->title . ' — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
@endphp

<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-stone-500 mb-2">
            <a href="{{ route('home') }}" class="hover:text-stone-800">Home</a> /
            <a href="{{ route('services.index') }}" class="hover:text-stone-800">Treatments</a> /
            <span class="text-stone-800">{{ $service->title }}</span>
        </p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight">{{ $service->title }}</h1>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-6">
                @if($service->image)
                    <div class="rounded-xl overflow-hidden border border-stone-200">
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-72 object-cover">
                    </div>
                @endif
                <div class="text-stone-700 leading-relaxed text-sm sm:text-base space-y-4">
                    {!! nl2br(e($service->description)) !!}
                </div>
                <div class="pt-6 border-t border-stone-200 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs text-stone-600">
                    <div>
                        <p class="font-semibold text-stone-900 mb-1">Autoclave Sterile</p>
                        <p>Fresh sealed instruments opened for every patient.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-stone-900 mb-1">BMDC Doctors</p>
                        <p>Performed by registered Bangladeshi dental surgeons.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-stone-900 mb-1">Clear BDT Fees</p>
                        <p>Written estimate shared before treatment starts.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-warm-50 border border-stone-200 rounded-xl p-6 sticky top-24">
                    <h3 class="text-base font-semibold text-stone-900 mb-2">Book this treatment</h3>
                    <p class="text-xs text-stone-600 mb-5">Reserve a morning or evening serial online or call our reception desk.</p>
                    <a href="{{ route('appointment.create', ['service' => $service->title]) }}"
                       class="block w-full text-center bg-clinic-700 hover:bg-clinic-800 text-white py-3 rounded-lg text-sm font-semibold transition mb-3">
                        Book a Serial
                    </a>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="block w-full text-center border border-stone-300 bg-white text-stone-800 py-2.5 rounded-lg text-sm font-medium">
                        Call {{ $clinicPhone }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
