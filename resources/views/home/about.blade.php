@extends('layouts.base')

@section('title', 'About us')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php $site = $settings->site_name; @endphp

<x-page-hero image="about" crumb="About" eyebrow="About us"
             title="Logistics experts who" highlight="keep you posted"
             :intro="$site . ' books, moves and tracks freight by air, ocean, road and rail, with one tracking number from collection to delivery.'" />

{{-- Who we are. Plain statements of what the company does; no figures, awards
     or client names, none of which could be backed up. --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid gap-12 lg:grid-cols-12 lg:gap-16 items-center">
        <div class="lg:col-span-6">
            <x-section-heading align="left" eyebrow="Who we are" title="One team for every leg of the journey" />

            <div data-animate class="mt-6 space-y-4 text-base leading-relaxed text-gray-600" style="--d: 200ms">
                <p>{{ $site }} arranges freight for businesses and private customers: collection, export paperwork, the main leg by air, sea, road or rail, customs clearance and the final delivery.</p>
                <p>Every shipment gets a tracking number the day it is booked. Each time it changes hands the update goes onto that number, so you can see where it is and what happens next without having to call anyone.</p>
            </div>

            <div data-animate class="mt-8 flex flex-wrap gap-3" style="--d: 300ms">
                <x-button href="{{ url('/request-quote') }}">Get a quote</x-button>
                <x-button href="{{ url('/contact') }}" variant="ghost-light">Contact us</x-button>
            </div>
        </div>

        <div class="lg:col-span-6" data-animate="right">
            <div class="relative">
                <img src="{{ asset('temp/custom/images/slider/company-slide-1.jpg') }}" alt="Warehouse team beside a forklift"
                     class="aspect-[4/3] w-full rounded-[24px] object-cover" loading="lazy" decoding="async">
                {{-- Glass card, the same recipe as the home hero's --}}
                <div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:max-w-[320px] rounded-xl bg-primary-900/70 backdrop-blur-xl ring-1 ring-inset ring-white/20 p-5 text-white">
                    <p class="font-heading text-lg font-medium leading-snug">One tracking number, from pickup to the final signature.</p>
                    <a href="{{ url('/order') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-accent-300 hover:text-accent-200">
                        Track a shipment <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission, vision, values: the specialist-card shape from the home page. --}}
<div class="p-2">
<section class="rounded-[24px] bg-[#f5f5f5] py-20 lg:py-[120px]">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="What drives us" title="Built on clear promises" />

        <div class="mt-12 lg:mt-[60px] grid gap-6 md:grid-cols-3" data-animate-group="120">
            @foreach ([
                ['about_our_mission', 'Two smiling staff working with parcels', 'fa-bullseye', 'Our mission', 'Move freight safely and on time, and keep the people who own it informed at every step.'],
                ['about_our_vision', 'A container port at night, seen from the air', 'fa-eye', 'Our vision', 'Shipping that feels as simple as posting a letter, wherever it is going.'],
                ['about_core_values', 'Two workers loading parcels into a van', 'fa-heart', 'Our values', 'Straight answers, careful handling, and updates you do not have to chase.'],
            ] as [$img, $alt, $icon, $title, $body])
                <article data-animate class="flex flex-col rounded-[30px] bg-white p-2">
                    <div class="aspect-[4/3] overflow-hidden rounded-[24px] bg-gray-200">
                        <img src="{{ asset('temp/custom/images/' . $img . '.jpg') }}" alt="{{ $alt }}"
                             class="h-full w-full object-cover transition duration-700 hover:scale-105" loading="lazy" decoding="async">
                    </div>
                    <div class="flex flex-1 flex-col p-5 sm:p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-accent-400 text-primary-900">
                            <i class="fas {{ $icon }}" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-4 font-heading text-2xl font-medium tracking-[-0.02em] text-gray-900">{{ $title }}</h3>
                        <p class="mt-2 text-base leading-relaxed text-gray-600">{{ $body }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
</div>

{{-- How we work: four steps on a rail, the stats layout from the home page. --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="How we work" title="From booking to the doorstep in four steps" />

        <div class="relative mt-14 lg:mt-[60px]">
            <div class="hidden md:block absolute top-8 left-[12.5%] right-[12.5%] border-t border-dashed border-gray-300" aria-hidden="true"></div>

            <ol class="grid gap-x-6 gap-y-12 sm:grid-cols-2 md:grid-cols-4" data-animate-group="130">
                @foreach ([
                    ['fa-file-signature', 'Book', 'Tell us what you are shipping, from where and to where, and we come back with a price.'],
                    ['fa-dolly', 'Collect', 'We pick it up, check the paperwork and give you the tracking number.'],
                    ['fa-route', 'Move', 'By air, ocean, road or rail, with customs cleared on the way.'],
                    ['fa-house-circle-check', 'Deliver', 'Signed for at the door, with every stop recorded on your tracking number.'],
                ] as $i => [$icon, $title, $body])
                    <li data-animate class="relative flex flex-col items-center text-center">
                        <span class="relative flex h-16 w-16 items-center justify-center rounded-full bg-accent-400 text-xl text-primary-900">
                            <i class="fas {{ $icon }}" aria-hidden="true"></i>
                            <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-primary-900 text-xs font-semibold text-white">{{ $i + 1 }}</span>
                        </span>
                        <h3 class="mt-5 font-heading text-xl font-medium text-gray-900">{{ $title }}</h3>
                        <p class="mt-2 max-w-[28ch] text-sm leading-relaxed text-gray-600">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- On the ground: two photos with captions, then the partner strip. --}}
<section class="pb-20 lg:pb-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2" data-animate-group="140">
        @foreach ([
            ['slider/company-slide-2', 'A courier with a clipboard beside a van of parcels', 'On the road', 'Collections and deliveries handled by people who do it every day.'],
            ['slider/company-slide-3', 'A forklift operator moving pallets in a warehouse', 'In the warehouse', 'Goods received, checked and sent on, with every move recorded.'],
        ] as [$img, $alt, $title, $body])
            <figure data-animate class="group relative overflow-hidden rounded-[24px]">
                <img src="{{ asset('temp/custom/images/' . $img . '.jpg') }}" alt="{{ $alt }}"
                     class="aspect-[3/2] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10 to-transparent" aria-hidden="true"></div>
                <figcaption class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <p class="font-heading text-2xl font-medium">{{ $title }}</p>
                    <p class="mt-1 max-w-[44ch] text-sm text-white/80">{{ $body }}</p>
                </figcaption>
            </figure>
        @endforeach
    </div>

    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-partner-strip class="mt-20" />
    </div>
</section>

<x-cta-panel />

@endsection
