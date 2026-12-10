@extends('layouts.frontend')

@section('title', 'Contact & Map — DentaDesk Dental Care')

@section('content')
@php
    $clinicPhone = $contactInfo->phone ?? '01638-209228';
    $clinicPhoneDigits = preg_replace('/[^0-9+]/', '', $clinicPhone);
    $clinicWhatsapp = $contactInfo->whatsapp ?? '8801638209228';
    $clinicEmail = $contactInfo->email ?? 'care@dentadesk.com.bd';
    $clinicAddress = $contactInfo->address ?? 'House 14, Patgram Road, Station Bazar, Jamalpur-2000';
@endphp

<section class="bg-warm-50 border-b border-stone-200 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-clinic-700 uppercase tracking-wide mb-2">Contact &amp; Directions</p>
        <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 tracking-tight mb-2">Visit or message our chamber</h1>
        <p class="text-sm sm:text-base text-stone-600 max-w-xl">Ask about treatment fees, braces installments, or urgent tooth pain — in English or Bangla.</p>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4 space-y-6">
                <div class="pb-5 border-b border-stone-200">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Chamber Address</h3>
                    <p class="text-sm text-stone-800 leading-relaxed">{{ $clinicAddress }}</p>
                </div>
                <div class="pb-5 border-b border-stone-200">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Serial &amp; Helpline</h3>
                    <a href="tel:{{ $clinicPhoneDigits }}" class="text-base font-semibold text-clinic-700 hover:underline block">{{ $clinicPhone }}</a>
                    <a href="mailto:{{ $clinicEmail }}" class="text-sm text-stone-600 hover:text-stone-900 block mt-0.5">{{ $clinicEmail }}</a>
                    @if($clinicWhatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $clinicWhatsapp) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-700 hover:underline mt-2">
                            <i class="fab fa-whatsapp"></i> Message on WhatsApp
                        </a>
                    @endif
                </div>
                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Chamber Hours</h3>
                    <p class="text-sm text-stone-800">Sat–Thu Morning: 10:00 AM – 2:00 PM</p>
                    <p class="text-sm text-stone-800">Sat–Thu Evening: 4:30 PM – 8:30 PM</p>
                    <p class="text-xs text-stone-500 mt-1">Friday: Closed (emergency calls answered)</p>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="border border-stone-200 rounded-xl p-6 sm:p-8 bg-white">
                    <h2 class="text-base font-semibold text-stone-900 mb-1">Send a message</h2>
                    <p class="text-xs text-stone-500 mb-6">Our reception coordinator usually replies within a few hours.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-xs font-medium text-stone-600 mb-1.5">Your Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g. Sajjad Hossain"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('name') border-red-500 @enderror" required>
                                @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-xs font-medium text-stone-600 mb-1.5">Email *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="name@example.com"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('email') border-red-500 @enderror" required>
                                @error('email')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-xs font-medium text-stone-600 mb-1.5">Mobile Number</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="017XX-XXXXXX"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none">
                            </div>
                            <div>
                                <label for="subject" class="block text-xs font-medium text-stone-600 mb-1.5">Subject *</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" placeholder="e.g. Root canal fee inquiry"
                                       class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('subject') border-red-500 @enderror" required>
                                @error('subject')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-xs font-medium text-stone-600 mb-1.5">Message *</label>
                            <textarea name="message" id="message" rows="4" placeholder="Write your question..."
                                      class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:border-clinic-600 focus:ring-1 focus:ring-clinic-600 outline-none @error('message') border-red-500 @enderror" required>{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="bg-clinic-700 hover:bg-clinic-800 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-12 rounded-xl overflow-hidden border border-stone-200 h-80 sm:h-96 bg-warm-50">
            @if(!empty($contactInfo->google_map_embed))
                {!! $contactInfo->google_map_embed !!}
            @else
                <iframe src="https://www.google.com/maps?q=Jamalpur+Sadar,+Bangladesh&output=embed" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
            @endif
        </div>
    </div>
</section>
@endsection
