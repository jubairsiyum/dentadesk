@extends('layouts.frontend')

@section('title', 'Book a Serial — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000';
    $preDoctor = old('doctor_id', request('doctor', $doctors->first()->id ?? ''));
    $preService = old('department', request('service', ''));
    $preDate = old('preferred_date', request('date', date('Y-m-d')));
    $preTime = old('preferred_time', '10:30');
@endphp

<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-clinic-700 uppercase tracking-wide mb-2">Online Serial Booking</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight mb-2">Book an appointment</h1>
        <p class="text-sm sm:text-base text-stone-600 max-w-xl">No advance payment needed. Pick your doctor and preferred time below, and our reception desk will call you to confirm your serial.</p>
    </div>
</section>

<section id="appointment-form" class="py-12 bg-white" x-data="{
    doctorId: '{{ $preDoctor }}',
    serviceName: @js($preService),
    preferredDate: '{{ $preDate }}',
    preferredTime: '{{ $preTime }}',
    patientName: @js(old('patient_name', '')),
    morningSlots: [
        { val: '10:00', label: '10:00 AM' },
        { val: '10:30', label: '10:30 AM' },
        { val: '11:00', label: '11:00 AM' },
        { val: '11:30', label: '11:30 AM' },
        { val: '12:00', label: '12:00 PM' },
        { val: '12:30', label: '12:30 PM' },
        { val: '13:00', label: '1:00 PM' },
        { val: '13:30', label: '1:30 PM' }
    ],
    eveningSlots: [
        { val: '16:30', label: '4:30 PM' },
        { val: '17:00', label: '5:00 PM' },
        { val: '17:30', label: '5:30 PM' },
        { val: '18:00', label: '6:00 PM' },
        { val: '18:30', label: '6:30 PM' },
        { val: '19:00', label: '7:00 PM' },
        { val: '19:30', label: '7:30 PM' },
        { val: '20:00', label: '8:00 PM' }
    ],
    doctors: @js($doctors->map(fn($d) => ['id' => (string)$d->id, 'name' => $d->name, 'spec' => $d->specialization, 'hours' => $d->visiting_hours])->values()),
    get selectedDoctor() { return this.doctors.find(d => d.id === String(this.doctorId)) || null; },
    get timeLabel() {
        const all = [...this.morningSlots, ...this.eveningSlots];
        const found = all.find(s => s.val === this.preferredTime);
        return found ? found.label : (this.preferredTime || 'Not selected');
    }
}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-8">
                <form action="{{ route('appointment.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <div>
                        <h2 class="text-base font-semibold text-stone-900 mb-4">1. Patient information</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="patient_name" class="block text-xs font-medium text-stone-600 mb-1.5">Full Name *</label>
                                <input type="text" name="patient_name" id="patient_name" x-model="patientName" placeholder="e.g. Md. Rafiqul Islam"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('patient_name') border-red-500 @enderror" required>
                                @error('patient_name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-medium text-stone-600 mb-1.5">Mobile Number *</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="017XX-XXXXXX"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('phone') border-red-500 @enderror" required>
                                @error('phone')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="email" class="block text-xs font-medium text-stone-600 mb-1.5">Email <span class="text-stone-400">(optional)</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="name@example.com"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-stone-200">
                        <h2 class="text-base font-semibold text-stone-900 mb-4">2. Doctor &amp; treatment</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="doctor_id" class="block text-xs font-medium text-stone-600 mb-1.5">Preferred Doctor *</label>
                                <select name="doctor_id" id="doctor_id" x-model="doctorId"
                                        class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none" required>
                                    <option value="">Choose a doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->name }} — {{ $doctor->specialization }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="department" class="block text-xs font-medium text-stone-600 mb-1.5">Treatment / Reason for visit</label>
                                <select name="department" id="department" x-model="serviceName"
                                        class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                                    <option value="">General Check-up</option>
                                    @foreach($services as $svc)
                                        <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-stone-200">
                        <h2 class="text-base font-semibold text-stone-900 mb-4">3. Date &amp; chamber time</h2>
                        <div class="mb-5 max-w-xs">
                            <label for="preferred_date" class="block text-xs font-medium text-stone-600 mb-1.5">Preferred Date *</label>
                            <input type="date" name="preferred_date" id="preferred_date" x-model="preferredDate" min="{{ date('Y-m-d') }}"
                                   class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none" required>
                        </div>

                        <input type="hidden" name="preferred_time" :value="preferredTime" required>

                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-medium text-stone-500 mb-2">Morning Chamber (10:00 AM – 2:00 PM)</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <template x-for="slot in morningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                                class="py-2 px-3 rounded-lg text-xs font-medium border transition"
                                                :class="preferredTime === slot.val ? 'bg-clinic-700 text-white border-clinic-700' : 'bg-white text-stone-700 border-stone-300 hover:border-clinic-500'"
                                                x-text="slot.label"></button>
                                    </template>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-stone-500 mb-2">Evening Chamber (4:30 PM – 8:30 PM)</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    <template x-for="slot in eveningSlots" :key="slot.val">
                                        <button type="button" @click="preferredTime = slot.val"
                                                class="py-2 px-3 rounded-lg text-xs font-medium border transition"
                                                :class="preferredTime === slot.val ? 'bg-clinic-700 text-white border-clinic-700' : 'bg-white text-stone-700 border-stone-300 hover:border-clinic-500'"
                                                x-text="slot.label"></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                        @error('preferred_time')<p class="text-red-600 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    <div class="pt-6 border-t border-stone-200">
                        <label for="message" class="block text-xs font-medium text-stone-600 mb-1.5">Notes or symptoms <span class="text-stone-400">(optional)</span></label>
                        <textarea name="message" id="message" rows="3" placeholder="Briefly share what is bothering you (toothache, sensitivity, cleaning, braces)..."
                                  class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">{{ old('message') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="bg-clinic-700 hover:bg-clinic-800 text-white px-7 py-3 rounded-lg font-semibold text-sm transition">
                            Request Serial
                        </button>
                        <a href="tel:{{ $clinicPhoneDigits }}" class="border border-stone-300 hover:bg-warm-50 text-stone-700 px-6 py-3 rounded-lg font-medium text-sm text-center transition">
                            Or call {{ $clinicPhone }}
                        </a>
                    </div>
                </form>
            </div>

            {{-- Clean Paper Summary --}}
            <div class="lg:col-span-4 space-y-5 sticky top-24">
                <div class="bg-warm-50 rounded-xl border border-stone-200 p-6">
                    <h3 class="text-sm font-semibold text-stone-900 pb-3 border-b border-stone-200">Your Serial Summary</h3>
                    <dl class="space-y-3 py-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Patient</dt>
                            <dd class="font-medium text-stone-900 text-right" x-text="patientName || '—'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Doctor</dt>
                            <dd class="font-medium text-stone-900 text-right" x-text="selectedDoctor ? selectedDoctor.name : '—'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Treatment</dt>
                            <dd class="font-medium text-stone-900 text-right" x-text="serviceName || 'General Check-up'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Date</dt>
                            <dd class="font-medium text-stone-900 text-right" x-text="preferredDate || '—'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-500">Time</dt>
                            <dd class="font-semibold text-clinic-800 text-right" x-text="timeLabel"></dd>
                        </div>
                    </dl>
                    <div class="pt-4 border-t border-stone-200 text-xs text-stone-600 space-y-1.5">
                        <p>{{ $clinicAddress }}</p>
                        <p>Reception will call to confirm your exact serial number.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
