@extends('layouts.frontend')

@section('title', 'Dental Services — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
@endphp

{{-- Page Header --}}
<section class="bg-gradient-to-br from-slate-900 via-primary-950 to-slate-900 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block text-primary-300 text-xs font-bold uppercase tracking-widest bg-white/10 px-3.5 py-1 rounded-full mb-3">Modern Dental Care · BDT Pricing</span>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-display font-bold text-white mb-3">Our Dental Services</h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto">Evidence-based preventive, restorative, orthodontic, and surgical dental treatments delivered with Class-B autoclave hygiene.</p>
    </div>
</section>

{{-- Interactive Search & Services Grid --}}
<section class="py-16 bg-slate-50/70" x-data="{ query: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Search Bar --}}
        <div class="max-w-xl mx-auto mb-12">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" x-model="query" placeholder="Search treatments (e.g. root canal, scaling, braces, crown, implant)..."
                       class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-4 py-3.5 text-sm shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
                <button x-show="query" @click="query = ''" type="button" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-semibold">Clear</button>
            </div>
        </div>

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
                                        <i class="{{ $service->icon ?? 'fas fa-tooth' }} text-base"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-primary-700 transition">{{ $service->title }}</h3>
                                </div>
                                <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ Str::limit($service->description, 175) }}</p>
                            </div>
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                <a href="{{ route('services.show', $service) }}" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-primary-600 font-bold text-xs">
                                    Read Full Details <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                                <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="inline-flex items-center gap-1.5 bg-primary-50 text-primary-700 hover:bg-primary-600 hover:text-white px-3.5 py-1.5 rounded-lg font-bold text-xs transition">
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

{{-- CTA --}}
<section class="py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl font-display font-bold text-white mb-3">Not Sure Which Treatment You Need?</h2>
        <p class="text-slate-300 text-sm sm:text-base mb-7 max-w-xl mx-auto">Book a Dental Consultation & Digital RVG X-Ray (৳500–৳800) for a complete check-up and written treatment plan.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('appointment.create') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-7 py-3.5 rounded-xl font-bold text-sm transition inline-flex items-center justify-center gap-2">
                <i class="fas fa-calendar-check"></i> Book Consultation
            </a>
            <a href="tel:{{ $clinicPhoneDigits }}" class="border border-white/25 text-white hover:bg-white/10 px-7 py-3.5 rounded-xl font-bold text-sm transition inline-flex items-center justify-center gap-2">
                <i class="fas fa-phone text-xs"></i> Call {{ $clinicPhone }}
            </a>
        </div>
    </div>
</section>
@endsection
