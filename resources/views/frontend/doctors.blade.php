@extends('layouts.frontend')

@section('title', 'Our Doctors — DentaDesk Dental Care')

@section('content')
<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-clinic-700 uppercase tracking-wide mb-2">Our Team</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight mb-2">Meet our dental surgeons</h1>
        <p class="text-sm sm:text-base text-stone-600 max-w-2xl">BMDC-registered doctors practicing at DentaDesk Dental Care, Patgram Road, Jamalpur.</p>
    </div>
</section>

<section class="py-12 bg-white" x-data="{ search: '' }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-md mb-8">
            <div class="relative">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400 text-xs"></i>
                <input type="text" x-model="search" placeholder="Search doctor by name or specialty..."
                       class="w-full border border-stone-300 rounded-lg pl-9 pr-4 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $doctor)
                <div x-show="!search || {{ json_encode(strtolower($doctor->name . ' ' . $doctor->specialization . ' ' . $doctor->qualification)) }}.includes(search.toLowerCase())"
                     class="border border-stone-200 rounded-xl overflow-hidden bg-white flex flex-col">
                    <div class="aspect-square bg-stone-100 overflow-hidden">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-warm-100">
                                <i class="fas fa-user-doctor text-stone-300 text-5xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-stone-900">{{ $doctor->name }}</h3>
                            <p class="text-xs font-medium text-clinic-700 mt-0.5">{{ $doctor->specialization }}</p>
                            <p class="text-xs text-stone-500 mt-2">{{ $doctor->qualification }}</p>
                            <p class="text-xs text-stone-500 mt-2">BMDC Reg. {{ $doctor->registration_number }}</p>
                            <p class="text-[11px] text-stone-500 mt-1">{{ $doctor->visiting_hours }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs font-medium">
                            <a href="{{ route('doctors.show', $doctor) }}" class="text-stone-600 hover:text-stone-900">View profile</a>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="text-clinic-700 hover:text-clinic-900">Book serial &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
