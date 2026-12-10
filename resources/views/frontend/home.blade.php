@extends('layouts.frontend')

@section('title', 'DentaDesk Dental Care — Modern BMDC-Registered Dental Clinic in Jamalpur, Bangladesh')

@section('content')

@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
@endphp

{{-- Hero Section --}}
<section class="relative overflow-hidden bg-slate-950">
    {{-- Background Slider --}}
    <div id="hero-slider" class="absolute inset-0">
        <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=1600&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=1600&q=80')"></div>
        <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1629909613654-28e377c37b09?w=1600&q=80')"></div>
    </div>

    {{-- Clinical Gradient Overlays --}}
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-900/80 to-primary-950/55"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-28 md:pt-28 md:pb-36">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2.5 bg-white/10 backdrop-blur-md border border-white/15 rounded-full px-4 py-1.5 mb-6">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    <span class="text-primary-200 text-xs sm:text-sm font-semibold tracking-wide">BMDC Registered Dental Center · Jamalpur, Bangladesh</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[3.6rem] font-display font-bold text-white leading-[1.12] mb-5">
                    Gentle, Modern Dentistry <br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-300 via-teal-200 to-cyan-300">You Can Trust.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 mb-7 leading-relaxed max-w-xl">
                    Experience painless rotary root canals, ultrasonic scaling, braces, dental implants, and family oral care led by experienced Bangladeshi dental specialists with international sterilization standards.
                </p>

                <div class="flex flex-col sm:flex-row gap-3.5 mb-10">
                    <a href="{{ route('appointment.create') }}"
                       class="bg-primary-500 hover:bg-primary-600 text-white px-7 py-4 text-sm font-bold rounded-xl transition inline-flex items-center justify-center gap-2.5 shadow-lg shadow-primary-600/30">
                        <i class="fas fa-calendar-check"></i>
                        Book Online Appointment
                    </a>
                    <a href="tel:{{ $clinicPhoneDigits }}"
                       class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white px-7 py-4 text-sm font-bold rounded-xl transition inline-flex items-center justify-center gap-2.5">
                        <i class="fas fa-phone text-primary-300"></i>
                        Call {{ $clinicPhone }}
                    </a>
                    <a href="#fee-estimator"
                       class="text-primary-200 hover:text-white px-4 py-4 text-sm font-semibold inline-flex items-center justify-center gap-2 transition">
                        <i class="fas fa-calculator text-xs"></i>
                        Estimate Cost (৳)
                    </a>
                </div>

                {{-- Trust Metrics --}}
                <div class="grid grid-cols-3 gap-4 max-w-md pt-6 border-t border-white/15">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $doctors->count() }}+</div>
                        <div class="text-xs text-slate-400 mt-0.5">BMDC Specialists</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-white">5,000+</div>
                        <div class="text-xs text-slate-400 mt-0.5">Happy Smiles</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-primary-300">100%</div>
                        <div class="text-xs text-slate-400 mt-0.5">Autoclave Sterile</div>
                    </div>
                </div>
            </div>

            {{-- Floating Quick Booking Widget --}}
            <div class="lg:col-span-5">
                <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/40 p-6 sm:p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-primary-600">Instant Scheduling</span>
                            <h2 class="text-xl font-bold text-slate-900 mt-0.5">Quick Appointment Finder</h2>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-lg"></i>
                        </div>
                    </div>

                    <form action="{{ route('appointment.create') }}" method="GET" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Choose Treatment / Service</label>
                            <select name="service" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
                                <option value="">Any Dental Service</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Preferred Specialist</label>
                            <select name="doctor" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
                                <option value="">Any Available BMDC Doctor</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }} — {{ $doc->specialization }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Preferred Date</label>
                            <input type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 outline-none transition">
                        </div>

                        <button type="submit"
                                class="w-full bg-slate-900 hover:bg-primary-700 text-white py-3.5 px-5 rounded-xl font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                            Continue to Slot Selection
                            <i class="fas fa-arrow-right text-xs"></i>
                        </button>
                    </form>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span class="flex items-center gap-1.5"><i class="fas fa-shield-check text-emerald-500"></i> No Advance Fee</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-wallet text-primary-600"></i> Cash · bKash · Nagad</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Slider Dots --}}
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-2">
        <button class="hero-dot active w-3 h-2.5 rounded-full transition-all" data-slide="0" aria-label="Slide 1"></button>
        <button class="hero-dot w-2.5 h-2.5 rounded-full transition-all" data-slide="1" aria-label="Slide 2"></button>
        <button class="hero-dot w-2.5 h-2.5 rounded-full transition-all" data-slide="2" aria-label="Slide 3"></button>
    </div>
</section>

<style>
    .hero-slide { position: absolute; inset: 0; background-size: cover; background-position: center; opacity: 0; transition: opacity 1.2s ease-in-out; }
    .hero-slide.active { opacity: 1; }
    .hero-dot { background: rgba(255,255,255,0.35); }
    .hero-dot.active { background: #2dd4bf; width: 2rem; }
</style>

{{-- Clinical Standards Strip --}}
<section class="bg-white border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-shield-virus text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Class-B Autoclave</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Hospital-grade sealed sterilization for every patient.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-x-ray text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Digital RVG X-Ray</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Instant chairside imaging with 80% less radiation.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-hand-holding-heart text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Painless Rotary RCT</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Comfortable single-sitting root canal therapy.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-mobile-screen-button text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">bKash, Nagad & EMI</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Transparent BDT pricing with flexible braces plans.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Dental Services Grid --}}
@if($services->count() > 0)
<section class="py-20 bg-slate-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12 gap-4">
            <div>
                <span class="inline-block text-primary-600 text-xs font-bold uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full mb-3">Clinical Specialties</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Comprehensive Dental Services</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2 max-w-xl">From preventive ultrasonic scaling to rotary endodontics, orthodontics, and titanium implants — all under one sterile roof.</p>
            </div>
            <a href="{{ route('services.index') }}" class="text-primary-700 hover:text-primary-800 text-sm font-bold inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm hover:shadow transition self-start md:self-auto">
                Explore All Services <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($services as $service)
                <div class="group bg-white rounded-2xl p-6 border border-slate-200/80 hover:border-primary-300 hover:shadow-xl hover:shadow-primary-900/5 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center mb-5 group-hover:bg-primary-600 group-hover:text-white transition-colors">
                        <i class="{{ $service->icon ?? 'fas fa-tooth' }} text-lg"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-2 group-hover:text-primary-700 transition">{{ $service->title }}</h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed flex-1">{{ Str::limit($service->description, 115) }}</p>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('services.show', $service) }}" class="text-xs font-bold text-slate-700 hover:text-primary-600 inline-flex items-center gap-1 transition">
                            Details <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                        <a href="{{ route('appointment.create', ['service' => $service->title]) }}" class="text-xs font-bold text-primary-600 hover:text-primary-700 inline-flex items-center gap-1">
                            Book <i class="fas fa-calendar-plus text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Interactive BDT Treatment Cost Estimator --}}
