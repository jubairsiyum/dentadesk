@extends('layouts.frontend')

@section('title', 'Contact & Directions — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000, Bangladesh';
@endphp

<section class="bg-gradient-to-b from-[#EBF4FA] to-white border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-primary-700 text-[11px] font-mono font-semibold uppercase tracking-wider bg-white border border-sky-200 px-2.5 py-0.5 rounded mb-2">Chamber Desk & Location</span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Contact & Clinic Location</h1>
        <p class="text-slate-600 text-xs sm:text-sm max-w-xl mt-1">Have a question about root canal fees, braces EMI, or emergency tooth pain? Reach out anytime.</p>
    </div>
</section>

<section class="py-16 bg-slate-50/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Contact Info Cards --}}
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Clinic Address</h4>
                        <p class="text-slate-600 text-xs mt-1 leading-relaxed">{{ $clinicAddress }}</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Appointment Hotline</h4>
                        <a href="tel:{{ $clinicPhoneDigits }}" class="text-primary-600 font-bold text-sm mt-1 block hover:underline">{{ $clinicPhone }}</a>
                        <a href="mailto:{{ $clinicEmail }}" class="text-slate-500 text-xs mt-0.5 block hover:text-primary-600">{{ $clinicEmail }}</a>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">WhatsApp Desk</h4>
                        <p class="text-slate-500 text-xs mt-0.5 mb-2">Send X-ray photos or ask quick treatment queries.</p>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700">
                            Start WhatsApp Chat <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-sm">Visiting Hours</h4>
                        <p class="text-slate-600 text-xs mt-1">Sat–Thu Morning: 10:00 AM – 2:00 PM</p>
                        <p class="text-slate-600 text-xs">Sat–Thu Evening: 4:30 PM – 8:30 PM</p>
                        <p class="text-amber-600 font-semibold text-xs mt-1">Friday: Closed (Emergency on call)</p>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-7 sm:p-9">
                    <h3 class="text-xl font-bold text-slate-900 mb-1">Send Us a Message</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mb-6">You can write in English or Bangla — our coordinator usually replies within a few hours.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Your Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g. Sajjad Hossain"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('name') border-red-500 @enderror" required>
                                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="name@example.com"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('email') border-red-500 @enderror" required>
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Phone Number</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="017XX-XXXXXX"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('phone') border-red-500 @enderror">
                                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="subject" class="block text-xs font-semibold text-slate-700 mb-1.5">Subject *</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="e.g. Braces cost & installment"
                                       class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('subject') border-red-500 @enderror" required>
                                @error('subject')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-semibold text-slate-700 mb-1.5">Message *</label>
                            <textarea name="message" id="message" rows="5" placeholder="Write your question or dental concern..."
                                      class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary-500/20 focus:border-primary-600 outline-none transition @error('message') border-red-500 @enderror" required>{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-7 py-3.5 rounded-xl font-bold text-sm transition shadow-md shadow-primary-600/20 inline-flex items-center gap-2">
                            <i class="fas fa-paper-plane text-xs"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Live Google Map --}}
        <div class="mt-12 bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 h-80 sm:h-96">
            @if(!empty($contactInfo->google_map_embed))
                {!! $contactInfo->google_map_embed !!}
            @else
                <iframe src="https://www.google.com/maps?q=Jamalpur+Sadar,+Bangladesh&output=embed" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
            @endif
        </div>
    </div>
</section>
@endsection
