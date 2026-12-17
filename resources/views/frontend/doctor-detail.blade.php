@extends('layouts.frontend')

@section('title', $doctor->name . ' — DentaDesk Dental Care')

@section('content')
<section class="bg-gradient-to-b from-[#DCEBFA] via-[#EDF5FD] to-[#F4F8FE] border-b border-blue-100 py-10">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-2 font-medium">
            <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Home</a>
            <span>/</span>
            <a href="{{ route('doctors.index') }}" class="hover:text-primary-600 transition">Specialists</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">{{ $doctor->name }}</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $doctor->name }}</h1>
        <p class="text-primary-700 font-semibold text-xs sm:text-sm mt-1">{{ $doctor->specialization }}</p>
    </div>
</section>

<section class="py-16 bg-slate-50/70">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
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
                        <span class="absolute top-3 left-3 bg-white/95 border border-slate-200 text-slate-800 text-xs font-mono font-bold px-2.5 py-0.5 rounded shadow-2xs">
                            BMDC Reg. {{ $doctor->registration_number }}
                        </span>
                    </div>
                    <div class="p-6 text-center">
                        <h2 class="text-xl font-bold text-slate-900">{{ $doctor->name }}</h2>
                        <p class="text-primary-600 font-semibold text-sm mt-0.5 mb-5">{{ $doctor->specialization }}</p>
                        <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}"
                           class="block w-full bg-[#DC2626] hover:bg-[#B91C1C] text-white text-center px-6 py-3.5 rounded-xl font-bold text-sm transition shadow-md shadow-red-600/20">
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