<section id="fee-estimator" class="py-20 bg-white border-y border-slate-200/70" x-data="{
    selected: ['scaling'],
    items: [
        { id: 'consult', name: 'Consultation & Digital RVG X-Ray', price: 800, duration: '20 mins', tag: 'Diagnostics' },
        { id: 'scaling', name: 'Ultrasonic Scaling & Polishing', price: 1800, duration: '35 mins', tag: 'Preventive' },
        { id: 'filling', name: 'Tooth-Colored Composite Filling (Per Tooth)', price: 2200, duration: '30 mins', tag: 'Restorative' },
        { id: 'rct', name: 'Painless Rotary Root Canal (RCT)', price: 6500, duration: '45–60 mins', tag: 'Endodontics' },
        { id: 'pfm', name: 'PFM Porcelain Crown (Per Unit)', price: 5500, duration: '2 Visits', tag: 'Prosthetics' },
        { id: 'zirconia', name: 'German Zirconia Crown (Per Unit)', price: 12500, duration: '2 Visits', tag: 'Premium' },
        { id: 'wisdom', name: 'Wisdom Tooth Surgical Extraction', price: 5000, duration: '40 mins', tag: 'Oral Surgery' },
        { id: 'whitening', name: 'In-Clinic LED Laser Teeth Whitening', price: 8000, duration: '60 mins', tag: 'Cosmetic' }
    ],
    toggle(id) {
        if (this.selected.includes(id)) {
            this.selected = this.selected.filter(i => i !== id);
        } else {
            this.selected.push(id);
        }
    },
    get selectedItems() {
        return this.items.filter(i => this.selected.includes(i.id));
    },
    get totalCost() {
        return this.selectedItems.reduce((sum, i) => sum + i.price, 0);
    },
    get primaryService() {
        return this.selectedItems.length ? this.selectedItems[0].name : 'Dental Consultation & Digital X-Ray';
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block text-primary-600 text-xs font-bold uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full mb-3">Transparent Bangladeshi Pricing</span>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Interactive Treatment Cost Estimator</h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">Select one or more dental procedures below to calculate an approximate cost in Bangladeshi Taka (৳) before your visit.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <template x-for="item in items" :key="item.id">
                    <button type="button" @click="toggle(item.id)"
                            class="text-left p-4 rounded-2xl border-2 transition-all duration-200 flex items-start justify-between gap-3"
                            :class="selected.includes(item.id) ? 'border-primary-600 bg-primary-50/60 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300'">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 rounded-md border flex items-center justify-center mt-0.5 flex-shrink-0 transition"
                                 :class="selected.includes(item.id) ? 'bg-primary-600 border-primary-600 text-white' : 'border-slate-300 bg-white'">
                                <i class="fas fa-check text-[10px]" x-show="selected.includes(item.id)"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600" x-text="item.tag"></span>
                                <p class="text-sm font-bold text-slate-900 leading-snug mt-0.5" x-text="item.name"></p>
                                <p class="text-xs text-slate-500 mt-1"><i class="far fa-clock mr-1"></i><span x-text="item.duration"></span></p>
                            </div>
                        </div>
                        <span class="text-sm font-extrabold text-slate-900 whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                    </button>
                </template>
            </div>

            {{-- Summary Card --}}
            <div class="lg:col-span-4 bg-slate-900 text-white rounded-2xl p-6 sm:p-7 shadow-xl sticky top-24">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <h3 class="font-bold text-base">Your Estimate</h3>
                    <span class="text-xs bg-primary-500/20 text-primary-300 px-2.5 py-1 rounded-full font-semibold" x-text="selectedItems.length + ' selected'"></span>
                </div>

                <div class="py-4 space-y-2.5 min-h-[120px]">
                    <template x-if="selectedItems.length === 0">
                        <p class="text-sm text-slate-400 py-6 text-center">Select any procedure on the left to estimate your visit cost.</p>
                    </template>
                    <template x-for="item in selectedItems" :key="item.id">
                        <div class="flex items-center justify-between text-sm gap-2">
                            <span class="text-slate-300 truncate" x-text="item.name"></span>
                            <span class="font-semibold text-white whitespace-nowrap" x-text="'৳' + item.price.toLocaleString()"></span>
                        </div>
                    </template>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <div class="flex items-baseline justify-between mb-1">
                        <span class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Estimated Total</span>
                        <span class="text-3xl font-extrabold text-primary-400" x-text="'৳' + totalCost.toLocaleString()"></span>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-5">*Final fee is confirmed after clinical examination & RVG X-ray. Braces & implant EMI available.</p>

                    <a :href="'{{ route('appointment.create') }}?service=' + encodeURIComponent(primaryService)"
                       class="w-full bg-primary-500 hover:bg-primary-600 text-white py-3.5 px-5 rounded-xl font-bold text-sm transition flex items-center justify-center gap-2">
                        <i class="fas fa-calendar-check"></i>
                        Book Consultation Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Meet Our Specialists --}}
