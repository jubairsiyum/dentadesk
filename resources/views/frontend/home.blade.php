@extends('layouts.frontend')

@section('title', 'DentaDesk Dental Care — Patgram Road, Jamalpur')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000';
@endphp

{{-- Daylight Editorial Hero --}}
<section class="bg-warm-50 border-b border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <p class="text-xs font-medium text-clinic-700 tracking-wide uppercase mb-4">
                    Patgram Road, Station Bazar · Jamalpur
                </p>
                <h1 class="font-serif text-4xl sm:text-5xl text-stone-900 leading-[1.12] tracking-tight mb-5">
                    Careful, honest dental care for your whole family.
                </h1>
                <p class="text-base text-stone-600 leading-relaxed mb-8 max-w-lg">
                    Whether you are coming in for a routine scaling, a sudden toothache, a root canal, or braces for your child, our doctors take the time to listen, show you your digital X-ray, and explain every treatment and fee clearly before we begin.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 mb-9">
                    <a href="{{ route('appointment.create') }}"
                       class="bg-clinic-700 hover:bg-clinic-800 text-white px-6 py-3.5 rounded-lg text-sm font-semibold transition text-center">
                        Book a Serial Online
                    </a>
                    <a href="tel:{{ $clinicPhoneDigits }}"
                       class="bg-white hover:bg-warm-100 text-stone-800 border border-stone-300 px-6 py-3.5 rounded-lg text-sm font-semibold transition text-center">
                        <i class="fas fa-phone text-clinic-700 text-xs mr-1.5"></i> Call {{ $clinicPhone }}
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-stone-200 text-xs text-stone-600">
                    <div>
                        <p class="font-semibold text-stone-900 text-sm">{{ $doctors->count() }} Specialists</p>
                        <p class="mt-0.5">BMDC Registered</p>
                    </div>
                    <div>
                        <p class="font-semibold text-stone-900 text-sm">Autoclave Sterile</p>
                        <p class="mt-0.5">Sealed per patient</p>
                    </div>
                    <div>
                        <p class="font-semibold text-stone-900 text-sm">Transparent Fees</p>
                        <p class="mt-0.5">Cash · bKash · Nagad</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-white p-2.5 rounded-xl border border-stone-200 shadow-sm">
                    <div class="aspect-[4/3] rounded-lg overflow-hidden bg-stone-100">
                        <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=1100&q=80"
                             alt="DentaDesk Dental Care Chamber in Jamalpur"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="pt-3 px-1.5 pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-stone-500">
                        <span class="font-medium text-stone-700">Led by Dr. Sher Shah, BDS (SOMC) · BMDC D-10448</span>
                        <span>Sat–Thu: 10 AM–2 PM &amp; 4:30–8:30 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Simple Quick Serial Bar --}}
<section class="bg-white border-b border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <form action="{{ route('appointment.create') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label class="block text-xs font-medium text-stone-500 mb-1">What brings you in?</label>
                <select name="service" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-stone-800 focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                    <option value="">General Check-up / Any Treatment</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-stone-500 mb-1">Doctor</label>
                <select name="doctor" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-stone-800 focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                    <option value="">Any Available Doctor</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-stone-500 mb-1">Preferred Date</label>
                <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                       class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-stone-800 focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
            </div>
            <div class="lg:col-span-2">
                <button type="submit" class="w-full bg-stone-900 hover:bg-clinic-800 text-white py-2.5 px-4 rounded-lg text-sm font-medium transition">
                    Choose Time
                </button>
            </div>
        </form>
    </div>
</section>

{{-- Treatments & Care --}}
@if($services->count() > 0)
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="max-w-xl">
                <h2 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight">Treatments we provide</h2>
                <p class="text-sm sm:text-base text-stone-600 mt-2">Everything from routine scaling and children's check-ups to painless root canals, braces, and crowns — done calmly and cleanly.</p>
            </div>
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-clinic-700 hover:text-clinic-900 underline underline-offset-4">
                See all treatments
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($services as $service)
                <div class="border border-stone-200 rounded-xl p-5 hover:border-clinic-400 transition flex flex-col justify-between bg-white">
                    <div>
                        <div class="w-9 h-9 rounded-lg bg-warm-100 text-clinic-700 flex items-center justify-center mb-4">
                            <i class="{{ $service->icon ?? 'fas fa-tooth' }} text-sm"></i>
                        </div>
                        <h3 class="text-base font-semibold text-stone-900 mb-2 leading-snug">{{ $service->title }}</h3>
                        <p class="text-sm text-stone-600 leading-relaxed">{{ Str::limit($service->description, 110) }}</p>
                    </div>
                    <div class="mt-5 pt-3 border-t border-stone-100 flex items-center justify-between text-xs font-medium">
                        <a href="{{ route('services.show', $service) }}" class="text-stone-600 hover:text-stone-900">Read more</a>
                        <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="text-clinic-700 hover:text-clinic-900">Book serial &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Tactile BDT Fee Estimator --}}
