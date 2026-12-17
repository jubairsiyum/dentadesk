@extends('layouts.frontend')

@section('title', $service->title . ' — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
@endphp

<section class="bg-gradient-to-b from-[#DCEBFA] via-[#EDF5FD] to-[#F4F8FE] border-b border-blue-100 py-10">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 font-medium">
            <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Home</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-primary-600 transition">Services</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $service->title }}</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $service->title }}</h1>
    </div>
</section>

<section class="py-16 bg-slate-50/70">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-6">
                @if($service->image)
                    <div class="rounded-2xl overflow-hidden shadow-md border border-slate-200/80">
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-80 object-cover">
                    </div>
                @endif

                <div class="bg-white rounded-2xl p-7 sm:p-9 border border-slate-200/80 shadow-sm">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center">
                            <i class="fas fa-tooth text-xl"></i>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Treatment Overview</span>
                            <h2 class="text-2xl font-bold text-slate-900">{{ $service->title }}</h2>
                        </div>
                    </div>

                    <div class="text-slate-600 leading-relaxed space-y-4 text-sm sm:text-base">
                        {!! nl2br(e(preg_replace('/৳(?=\d)/u', '৳ ', $service->description))) !!}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 pt-6 border-t border-slate-100">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <i class="fas fa-shield-virus text-primary-600 mb-2"></i>
                            <p class="text-xs font-bold text-slate-900">Class-B Sterilization</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Sealed autoclave instruments opened per visit.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <i class="fas fa-user-doctor text-primary-600 mb-2"></i>
                            <p class="text-xs font-bold text-slate-900">BMDC Specialists</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Performed by qualified Bangladeshi dental surgeons.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <i class="fas fa-receipt text-primary-600 mb-2"></i>
                            <p class="text-xs font-bold text-slate-900">Transparent BDT Fees</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Clear printed estimate before starting treatment.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="bg-[#F4F8FB] border border-slate-300 rounded-lg p-6 shadow-2xs sticky top-20">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Schedule This Treatment</h3>
                    <p class="text-xs text-slate-500 mb-5">Reserve your morning or evening slot online or call our reception desk in Dhaka.</p>

                    <div class="space-y-2.5 mb-5 text-xs">
                        <a href="tel:{{ $clinicPhoneDigits }}" class="flex items-center gap-3 p-3 rounded-md bg-white border border-slate-200 hover:border-primary-300 transition">
                            <div class="w-8 h-8 bg-primary-50 text-primary-600 rounded flex items-center justify-center">
                                <i class="fas fa-phone text-xs"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500">Appointment Hotline</p>
                                <p class="font-mono font-bold text-slate-900">{{ $clinicPhone }}</p>
                            </div>
                        </a>
                        <div class="flex items-center gap-3 p-3 rounded-md bg-white border border-slate-200">
                            <div class="w-8 h-8 bg-primary-50 text-primary-600 rounded flex items-center justify-center">
                                <i class="fas fa-envelope text-xs"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500">Clinic Email</p>
                                <p class="font-medium text-slate-800 text-xs">{{ $clinicEmail }}</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('appointment.create', ['service' => $service->title]) }}"
                       class="block w-full bg-[#DC2626] hover:bg-[#B91C1C] text-white text-center px-5 py-2.5 rounded-md font-semibold text-xs transition shadow-xs">
                        <i class="fas fa-calendar-check mr-1.5"></i> Book This Service
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
