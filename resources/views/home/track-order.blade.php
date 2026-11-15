@extends('layouts.base')

@section('title', 'Track your shipment')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php
    $site = $settings->site_name;
    // Real codes start with the site name's first two characters, uppercased,
    // exactly as ShipmentController builds them, so the example always matches.
    $prefix = strtoupper(substr($site, 0, 2));
@endphp

<x-page-hero image="track" size="lg" crumb="Track a shipment" eyebrow="Track and trace"
             title="Where is your" highlight="shipment now?"
             intro="Enter your tracking number for the latest status, every recorded stop and the route on a map.">
    <form method="POST" action="{{ route('trackingresult') }}" class="max-w-xl">
        @csrf
        <input type="hidden" name="dropdown" value="cid">
        @if (Session::has('error'))
            <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-red-500/90 px-4 py-1.5 text-sm font-medium text-white" role="alert">
                <i class="fas fa-exclamation-circle" aria-hidden="true"></i> That tracking number was not found
            </p>
        @endif
        <div class="flex flex-col sm:flex-row items-stretch gap-2 rounded-xl bg-white/10 backdrop-blur-md ring-1 ring-inset ring-white/25 p-2">
            <div class="relative flex-1">
                <i class="fas fa-box absolute left-5 top-1/2 -translate-y-1/2 text-white/50 text-sm" aria-hidden="true"></i>
                <input type="text" name="trackingnumber" required
                       placeholder="Enter your tracking number" aria-label="Tracking number"
                       class="w-full bg-transparent pl-12 pr-4 py-3 text-base text-white placeholder-white/60 border-0 focus:ring-0 focus:outline-none">
            </div>
            <button type="submit"
                    class="group inline-flex items-center justify-center gap-3 rounded-lg bg-accent-400 hover:bg-accent-300 pl-6 pr-2 py-2.5 font-bold text-primary-900 transition whitespace-nowrap">
                Track it
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-primary-900 text-accent-400 group-hover:translate-x-0.5 transition">
                    <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                </span>
            </button>
        </div>
    </form>
</x-page-hero>

{{-- What the result shows --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="What you will see" title="The whole journey on one page" />

        <div class="mt-12 lg:mt-[60px] grid gap-6 md:grid-cols-3" data-animate-group="120">
            @foreach ([
                ['fa-location-crosshairs', 'Live status', 'The latest status and where the shipment was last recorded, updated each time it is handled.'],
                ['fa-calendar-check', 'Expected delivery', 'The delivery date on the booking, so you can plan for its arrival.'],
                ['fa-clock-rotate-left', 'Full history', 'Every stop from collection onwards, with dates, places and notes, plus the route on a map.'],
            ] as [$icon, $title, $body])
                <div data-animate class="rounded-[24px] bg-[#f5f5f5] p-7 transition hover:-translate-y-1">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-accent-400 text-primary-900">
                        <i class="fas {{ $icon }}" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-5 font-heading text-xl font-medium text-gray-900">{{ $title }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-gray-600">{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Where to find the number --}}
<div class="p-2">
<section class="rounded-[24px] bg-[#f5f5f5] py-20 lg:py-[120px]">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div data-animate="left">
            <img src="{{ asset('temp/custom/images/tracking.jpg') }}" alt="Hands holding a box with barcode labels"
                 class="aspect-[9/8] w-full rounded-[24px] object-cover" loading="lazy" decoding="async">
        </div>
        <div>
            <x-section-heading align="left" eyebrow="Tracking tips" title="Where to find your tracking number" />
            <ul class="mt-8 space-y-4" data-animate-group="100">
                @foreach ([
                    'It is on your booking confirmation email and on your shipping receipt.',
                    'It starts with ' . $prefix . ', for example ' . $prefix . '-4821-K7PQ2MX9.',
                    'Enter it exactly as shown, including the dashes.',
                    'A new booking can take a few hours to appear while it is being processed.',
                ] as $tip)
                    <li data-animate class="flex items-start gap-3 rounded-xl bg-white p-4 text-[15px] text-gray-700">
                        <i class="fas fa-check mt-[5px] text-sm text-accent-600" aria-hidden="true"></i>{{ $tip }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
</div>

{{-- Tracking questions, numbered like the home page FAQ --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Help" title="Tracking questions" />

        <ol class="mt-12 lg:mt-16" data-steps>
            @foreach ([
                ['What do I need to track my shipment?', 'Only your tracking number. It is given to you when the shipment is booked and is on your confirmation email and shipping receipt.'],
                ['How often is the tracking updated?', 'Each time the shipment is handled: when it is collected, moves between legs, is held or cleared at customs, and when it is delivered.'],
                ['What if my tracking number is not found?', 'Check that it is typed exactly as shown, including the dashes. A brand new booking can take a few hours to appear. If it still does not show, contact us and we will look it up.'],
                ['Can I track several shipments at once?', 'The tracking page shows one shipment at a time, so enter each number separately. If you are sending regularly, contact us and we will keep you posted on all of them.'],
            ] as $i => [$q, $a])
                <li class="grid gap-3 py-8 lg:grid-cols-2 lg:gap-16 {{ $loop->last ? '' : 'border-b border-gray-200' }}" style="transition-delay: {{ $i * 90 }}ms">
                    <div class="flex items-start gap-5">
                        <span data-step-marker class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-medium text-gray-600">{{ $i + 1 }}</span>
                        <h3 class="pt-1.5 font-heading text-lg sm:text-xl font-semibold text-gray-900">{{ $q }}</h3>
                    </div>
                    <p class="pl-[60px] text-base leading-relaxed text-gray-700 lg:pl-0 lg:pt-1.5">{{ $a }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Help panel --}}
<div class="p-2">
<section class="panel-dark relative overflow-hidden rounded-[24px]">
    <div class="relative z-10 max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid items-center gap-8 lg:grid-cols-2">
        <div>
            <h2 data-reveal="0" class="font-heading text-4xl sm:text-5xl font-light leading-[1.12] sm:leading-[1.12] tracking-[-0.045em] text-white">Need a hand with a shipment?</h2>
            <p data-animate class="mt-4 max-w-[46ch] text-base leading-relaxed text-white/75" style="--d: 150ms">Send us your tracking number and question, and the team handling it will get back to you.</p>
        </div>
        <div data-animate class="flex flex-wrap gap-3 lg:justify-end" style="--d: 250ms">
            <x-button href="{{ url('/contact') }}">Contact us</x-button>
            <x-button href="{{ url('/faq') }}" variant="ghost-dark">Read the FAQ</x-button>
        </div>
    </div>
</section>
</div>

@endsection
