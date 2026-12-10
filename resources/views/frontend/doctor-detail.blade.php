@extends('layouts.frontend')

@section('title', $doctor->name . ' — DentaDesk Dental Care')

@section('content')
<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-stone-500 mb-2">
            <a href="{{ route('home') }}" class="hover:text-stone-800">Home</a> /
            <a href="{{ route('doctors.index') }}" class="hover:text-stone-800">Doctors</a> /
            <span class="text-stone-800">{{ $doctor->name }}</span>
        </p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight">{{ $doctor->name }}</h1>
        <p class="text-sm text-clinic-700 font-medium mt-1">{{ $doctor->specialization }}</p>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <div class="border border-stone-200 rounded-xl overflow-hidden bg-white sticky top-24">
                    <div class="aspect-square bg-stone-100 overflow-hidden">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-warm-100">
                                <i class="fas fa-user-doctor text-stone-300 text-6xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-stone-500 mb-4">BMDC Registration: <strong class="text-stone-800">{{ $doctor->registration_number }}</strong></p>
                        <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}"
                           class="block w-full text-center bg-clinic-700 hover:bg-clinic-800 text-white py-3 rounded-lg text-sm font-semibold transition">
                            Book Serial with {{ $doctor->name }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-warm-50 border border-stone-200">
                        <p class="text-xs text-stone-500">Qualification</p>
                        <p class="text-sm font-semibold text-stone-900 mt-1">{{ $doctor->qualification }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-warm-50 border border-stone-200">
                        <p class="text-xs text-stone-500">Chamber Hours</p>
                        <p class="text-sm font-semibold text-stone-900 mt-1">{{ $doctor->visiting_hours }}</p>
                    </div>
                </div>

                @if($doctor->bio)
                    <div class="pt-4 border-t border-stone-200">
                        <h2 class="text-base font-semibold text-stone-900 mb-3">About the doctor</h2>
                        <p class="text-sm sm:text-base text-stone-700 leading-relaxed">{{ $doctor->bio }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
