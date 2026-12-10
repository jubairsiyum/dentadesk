@extends('layouts.frontend')

@section('title', $doctor->name . ' — DentaDesk Dental Care')

@section('content')
<section class="bg-gradient-to-br from-slate-900 via-primary-950 to-slate-900 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav class="flex justify-center items-center gap-2 text-xs text-primary-300 mb-3 font-medium">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span>/</span>
            <a href="{{ route('doctors.index') }}" class="hover:text-white transition">Specialists</a>
            <span>/</span>
            <span class="text-white">{{ $doctor->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-display font-bold text-white">{{ $doctor->name }}</h1>
        <p class="text-primary-300 font-semibold text-sm sm:text-base mt-2">{{ $doctor->specialization }}</p>
    </div>
</section>

<section class="py-16 bg-slate-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden sticky top-24">
                    <div class="h-80 bg-slate-100 overflow-hidden relative">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                <i class="fas fa-user-doctor text-primary-300 text-7xl"></i>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-slate-900/85 text-white text-xs font-bold px-3 py-1 rounded-full">
                            BMDC Reg. {{ $doctor->registration_number }}
                        </span>
                    </div>
                    <div class="p-6 text-center">
                        <h2 class="text-xl font-bold text-slate-900">{{ $doctor->name }}</h2>
                        <p class="text-primary-600 font-semibold text-sm mt-0.5 mb-5">{{ $doctor->specialization }}</p>
                        <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}"
                           class="block w-full bg-primary-600 hover:bg-primary-700 text-white text-center px-6 py-3.5 rounded-xl font-bold text-sm transition shadow-md shadow-primary-600/20">
                            <i class="fas fa-calendar-check mr-1.5"></i> Book with {{ $doctor->name }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-7 sm:p-9">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Credentials & Chamber Schedule</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-graduation-cap text-primary-700"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Qualification</p>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $doctor->qualification }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-stethoscope text-primary-700"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Specialization</p>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $doctor->specialization }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-id-card text-primary-700"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">BMDC Registration</p>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $doctor->registration_number }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200/60">
                            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-primary-700"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Visiting Hours</p>
                                <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $doctor->visiting_hours }}</p>
                            </div>
                        </div>
                    </div>

                    @if($doctor->bio)
                        <div class="border-t border-slate-100 pt-6">
                            <h4 class="text-lg font-bold text-slate-900 mb-3">Clinical Biography</h4>
                            <p class="text-slate-600 leading-relaxed text-sm sm:text-base">{{ $doctor->bio }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
