@extends('layouts.frontend')

@section('title', 'Dental Treatments — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
@endphp

<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-clinic-700 uppercase tracking-wide mb-2">Treatments &amp; Care</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight mb-2">Dental services we offer</h1>
        <p class="text-sm sm:text-base text-stone-600 max-w-2xl">Straightforward, gentle dental care with clear BDT estimates before we start any procedure.</p>
    </div>
</section>

<section class="py-12 bg-white" x-data="{ query: '' }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mb-8">
            <div class="relative">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
                <input type="text" x-model="query" placeholder="Filter treatments (scaling, root canal, braces, crown)..."
                       class="w-full border border-stone-300 rounded-lg pl-9 pr-4 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($services as $service)
                <div x-show="!query || {{ json_encode(strtolower($service->title . ' ' . $service->description)) }}.includes(query.toLowerCase())"
                     class="border border-stone-200 rounded-xl overflow-hidden bg-white flex flex-col sm:flex-row">
                    @if($service->image)
                        <div class="sm:w-44 h-44 sm:h-auto bg-stone-100 flex-shrink-0">
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-stone-900 mb-2">{{ $service->title }}</h3>
                            <p class="text-sm text-stone-600 leading-relaxed mb-4">{{ Str::limit($service->description, 165) }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-stone-100 text-xs font-medium">
                            <a href="{{ route('services.show', $service) }}" class="text-stone-600 hover:text-stone-900">Read details</a>
                            <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="text-clinic-700 hover:text-clinic-900">Book serial &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-12 bg-warm-50 border-t border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif text-2xl text-stone-900">Not sure what you need?</h2>
            <p class="text-sm text-stone-600 mt-1">Start with a simple Dental Consultation &amp; Digital X-Ray (৳500–৳800) and we will guide you honestly.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('appointment.create') }}" class="bg-clinic-700 hover:bg-clinic-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">Book Check-up</a>
            <a href="tel:{{ $clinicPhoneDigits }}" class="border border-stone-300 bg-white text-stone-800 px-5 py-2.5 rounded-lg text-sm font-medium">Call {{ $clinicPhone }}</a>
        </div>
    </div>
</section>
@endsection
