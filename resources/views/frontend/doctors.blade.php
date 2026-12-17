@extends('layouts.frontend')

@section('title', 'Our Dental Specialists — DentaDesk Dental Care')

@section('content')
{{-- Page Header --}}
<section class="bg-gradient-to-b from-[#DCEBFA] via-[#EDF5FD] to-[#F4F8FE] border-b border-blue-100 py-10">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-white border border-sky-200 px-2.5 py-0.5 rounded mb-2">BMDC Verified Consultants</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Our Dental Specialists</h1>
        <p class="text-slate-600 text-xs sm:text-sm max-w-2xl mt-1">Experienced Bangladeshi dental surgeons from SOMC, Dhaka Dental College, BSMMU, and CMC dedicated to painless, ethical care.</p>
    </div>
</section>

{{-- Doctors Grid with Interactive Search --}}
<section class="py-16 bg-slate-50/70" x-data="{ search: '' }">
    <div class="w-full px-6 sm:px-10 lg:px-16 xl:px-24">
        <div class="max-w-lg mx-auto mb-10">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" x-model="search" placeholder="Search doctor by name or specialty (e.g. Orthodontist, Root Canal)..."
                       class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm shadow-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
            </div>
        </div>

        @if($doctors->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($doctors as $doctor)
                    <div x-show="!search || {{ json_encode(strtolower($doctor->name . ' ' . $doctor->specialization . ' ' . $doctor->qualification)) }}.includes(search.toLowerCase())"
                         class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-primary-300 hover:shadow-xl transition-all duration-300 group flex flex-col">
                        <div class="relative h-64 bg-slate-100 overflow-hidden">
                            @if($doctor->photo)
                                <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                    <i class="fas fa-user-doctor text-primary-300 text-6xl"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-white/95 border border-slate-200 text-slate-800 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded shadow-2xs">
                                BMDC {{ $doctor->registration_number }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 group-hover:text-primary-700 transition">{{ $doctor->name }}</h3>
                                <p class="text-primary-600 font-semibold text-xs mt-0.5">{{ $doctor->specialization }}</p>
                                <p class="text-slate-500 text-xs mt-2">{{ $doctor->qualification }}</p>
                                <p class="text-slate-400 text-xs mt-3 flex items-start gap-1.5">
                                    <i class="far fa-clock text-primary-500 mt-0.5"></i>
                                    <span>{{ $doctor->visiting_hours }}</span>
                                </p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-slate-100 flex gap-2">
                                <a href="{{ route('doctors.show', $doctor) }}" class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-lg text-xs font-bold transition">
                                    View Profile
                                </a>
                                <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="flex-1 text-center bg-[#DC2626] hover:bg-[#B91C1C] text-white py-2 rounded-lg text-xs font-bold transition">
                                    Book Visit
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-user-doctor text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-500">Doctor profiles will be available soon.</p>
            </div>
        @endif
    </div>
</section>
@endsection
