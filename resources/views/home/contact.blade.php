@extends('layouts.base')

@section('title', 'Contact us')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php
    // Contact routes come only from Settings, so nothing here claims a phone
    // line, opening hours or office the client has not given us.
    $channels = [
        ['fa-envelope', 'Email', $settings->contact_email, 'mailto:' . $settings->contact_email],
    ];
    if (!empty($settings->whatsapp)) {
        $channels[] = ['fa-brands fa-whatsapp', 'WhatsApp', $settings->whatsapp, 'https://wa.me/' . preg_replace('/\D/', '', $settings->whatsapp)];
    }
    if (!empty($settings->location)) {
        $channels[] = ['fa-location-dot', 'Address', $settings->location, null];
    }
    $field = 'w-full rounded-lg border-0 bg-white px-4 py-3 text-[15px] text-gray-900 ring-1 ring-inset ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-500';
@endphp

<x-page-hero image="contact" crumb="Contact" eyebrow="Contact"
             title="Talk to the" highlight="team"
             intro="Questions about a shipment, a quote or anything else: send us a message and we will get back to you." />

<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid gap-12 lg:grid-cols-12 lg:gap-16">

        <div class="lg:col-span-5">
            <x-section-heading align="left" eyebrow="Get in touch" title="We are here to help"
                               intro="Tell us what you need and the people handling your freight will answer. If it is about a shipment, include its tracking number." />

            <div class="mt-8 space-y-3" data-animate-group="100">
                @foreach ($channels as [$icon, $label, $value, $href])
                    <div data-animate class="flex items-center gap-4 rounded-2xl bg-[#f5f5f5] p-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-accent-400 text-primary-900">
                            <i class="{{ str_contains($icon, 'fa-brands') ? $icon : 'fas ' . $icon }}" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm text-gray-500">{{ $label }}</p>
                            @if ($href)
                                <a href="{{ $href }}" class="block truncate font-medium text-gray-900 hover:text-accent-700">{{ $value }}</a>
                            @else
                                <p class="font-medium text-gray-900">{{ $value }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach

                <a data-animate href="{{ url('/order') }}" class="group flex items-center gap-4 rounded-2xl bg-primary-900 p-4 text-white">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/10 text-accent-400">
                        <i class="fas fa-box" aria-hidden="true"></i>
                    </span>
                    <span class="flex-1">
                        <span class="block text-sm text-white/60">Already shipping?</span>
                        <span class="block font-medium">Track your shipment</span>
                    </span>
                    <i class="fas fa-arrow-right text-xs text-accent-400 transition group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7" data-animate="right">
            <div class="rounded-[30px] bg-[#f5f5f5] p-6 sm:p-10">
                <h2 class="font-heading text-2xl sm:text-3xl font-normal tracking-[-0.03em] text-gray-900">Send us a message</h2>

                @if (session('success'))
                    <p class="mt-5 flex items-start gap-3 rounded-xl bg-green-50 p-4 text-green-800 ring-1 ring-inset ring-green-200" role="status">
                        <i class="fas fa-circle-check mt-0.5" aria-hidden="true"></i>{{ trim(session('success')) }}
                    </p>
                @endif
                @if (session('error'))
                    <p class="mt-5 flex items-start gap-3 rounded-xl bg-red-50 p-4 text-red-800 ring-1 ring-inset ring-red-200" role="alert">
                        <i class="fas fa-circle-exclamation mt-0.5" aria-hidden="true"></i>{{ session('error') }}
                    </p>
                @endif
                @if ($errors->any())
                    <ul class="mt-5 space-y-1 rounded-xl bg-red-50 p-4 text-sm text-red-800 ring-1 ring-inset ring-red-200" role="alert">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('enquiry') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="subject" class="mb-1.5 block text-sm font-medium text-gray-700">Subject</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="A shipment, a quote, something else" class="{{ $field }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="mb-1.5 block text-sm font-medium text-gray-700">Message</label>
                        <textarea id="message" name="message" rows="5" required placeholder="How can we help?" class="{{ $field }}">{{ old('message') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <x-button icon="fa-paper-plane">Send message</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<x-cta-panel />

@endsection