<section id="fee-estimator" class="py-16 md:py-20 bg-warm-50 border-y border-stone-200" x-data="{
    selected: ['scaling'],
    items: [
        { id: 'consult', name: 'Consultation & Digital RVG X-Ray', price: 800, duration: '20 min' },
        { id: 'scaling', name: 'Ultrasonic Scaling & Polishing', price: 1800, duration: '35 min' },
        { id: 'filling', name: 'Tooth-Colored Composite Filling (per tooth)', price: 2200, duration: '30 min' },
        { id: 'rct', name: 'Rotary Root Canal Treatment (RCT)', price: 6500, duration: '45–60 min' },
        { id: 'pfm', name: 'PFM Porcelain Crown (per unit)', price: 5500, duration: '2 visits' },
        { id: 'zirconia', name: 'German Zirconia Crown (per unit)', price: 12500, duration: '2 visits' },
        { id: 'wisdom', name: 'Wisdom Tooth Surgical Extraction', price: 5000, duration: '40 min' },
        { id: 'whitening', name: 'In-Clinic LED Teeth Whitening', price: 8000, duration: '60 min' }
    ],
    toggle(id) {
        this.selected = this.selected.includes(id)
            ? this.selected.filter(i => i !== id)
            : [...this.selected, id];
    },
    get selectedItems() { return this.items.filter(i => this.selected.includes(i.id)); },
    get totalCost() { return this.selectedItems.reduce((sum, i) => sum + i.price, 0); },
    get primaryService() { return this.selectedItems.length ? this.selectedItems[0].name : 'Dental Consultation & Digital X-Ray'; }
}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <h2 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight">Approximate treatment fees (BDT)</h2>
            <p class="text-sm sm:text-base text-stone-600 mt-2">Tick the procedures you are curious about to get a realistic idea of cost before visiting. Exact fees are always confirmed after your check-up.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 bg-white rounded-xl border border-stone-200 divide-y divide-stone-100">
                <template x-for="item in items" :key="item.id">
                    <label class="flex items-center justify-between gap-4 px-5 py-4 cursor-pointer hover:bg-warm-50/70 transition">
                        <div class="flex items-center gap-3.5">
                            <input type="checkbox" :checked="selected.includes(item.id)" @change="toggle(item.id)"
                                   class="w-4 h-4 rounded border-stone-300 text-clinic-700 focus:ring-clinic-600">
                            <div>
                                <p class="text-sm font-medium text-stone-900" x-text="item.name"></p>
                                <p class="text-xs text-stone-500" x-text="'Approx. ' + item.duration"></p>
                            </div>
                        </div>
                        <span class="text-sm font-semibold text-stone-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                    </label>
                </template>
            </div>

            <div class="lg:col-span-4 bg-white rounded-xl border border-stone-200 p-6 sticky top-24">
                <h3 class="text-sm font-semibold text-stone-900 pb-3 border-b border-stone-200">Estimated Visit Cost</h3>

                <div class="py-4 space-y-2 min-h-[100px]">
                    <template x-if="selectedItems.length === 0">
                        <p class="text-sm text-stone-400 py-4">Select any treatment from the list to estimate.</p>
                    </template>
                    <template x-for="item in selectedItems" :key="item.id">
                        <div class="flex justify-between gap-2 text-sm">
                            <span class="text-stone-600 truncate" x-text="item.name"></span>
                            <span class="font-medium text-stone-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                        </div>
                    </template>
                </div>

                <div class="pt-4 border-t border-stone-200">
                    <div class="flex items-baseline justify-between mb-2">
                        <span class="text-sm text-stone-600">Estimated Total</span>
                        <span class="font-serif text-3xl text-clinic-800 font-semibold" x-text="'৳' + totalCost.toLocaleString()"></span>
                    </div>
                    <p class="text-xs text-stone-500 mb-5">Monthly installments available for braces and implants. Cash, bKash &amp; Nagad accepted.</p>
                    <a :href="'{{ route('appointment.create') }}?service=' + encodeURIComponent(primaryService)"
                       class="block w-full text-center bg-clinic-700 hover:bg-clinic-800 text-white py-3 rounded-lg text-sm font-semibold transition">
                        Book a Consultation
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Our Doctors --}}
@if($doctors->count() > 0)
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="max-w-xl">
                <h2 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight">Meet our doctors</h2>
                <p class="text-sm sm:text-base text-stone-600 mt-2">BMDC-registered dental surgeons from SOMC, Dhaka Dental College, BSMMU, and CMC practicing right here in Jamalpur.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-sm font-semibold text-clinic-700 hover:text-clinic-900 underline underline-offset-4">
                Full doctor profiles
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $doctor)
                <div class="border border-stone-200 rounded-xl overflow-hidden bg-white flex flex-col">
                    <div class="aspect-[4/4] bg-stone-100 overflow-hidden">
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
                            <h3 class="font-semibold text-stone-900 text-base">{{ $doctor->name }}</h3>
                            <p class="text-xs font-medium text-clinic-700 mt-0.5">{{ $doctor->specialization }}</p>
                            <p class="text-xs text-stone-500 mt-2">{{ $doctor->qualification }}</p>
                            <p class="text-[11px] text-stone-500 mt-2">BMDC Reg. {{ $doctor->registration_number }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs font-medium">
                            <a href="{{ route('doctors.show', $doctor) }}" class="text-stone-600 hover:text-stone-900">Profile</a>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="text-clinic-700 hover:text-clinic-900">Book serial &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Patient Notes --}}