@if($doctors->count() > 0)
<section class="py-20 bg-slate-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12 gap-4">
            <div>
                <span class="inline-block text-primary-600 text-xs font-bold uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full mb-3">BMDC Certified Team</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Meet Our Dental Specialists</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2 max-w-xl">Graduates from SOMC, Dhaka Dental College, BSMMU, and CMC committed to ethical, gentle dental care.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="text-primary-700 hover:text-primary-800 text-sm font-bold inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm hover:shadow transition self-start md:self-auto">
                View All Doctors <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $doctor)
                <div class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 hover:border-primary-300 hover:shadow-xl transition-all duration-300 flex flex-col">
                    <div class="relative h-60 bg-slate-100 overflow-hidden">
                        @if($doctor->photo)
                            <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-slate-100">
                                <i class="fas fa-user-doctor text-primary-300 text-5xl"></i>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                            BMDC {{ $doctor->registration_number }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-slate-900 text-base group-hover:text-primary-700 transition">{{ $doctor->name }}</h3>
                        <p class="text-xs font-semibold text-primary-600 mt-0.5">{{ $doctor->specialization }}</p>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $doctor->qualification }}</p>
                        <p class="text-[11px] text-slate-400 mt-2.5 flex items-start gap-1.5">
                            <i class="far fa-clock text-primary-500 mt-0.5"></i>
                            <span>{{ $doctor->visiting_hours }}</span>
                        </p>
                        <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center gap-2">
                            <a href="{{ route('doctors.show', $doctor) }}" class="flex-1 text-center text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 py-2 rounded-lg transition">Profile</a>
                            <a href="{{ route('appointment.create', ['doctor' => $doctor->id]) }}" class="flex-1 text-center text-xs font-semibold text-white bg-primary-600 hover:bg-primary-700 py-2 rounded-lg transition">Book</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Patient Testimonials --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block text-primary-600 text-xs font-bold uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full mb-3">Patient Stories</span>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Trusted by Families Across Jamalpur</h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">Real experiences from our patients who chose DentaDesk for painless, transparent dental treatment.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $reviews = [
                    ['name' => 'Md. Rafiqul Islam', 'area' => 'Station Road, Jamalpur', 'treatment' => 'Root Canal & Zirconia Crown', 'quote' => 'I was terrified of root canal pain, but Dr. Sher Shah completed my rotary RCT completely pain-free and fitted a German Zirconia crown that looks just like my natural tooth.'],
                    ['name' => 'Tasnim Akter', 'area' => 'Dewanpara, Jamalpur', 'treatment' => 'Ceramic Braces', 'quote' => 'Dr. Farzana Yasmin explained every step of my orthodontic journey clearly. Paying monthly installments via bKash made braces very affordable for our family.'],
                    ['name' => 'Kamrul Hasan Bhuiyan', 'area' => 'Sarishabari, Jamalpur', 'treatment' => 'Wisdom Tooth Surgery', 'quote' => 'Very hygienic chamber with sealed autoclave packets opened right in front of me. As a diabetic patient, they monitored everything carefully and recovery was smooth.'],
                ];
            @endphp
            @foreach($reviews as $rev)
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200/70 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-xs mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed mb-5">"{{ $rev['quote'] }}"</p>
                    </div>
                    <div class="pt-4 border-t border-slate-200/70 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $rev['name'] }}</p>
                            <p class="text-xs text-slate-500">{{ $rev['area'] }}</p>
                        </div>
                        <span class="text-[11px] font-semibold bg-primary-50 text-primary-700 px-2.5 py-1 rounded-full">{{ $rev['treatment'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Interactive FAQ Accordion --}}
<section class="py-20 bg-slate-50/70 border-t border-slate-200/70" x-data="{ openFaq: 0 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-primary-600 text-xs font-bold uppercase tracking-widest bg-primary-50 px-3 py-1 rounded-full mb-3">Common Questions</span>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Frequently Asked Questions</h2>
        </div>

        @php
            $faqs = [
                ['q' => 'Is Root Canal Treatment (RCT) painful at DentaDesk?', 'a' => 'No. We perform rotary root canal therapy under effective local anesthesia using electronic apex locators and digital RVG X-rays, making the procedure virtually painless—often completed in a single sitting.'],
                ['q' => 'Do you accept bKash, Nagad, and debit/credit cards?', 'a' => 'Yes! Patients can pay comfortably via Cash (BDT), bKash, Nagad, or bank cards. For orthodontic braces and dental implants, we also offer flexible monthly installment plans.'],
                ['q' => 'What are your clinic hours and are you open on Fridays?', 'a' => 'We are open Saturday to Thursday from 10:00 AM to 2:00 PM (Morning) and 4:30 PM to 8:30 PM (Evening). Regular clinic hours are closed on Fridays, though emergency toothache guidance is available by phone/WhatsApp.'],
                ['q' => 'How do you sterilize dental instruments?', 'a' => 'Every handpiece and surgical instrument undergoes ultrasonic cleaning followed by sealed Class-B autoclave sterilization. Fresh sterile pouches are opened in front of every patient.'],
            ];
        @endphp

        <div class="space-y-3">
            @foreach($faqs as $i => $faq)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden transition">
                    <button type="button" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50 transition">
                        <span class="font-bold text-slate-900 text-sm sm:text-base">{{ $faq['q'] }}</span>
                        <i class="fas fa-chevron-down text-primary-600 text-xs transition-transform duration-200" :class="openFaq === {{ $i }} ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="openFaq === {{ $i }}" x-collapse x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Final CTA Banner --}}
<section class="relative bg-gradient-to-br from-slate-900 via-primary-950 to-slate-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl">
                <span class="text-primary-300 text-xs font-bold uppercase tracking-widest">Ready for a Healthier Smile?</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-white mt-2 mb-3">Book Your Visit at DentaDesk Today</h2>
                <p class="text-slate-300 text-sm sm:text-base">
                    Visit us at {{ $clinicAddress }}, call {{ $clinicPhone }}, or reserve your preferred time slot online in under 30 seconds.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="{{ route('appointment.create') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-7 py-4 text-sm font-bold rounded-xl transition text-center inline-flex items-center justify-center gap-2 shadow-lg">
                    <i class="fas fa-calendar-check"></i> Book Online
                </a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-7 py-4 text-sm font-bold rounded-xl transition text-center inline-flex items-center justify-center gap-2">
                    <i class="fab fa-whatsapp text-base"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (function() {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        if (!slides.length) return;
        let current = 0;
        function goTo(index) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            current = index;
            slides[current].classList.add('active');
            dots[current].classList.add('active');
        }
        dots.forEach(dot => dot.addEventListener('click', () => goTo(parseInt(dot.dataset.slide))));
        setInterval(() => goTo((current + 1) % slides.length), 5500);
    })();
</script>
@endpush

@endsection
