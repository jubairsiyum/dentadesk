@extends('layouts.frontend')

@section('title', 'Dental Services — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
@endphp

<div x-data="{ query: '' }">
{{-- Page Header --}}
<section class="bg-gradient-to-b from-[#DCEBFA] via-[#EDF5FD] to-[#F4F8FE] border-b border-blue-100 py-10">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-white border border-sky-200 px-2.5 py-0.5 rounded mb-2">Clinical Catalogue</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Dental Treatments & Services</h1>
                <p class="text-slate-600 text-xs sm:text-sm max-w-2xl mt-1">Evidence-based preventive, restorative, orthodontic, and surgical dental procedures with Class-B autoclave hygiene.</p>
            </div>
            <div class="relative w-full md:w-96 flex-shrink-0">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" x-model="query" placeholder="Search treatments (e.g. root canal, scaling, braces, crown, implant)..."
                       class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-14 py-3.5 text-sm shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
                <button x-show="query" @click="query = ''" type="button" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-semibold">Clear</button>
            </div>
        </div>
    </div>
</section>

{{-- Services Grid --}}
<section class="py-16 bg-slate-50/70">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        @if($services->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($services as $service)
                    <div x-show="!query || {{ json_encode(strtolower($service->title . ' ' . $service->description)) }}.includes(query.toLowerCase())"
                         class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-primary-300 hover:shadow-xl transition-all duration-300 group flex flex-col sm:flex-row">
                        @if($service->image)
                            <div class="sm:w-48 h-48 sm:h-auto bg-slate-100 flex-shrink-0 overflow-hidden">
                                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                        @endif
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition">
                                        <i class="fas fa-tooth text-base"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-primary-700 transition">{{ $service->title }}</h3>
                                </div>
                                <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ Str::limit(preg_replace('/৳(?=\d)/u', '৳ ', $service->description), 175) }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                <a href="{{ route('services.show', $service) }}" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-primary-600 font-bold text-xs">
                                    Read Full Details <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                                <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 hover:bg-[#DC2626] hover:text-white px-3.5 py-1.5 rounded-lg font-bold text-xs transition">
                                    <i class="fas fa-calendar-plus text-[10px]"></i> Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-tooth text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-500">Services information will be available soon.</p>
            </div>
        @endif
    </div>
</section>
</div>

{{-- Light CTA --}}
<section class="py-12 bg-[#EAF4FD] border-t border-blue-100">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24 text-center">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-2">Not Sure Which Treatment You Need?</h2>
        <p class="text-slate-600 text-xs sm:text-base mb-5 max-w-xl mx-auto">Book a Dental Consultation & Digital RVG X-Ray (৳ 500–৳ 800) for a complete check-up and written treatment plan.</p>
        <div class="flex flex-col sm:flex-row gap-2.5 justify-center">
            <a href="{{ route('appointment.create') }}" class="bg-[#DC2626] hover:bg-[#B91C1C] text-white px-5 py-2.5 rounded-md font-semibold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2">
                <i class="fas fa-calendar-check"></i> Book Consultation
            </a>
            <a href="tel:{{ $clinicPhoneDigits }}" class="bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 px-5 py-2.5 rounded-md font-mono font-semibold text-xs sm:text-sm transition inline-flex items-center justify-center gap-2">
                <i class="fas fa-phone text-primary-600 text-xs"></i> Call {{ $clinicPhone }}
            </a>
        </div>
    </div>
</section>
@endsection