<section class="py-16 bg-warm-50 border-t border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-stone-900 tracking-tight mb-8">Words from our patients</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $reviews = [
                    ['name' => 'Md. Rafiqul Islam', 'area' => 'Station Road, Jamalpur', 'treatment' => 'Root Canal & Zirconia Crown', 'quote' => 'I put off my molar pain for months out of fear. Dr. Sher Shah explained the X-ray patiently and finished the root canal without any pain at all.'],
                    ['name' => 'Tasnim Akter', 'area' => 'Dewanpara, Jamalpur', 'treatment' => 'Ceramic Braces', 'quote' => 'Dr. Farzana never rushes appointments. Being able to pay monthly braces installments through bKash made it easy for our family.'],
                    ['name' => 'Kamrul Hasan Bhuiyan', 'area' => 'Sarishabari, Jamalpur', 'treatment' => 'Wisdom Tooth Surgery', 'quote' => 'Very clean chamber. They opened freshly sealed sterile instruments in front of me and checked my sugar levels carefully before extraction.'],
                ];
            @endphp
            @foreach($reviews as $rev)
                <div class="pt-5 border-t border-stone-300">
                    <p class="text-sm text-stone-700 leading-relaxed mb-4">"{{ $rev['quote'] }}"</p>
                    <p class="text-sm font-semibold text-stone-900">{{ $rev['name'] }}</p>
                    <p class="text-xs text-stone-500">{{ $rev['area'] }} · {{ $rev['treatment'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Common Questions --}}
<section class="py-16 bg-white border-t border-stone-200" x-data="{ openFaq: 0 }">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-serif text-3xl text-stone-900 tracking-tight mb-8">Common questions before visiting</h2>
        @php
            $faqs = [
                ['q' => 'Does a root canal hurt?', 'a' => 'No. We numb the tooth properly with local anesthesia and use a rotary endodontic system with digital RVG X-rays. Most patients say it feels similar to getting a regular filling.'],
                ['q' => 'Can I pay with bKash or Nagad?', 'a' => 'Yes, we accept Cash, bKash, Nagad, and debit/credit cards. For braces and dental implants, we also split payments into comfortable monthly installments.'],
                ['q' => 'Are you open on Fridays?', 'a' => 'Regular chamber hours are Saturday to Thursday (10 AM–2 PM and 4:30 PM–8:30 PM). We are closed on Fridays, though you can still call or message us on WhatsApp for urgent toothache advice.'],
                ['q' => 'How do you keep instruments sterile?', 'a' => 'All dental handpieces and surgical tools are cleaned ultrasonically and sealed in Class-B autoclave sterilization pouches that are opened right before your appointment.'],
            ];
        @endphp
        <div class="divide-y divide-stone-200 border-y border-stone-200">
            @foreach($faqs as $i => $faq)
                <div>
                    <button type="button" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}"
                            class="w-full py-4 text-left flex items-center justify-between gap-4">
                        <span class="font-medium text-stone-900 text-sm sm:text-base">{{ $faq['q'] }}</span>
                        <i class="fas fa-plus text-stone-400 text-xs transition-transform" :class="openFaq === {{ $i }} ? 'rotate-45 text-clinic-700' : ''"></i>
                    </button>
                    <div x-show="openFaq === {{ $i }}" x-cloak class="pb-4 text-sm text-stone-600 leading-relaxed">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Simple Closing Block --}}
<section class="py-14 bg-clinic-800 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h2 class="font-serif text-2xl sm:text-3xl mb-1.5">Need a check-up or having tooth pain?</h2>
            <p class="text-clinic-100 text-sm">Visit us at {{ $clinicAddress }}, or book your serial online in half a minute.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('appointment.create') }}" class="bg-white text-clinic-900 hover:bg-warm-100 px-6 py-3 rounded-lg text-sm font-semibold transition">
                Book a Serial
            </a>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="border border-clinic-300/50 text-white hover:bg-clinic-700 px-6 py-3 rounded-lg text-sm font-semibold transition">
                <i class="fab fa-whatsapp mr-1.5"></i> WhatsApp Us
            </a>
        </div>
    </div>
</section>
@endsection
