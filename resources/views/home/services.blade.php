@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp
@extends('layouts.base')

@section('title', 'Services')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php
    $site = $settings->site_name;
    // One row per service. The ids are the nav dropdown's anchors (/services#air).
    // Copy says what each service covers; no accreditations, figures or
    // coverage claims that could not be backed up.
    $services = [
        ['air', 'services/service1', 'An empty cargo aircraft hold', 'Air freight',
         'When time matters most. We book space on scheduled and charter flights, prepare the air waybill and have the shipment collected at the other end.',
         ['Express and economy options', 'Door to door or airport to airport', 'Customs paperwork prepared for you']],
        ['ocean', 'services/service2', 'A container ship on the open sea', 'Ocean freight',
         'Full or shared container loads on the main shipping lanes, with booking, export documents and clearance at destination arranged for you.',
         ['Full container load (FCL)', 'Less than container load (LCL)', 'Port to port or door to door']],
        ['road', 'services/service3', 'A red semi truck on a mountain highway', 'Road transport',
         'Domestic and cross-border trucking, from a single pallet to a full load, with collection and delivery times agreed up front.',
         ['Full and part loads', 'Scheduled and same-day runs', 'Timed and tail-lift deliveries']],
        ['rail', 'services/rail', 'A locomotive hauling containers through the hills', 'Rail freight',
         'A steady option for long overland routes, with containers moved by road for the first and last miles.',
         ['Container and wagon loads', 'Road collection and delivery included', 'Tracked like every other leg']],
        ['warehousing', 'services/service5', 'A warehouse aisle with staff at work', 'Warehousing',
         'Short or long term storage, with stock received, checked and sent on when you need it.',
         ['Inventory kept up to date', 'Pick, pack and dispatch', 'Cross-docking between legs']],
        ['packaging', 'services/service6', 'A parcel being sealed with a tape gun', 'Packaging and storage',
         'Goods packed to suit how they travel, from cartons and pallets to custom crates, with cargo insurance arranged if you want it.',
         ['Custom packing and crating', 'Secure storage', 'Cargo insurance on request']],
    ];
@endphp

<x-page-hero image="services" crumb="Services" eyebrow="Services"
             title="Freight solutions for" highlight="your business"
             intro="Air, ocean, road and rail freight, warehousing and packing, all booked through one team and followed on one tracking number." />

<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="What we do" title="Every way your freight can travel" />

        <div class="mt-14 lg:mt-20 space-y-16 lg:space-y-24">
            @foreach ($services as $i => [$id, $img, $alt, $title, $body, $ticks])
                @php $flip = $i % 2 === 1; @endphp
                <article id="{{ $id }}" class="scroll-mt-28 grid items-center gap-8 lg:grid-cols-2 lg:gap-16">
                    <div class="{{ $flip ? 'lg:order-2' : '' }}" data-animate="{{ $flip ? 'right' : 'left' }}">
                        <div class="overflow-hidden rounded-[24px] bg-gray-100">
                            <img src="{{ asset('temp/custom/images/' . $img . '.jpg') }}" alt="{{ $alt }}"
                                 class="aspect-[3/2] w-full object-cover transition duration-700 hover:scale-105" loading="lazy" decoding="async">
                        </div>
                    </div>

                    <div class="{{ $flip ? 'lg:order-1' : '' }}" data-animate style="--d: 120ms">
                        <span class="font-heading text-sm font-medium text-accent-700">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-2 font-heading text-3xl sm:text-4xl font-normal tracking-[-0.035em] text-gray-900">{{ $title }}</h3>
                        <p class="mt-4 max-w-[52ch] text-base leading-relaxed text-gray-600">{{ $body }}</p>
                        <ul class="mt-6 space-y-3">
                            @foreach ($ticks as $tick)
                                <li class="flex items-start gap-3 text-[15px] text-gray-700">
                                    <i class="fas fa-check mt-[5px] text-sm text-accent-600" aria-hidden="true"></i>{{ $tick }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ url('/request-quote') }}"
                           class="group mt-7 inline-flex items-center gap-2 font-medium text-accent-700 hover:text-accent-800">
                            Get a quote for {{ strtolower($title) }}
                            <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Why us, on the dark textured panel. --}}
<div class="p-2">
<section class="panel-dark rounded-[24px] py-20 lg:py-[120px]">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Why {{ $site }}" title="Freight handled the way you would handle it" dark />

        <div class="mt-12 lg:mt-[60px] grid gap-6 md:grid-cols-3" data-animate-group="120">
            @foreach ([
                ['fa-barcode', 'One number, every leg', 'Air, sea, road and rail legs all post to the same tracking number, so the whole journey is in one place.'],
                ['fa-headset', 'A person who answers', 'Questions go to the team moving your shipment, not to a queue, and you get a straight answer.'],
                ['fa-file-shield', 'Customs handled', 'We prepare the paperwork and deal with holds, and only come to you if something is needed.'],
            ] as [$icon, $title, $body])
                <div data-animate class="rounded-[24px] bg-white/5 p-7 ring-1 ring-inset ring-white/10 transition hover:bg-white/10">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-accent-400 text-primary-900">
                        <i class="fas {{ $icon }}" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-5 font-heading text-xl font-medium text-white">{{ $title }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-white/70">{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
</div>

{{-- Network: one photo and three plain statements. Replaces the template's
     "diplomatic offices / 14,000 staff / One HMG" text, which described
     another organisation entirely. --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5" data-animate="left">
            <img src="{{ asset('temp/custom/images/services/service-right-1.jpg') }}" alt="A busy port at night, seen from above"
                 class="aspect-square w-full rounded-[24px] object-cover" loading="lazy" decoding="async">
        </div>
        <div class="lg:col-span-7">
            <x-section-heading align="left" eyebrow="Our network" title="Partners at both ends of the journey"
                               intro="We work with carriers, ports, warehouses and customs brokers along each route, and keep every hand-off on your tracking number." />
            <ul class="mt-8 grid gap-4 sm:grid-cols-2" data-animate-group="100">
                @foreach (['Collection from your door or warehouse', 'Export and import paperwork', 'Customs clearance at both ends', 'Delivery signed for at the destination'] as $tick)
                    <li data-animate class="flex items-start gap-3 rounded-xl bg-[#f5f5f5] p-4 text-[15px] text-gray-700">
                        <i class="fas fa-check mt-[5px] text-sm text-accent-600" aria-hidden="true"></i>{{ $tick }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

<x-cta-panel />

@endsection
