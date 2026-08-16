@extends('layouts.base')

@section('title', $settings->site_title)

@inject('content', 'App\Http\Controllers\FrontController')

{{-- The hero renders the nav inside its own rounded container. --}}
@section('own_header', 'hero')

@section('content')

<!-- Hero Section -->
{{-- Rebuilt against the uthao reference: one full-bleed still rather than the
     old four-slide carousel, headline anchored bottom-left at a light weight
     with heavy negative tracking, and the glass panel bottom-right. --}}
<div class="p-2">
{{-- Height tracks the artwork's own aspect (1720x915 = 53%) instead of a vh
     figure. At 78vh the box was far wider than the photo, so object-cover
     cropped away the sky and the top of the container; the reference hero
     measured 1420x756 at a 1440 viewport, i.e. the image aspect exactly.
     Bounded top and bottom so ultra-wide screens don't get a 1300px hero. --}}
<section class="relative min-h-[78vh] lg:min-h-[600px] lg:h-[53vw] lg:max-h-[880px] flex flex-col overflow-hidden rounded-[24px] bg-primary-900">

    <!-- Full bleed backdrop -->
    <div class="absolute inset-0 z-0">
        {{-- Source art is a 1454KB PNG; re-encoded at 1720px wide it lands at
             33KB AVIF / 51KB WebP / 127KB JPEG. Ordered best-first — the browser
             takes the first type it understands. The JPEG is the <img> itself so
             there is always a real fallback: a bare <img src="…avif"> renders
             nothing at all on Safari < 16.
             <picture> is display:inline with no intrinsic box, so it carries the
             positioning and gives the child's h-full something to measure. --}}
        <picture class="absolute inset-0 block">
            <source srcset="{{ asset('temp/custom/images/hero/motion-2.avif') }}" type="image/avif">
            <source srcset="{{ asset('temp/custom/images/hero/motion-2.webp') }}" type="image/webp">
            <img src="{{ asset('temp/custom/images/hero/motion-2.jpg') }}"
                 alt="A Freeway Shipments freight container being lifted by a crane"
                 class="w-full h-full object-cover"
                 fetchpriority="high" decoding="async">
        </picture>

        {{-- Legibility wash, weighted to the bottom left where the copy sits.
             Neutral black, not primary-900: the navy tints the red container
             purple and the reference keeps its photography vivid. Kept shallow
             for the same reason — just enough to hold white text. --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-transparent"></div>
    </div>

    @include('includes.nav', ['overlay' => true])

    <!-- Hero body, anchored to the bottom like the reference -->
    <div class="relative z-10 flex-1 flex items-end">
        {{-- Full width inside the hero card, not a centred max-w-7xl column.
             The reference insets its hero content 24px from the card edge on
             every side — measured as the headline's left gap and the glass
             card's bottom gap, and the same figure as the 24px corner radius.
             So the content sits close to the bottom border, not floating well
             above it. Trimmed to 16px below sm where 24px eats the viewport. --}}
        <div class="w-full px-4 sm:px-6 pb-4 sm:pb-6 pt-16">
            <div class="grid lg:grid-cols-12 gap-10 items-end">

                <div class="lg:col-span-7 text-white">
                    {{-- Reference measures 76px / weight 300 / -4.5px tracking.
                         -4.5px at 76px is -0.059em, so tracking-[-0.06em] holds
                         that ratio as the size steps down on smaller screens. --}}
                    {{-- Leading repeated per breakpoint for the same reason as the
                         h2 below: lg:text-6xl carries line-height:1 in a media
                         query that would otherwise win over a bare leading-*. --}}
                    <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl xl:text-[76px] font-light leading-[1.1] sm:leading-[1.1] lg:leading-[1.1] xl:leading-[1.1] tracking-[-0.06em] mb-8">
                        Ready to see where<br>
                        your cargo is <span class="text-accent-400">right now?</span>
                    </h1>

                    <!-- Primary action -->
                    <form method="POST" action="{{ route('trackingresult') }}" class="max-w-xl">
                        @csrf
                        @if (Session::has('error'))
                            <p class="mb-3 inline-flex items-center gap-2 rounded-full bg-red-500/90 px-4 py-1.5 text-sm font-medium text-white">
                                <i class="fas fa-exclamation-circle"></i> That tracking number was not found
                            </p>
                        @endif

                        {{-- Radii follow the reference's scale rather than a pill:
                             panels 12px (the glass card), buttons 8px (its CTAs
                             measured 121x42 / 112x42, both 8px). --}}
                        <div class="flex flex-col sm:flex-row items-stretch gap-2 rounded-xl bg-white/10 backdrop-blur-md ring-1 ring-inset ring-white/25 p-2">
                            <div class="relative flex-1">
                                <i class="fas fa-box absolute left-5 top-1/2 -translate-y-1/2 text-white/50 text-sm"></i>
                                <input type="text"
                                       name="trackingnumber"
                                       placeholder="Enter your tracking number"
                                       aria-label="Tracking number"
                                       class="w-full bg-transparent pl-12 pr-4 py-3 text-base text-white placeholder-white/60 border-0 focus:ring-0 focus:outline-none"
                                       required>
                            </div>
                            <button type="submit"
                                    class="group inline-flex items-center justify-center gap-3 rounded-lg bg-accent-400 hover:bg-accent-300 pl-6 pr-2 py-2.5 font-bold text-primary-900 transition whitespace-nowrap">
                                Track it
                                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-primary-900 text-accent-400 group-hover:translate-x-0.5 transition">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 flex flex-wrap items-center gap-x-7 gap-y-2 text-sm text-white/70">
                        <span class="inline-flex items-center gap-2"><i class="fas fa-check text-accent-400"></i> No account needed</span>
                        <span class="inline-flex items-center gap-2"><i class="fas fa-check text-accent-400"></i> Live map and timeline</span>
                        <span class="inline-flex items-center gap-2"><i class="fas fa-check text-accent-400"></i> Email updates at every step</span>
                    </div>
                </div>

                <!-- Floating card, mirrors the reference bottom right panel -->
                {{-- Desktop only: on small screens the tracking form is the hero
                     content, so this card is hidden rather than stacked below it. --}}
                {{-- Geometry measured off the reference: card 415x180 at 12px radius,
                     thumbnail 197x160 at 12px inset ~10px — not flush to the card edge. --}}
                <div class="hidden lg:block lg:col-span-5 lg:justify-self-end w-full max-w-[415px]">
                    {{-- Frosted glass: a light translucent fill over a strong backdrop
                         blur, with a bright top edge so it catches light like glass. --}}
                    <a href="{{ url('/services') }}"
                       class="group block min-h-[180px] rounded-xl bg-white/10 backdrop-blur-xl ring-1 ring-inset ring-white/25 shadow-2xl p-2.5 transition duration-300 hover:bg-white/15 hover:ring-white/40">
                        <div class="flex items-stretch gap-4 h-full min-h-[160px]">
                            <div class="flex-1 min-w-0 pl-3 py-2 flex flex-col justify-between">
                                {{-- The reference shows a slide counter here because its hero
                                     rotates through three stills. This hero is a single image,
                                     so a counter would be decoration pretending to be state. --}}
                                <p class="font-heading text-2xl font-medium text-white leading-snug">See how we move it</p>

                                <span class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-accent-400">
                                    Our services
                                    <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                                </span>
                            </div>

                            <span class="relative shrink-0 w-[197px] rounded-xl overflow-hidden ring-1 ring-white/25">
                                <span class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                      style="background-image: url('{{ asset('temp/custom/images/slider/trucks.jpg') }}');"></span>
                                <span class="absolute inset-0 bg-primary-900/25"></span>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/90 backdrop-blur text-primary-900 shadow-lg transition group-hover:scale-110 group-hover:bg-white">
                                        <i class="fas fa-play text-sm ml-0.5"></i>
                                    </span>
                                </span>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

<!-- Stats -->
{{-- Measured off the reference: section padding 120px, title block 640px wide
     with an 8px gap under the pill, counter area 60px below the title. --}}
<section class="py-20 lg:py-[120px] bg-white">
    {{-- Reference container is 1372px, not the 1280px of max-w-7xl — that extra
         92px is what spreads the four stat columns out to their spacing. --}}
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            {{-- Pill: 14px, full radius, 8px 12px padding, white on orange. The
                 fill is accent-600 rather than accent-400 because white text on
                 the lighter orange lands near 2.2:1; on accent-600 it clears AA.
                 accent-600 (#ea580c) is also all but identical to the
                 reference's own #f53c07. --}}
            <span class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Stats</span>

            {{-- Reference h2: 48px / weight 400 / -2px tracking. -2px at 48px is
                 -0.042em, which holds the ratio as the size steps down. --}}
            {{-- Leading is repeated per breakpoint: Tailwind's text-* sizes ship
                 their own line-height, and the responsive ones sit inside media
                 queries that outrank a bare leading-* utility. Without the
                 lg: copy this renders at 1.0 instead of 1.16. --}}
            <h2 class="mt-2 mx-auto max-w-[640px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-gray-900">
                Tailored solutions for your<br class="hidden sm:block">
                business requirements
            </h2>
        </div>

        <div class="relative mt-14 lg:mt-[60px]">
            {{-- Rail across the four columns, drawn between the outer icon centres --}}
            <div class="hidden md:block absolute top-0 left-[12.5%] right-[12.5%] border-t border-gray-200"></div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-14">
                @foreach ([
                    ['icon' => 'fa-truck-fast',   'value' => '32k',  'label' => 'Deliveries'],
                    ['icon' => 'fa-star',         'value' => '2.8k', 'label' => 'Reviews'],
                    ['icon' => 'fa-face-smile',   'value' => '1245', 'label' => 'Happy clients'],
                    ['icon' => 'fa-globe',        'value' => '120',  'label' => 'Countries served'],
                ] as $stat)
                    <div class="relative flex flex-col items-center text-center">
                        {{-- Drop line from the rail to the badge --}}
                        <span class="hidden md:block absolute top-0 h-12 w-px bg-gray-200"></span>

                        {{-- 80x80 circle, 30px glyph, white on orange — same
                             contrast reasoning as the pill above. --}}
                        <div class="md:mt-12 flex h-20 w-20 items-center justify-center rounded-full bg-accent-600 text-white">
                            <i class="fas {{ $stat['icon'] }} text-[30px]"></i>
                        </div>

                        {{-- Reference counters are 60px at weight 300, not bold. --}}
                        <p class="mt-6 font-heading text-4xl lg:text-[60px] font-light leading-none text-gray-900">{{ $stat['value'] }}</p>
                        <p class="mt-2 text-base text-gray-900">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Services</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Comprehensive shipping and logistics solutions tailored to your business needs
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Air Freight -->
            <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 bg-cover bg-center" style="background-image: url('{{ asset('temp/custom/images/services/service1.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute top-4 left-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-plane text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Air Freight</h3>
                    <p class="text-gray-600 mb-4">
                        {{$settings->site_name}}, as an IATA-endorsed air forwarder, offers professional and reliable global air freight
                    </p>
                    <a href="{{ url('/services') }}" class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                        Learn More <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Sea/Ocean Freight -->
            <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 bg-cover bg-center" style="background-image: url('{{ asset('temp/custom/images/services/service2.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute top-4 left-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-ship text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Sea/Ocean Freight</h3>
                    <p class="text-gray-600 mb-4">
                        International ocean freight import and export, FCL and LCL, port to port or door to door
                    </p>
                    <a href="{{ url('/services') }}" class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                        Learn More <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Road Transportation -->
            <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 bg-cover bg-center" style="background-image: url('{{ asset('temp/custom/images/services/service3.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute top-4 left-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-truck text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Road Transportation</h3>
                    <p class="text-gray-600 mb-4">
                        Highly experienced and dependable, {{$settings->site_name}} is a trusted partner in domestic road transportation
                    </p>
                    <a href="{{ url('/services') }}" class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                        Learn More <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Warehousing -->
            <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 bg-cover bg-center" style="background-image: url('{{ asset('temp/custom/images/services/service5.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute top-4 left-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-warehouse text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Warehousing</h3>
                    <p class="text-gray-600 mb-4">
                        Shared and dedicated warehousing backed by modern technology and handling
                    </p>
                    <a href="{{ url('/services') }}" class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                        Learn More <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Packaging & Storage -->
            <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 bg-cover bg-center" style="background-image: url('{{ asset('temp/custom/images/services/service6.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-60"></div>
                    <div class="absolute top-4 left-4">
                        <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-white text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Packaging & Storage</h3>
                    <p class="text-gray-600 mb-4">
                        Packaging and storage for raw materials, electronics and finished goods, with cargo insurance
                    </p>
                    <a href="{{ url('/services') }}" class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center">
                        Learn More <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose Us</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Trusted by thousands of customers worldwide for reliable and professional logistics solutions
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Track & Trace -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-search-location text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Track & Trace</h3>
                <p class="text-gray-600 leading-relaxed">
                    Check the real time status of your shipment in seconds
                </p>
            </div>

            <!-- Secure Warehousing -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Secure Warehousing</h3>
                <p class="text-gray-600 leading-relaxed">
                    A network of operational warehouses with modern security systems
                </p>
            </div>

            <!-- Express Delivery -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shipping-fast text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Express Delivery</h3>
                <p class="text-gray-600 leading-relaxed">
                    A diverse operating infrastructure built for the fastest delivery times
                </p>
            </div>

            <!-- Domestic Services -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-truck text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Domestic Services</h3>
                <p class="text-gray-600 leading-relaxed">
                    Next business day delivery for time sensitive parcels, nationwide
                </p>
            </div>

            <!-- Global Coverage -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-globe text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Global Coverage</h3>
                <p class="text-gray-600 leading-relaxed">
                    US, Europe and worldwide coverage by sea and air
                </p>
            </div>

            <!-- Dedicated Support -->
            <div class="text-center group">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-headset text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">24/7 Support</h3>
                <p class="text-gray-600 leading-relaxed">
                    Round the clock online support and expert advice from our team
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats & Achievements Section -->
<section class="py-20 bg-gradient-to-br from-primary-600 to-primary-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Impact & Achievements</h2>
            <p class="text-xl text-primary-200 max-w-2xl mx-auto">Delivering excellence across the globe with industry-leading standards</p>
        </div>

        <!-- Main Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
            <!-- Delivered Packages -->
            <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl hover:bg-white/15 transition-all duration-300">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-box text-white text-xl"></i>
                </div>
                <div class="stat-number text-3xl md:text-4xl font-bold mb-2 transform translate-y-4 opacity-0 transition-all duration-700" 
                     style="transition-delay: 200ms;">
                    101,273+
                </div>
                <div class="text-primary-200 text-sm md:text-base font-medium">
                    Delivered Packages
                </div>
            </div>

            <!-- KM Per Year -->
            <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl hover:bg-white/15 transition-all duration-300">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-route text-white text-xl"></i>
                </div>
                <div class="stat-number text-3xl md:text-4xl font-bold mb-2 transform translate-y-4 opacity-0 transition-all duration-700" 
                     style="transition-delay: 400ms;">
                    673,754+
                </div>
                <div class="text-primary-200 text-sm md:text-base font-medium">
                    KM Per Year
                </div>
            </div>

            <!-- Happy Clients -->
            <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl hover:bg-white/15 transition-all duration-300">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-smile text-white text-xl"></i>
                </div>
                <div class="stat-number text-3xl md:text-4xl font-bold mb-2 transform translate-y-4 opacity-0 transition-all duration-700" 
                     style="transition-delay: 600ms;">
                    16,714+
                </div>
                <div class="text-primary-200 text-sm md:text-base font-medium">
                    Happy Clients
                </div>
            </div>

            <!-- Countries Served -->
            <div class="text-center p-4 bg-white/10 backdrop-blur-sm rounded-xl hover:bg-white/15 transition-all duration-300">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-globe text-white text-xl"></i>
                </div>
                <div class="stat-number text-3xl md:text-4xl font-bold mb-2 transform translate-y-4 opacity-0 transition-all duration-700" 
                     style="transition-delay: 800ms;">
                    160+
                </div>
                <div class="text-primary-200 text-sm md:text-base font-medium">
                    Countries Served
                </div>
            </div>
        </div>

        <!-- Additional Professional Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Delivery Performance -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-shipping-fast text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold">Delivery Performance</h3>
                </div>
                <div class="flex items-center mb-2">
                    <div class="text-3xl font-bold mr-2">99.8%</div>
                    <div class="text-primary-200">On-Time Delivery</div>
                </div>
                <p class="text-sm text-primary-200">Industry-leading on-time delivery performance across all shipping methods</p>
            </div>

            <!-- Tracking Precision -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-search-location text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold">Tracking Precision</h3>
                </div>
                <div class="flex items-center mb-2">
                    <div class="text-3xl font-bold mr-2">Real-time</div>
                    <div class="text-primary-200">GPS Accuracy</div>
                </div>
                <p class="text-sm text-primary-200">Advanced tracking systems with minute-by-minute updates and GPS precision</p>
            </div>

            <!-- Customer Satisfaction -->
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/15 transition-all duration-300">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-star text-white"></i>
                    </div>
                    <h3 class="text-xl font-semibold">Client Satisfaction</h3>
                </div>
                <div class="flex items-center mb-2">
                    <div class="text-3xl font-bold mr-2">4.9/5</div>
                    <div class="text-primary-200">Average Rating</div>
                </div>
                <p class="text-sm text-primary-200">Outstanding client satisfaction across all our logistics services</p>
            </div>
        </div>

        <!-- Industry Recognition Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Experience -->
            <div class="flex items-center bg-white/10 backdrop-blur-sm rounded-xl p-4 hover:bg-white/15 transition-all duration-300">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                    <i class="fas fa-calendar-check text-white text-xl"></i>
                </div>
                <div>
                    <div class="stat-number text-2xl font-bold transform translate-y-4 opacity-0 transition-all duration-700" style="transition-delay: 1000ms;">
                        11+ Years
                    </div>
                    <div class="text-primary-200 text-sm">Industry Experience</div>
                </div>
            </div>

            <!-- Security Rating -->
            <div class="flex items-center bg-white/10 backdrop-blur-sm rounded-xl p-4 hover:bg-white/15 transition-all duration-300">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                    <i class="fas fa-shield-alt text-white text-xl"></i>
                </div>
                <div>
                    <div class="stat-number text-2xl font-bold transform translate-y-4 opacity-0 transition-all duration-700" style="transition-delay: 1200ms;">
                        ISO 27001
                    </div>
                    <div class="text-primary-200 text-sm">Security Certification</div>
                </div>
            </div>

            <!-- Awards -->
            <div class="flex items-center bg-white/10 backdrop-blur-sm rounded-xl p-4 hover:bg-white/15 transition-all duration-300">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                    <i class="fas fa-trophy text-white text-xl"></i>
                </div>
                <div>
                    <div class="stat-number text-2xl font-bold transform translate-y-4 opacity-0 transition-all duration-700" style="transition-delay: 1400ms;">
                        8+ Awards
                    </div>
                    <div class="text-primary-200 text-sm">Industry Recognition</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pure JavaScript Intersection Observer for stats animation
        document.addEventListener('DOMContentLoaded', function() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('translate-y-4', 'opacity-0');
                        entry.target.classList.add('translate-y-0', 'opacity-100');
                    }
                });
            }, {
                threshold: 0.5,
                rootMargin: '0px 0px -50px 0px'
            });

            statNumbers.forEach(stat => {
                observer.observe(stat);
            });
        });
    </script>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Our Clients Say</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Hear from our satisfied customers about their experience with our logistics solutions
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-xl shadow-lg p-8 transform transition-all duration-500 hover:scale-105">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <blockquote class="text-gray-600 mb-6 leading-relaxed">
                    "Given my past experiences with other logistics companies, I can say without exception that the services provided by {{$settings->site_name}} greatly exceed industry standards."
                </blockquote>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white font-semibold mr-4">
                        MP
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Monique Pete</div>
                        <div class="text-sm text-gray-500">Logistics Manager, Harper Goods LLC, New York</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white rounded-xl shadow-lg p-8 transform transition-all duration-500 hover:scale-105">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <blockquote class="text-gray-600 mb-6 leading-relaxed">
                    "More than once, {{$settings->site_name}} has 'saved the day', delivering our cargo on time with short notice. They have won my gratitude and loyalty with their 'can do' approach."
                </blockquote>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white font-semibold mr-4">
                        SA
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Steve Anderson</div>
                        <div class="text-sm text-gray-500">Operations Director, Northgate Supply Co, Boston</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white rounded-xl shadow-lg p-8 transform transition-all duration-500 hover:scale-105">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <blockquote class="text-gray-600 mb-6 leading-relaxed">
                    "I am very pleased with the service provided by {{$settings->site_name}}. They find good carriers and use them regularly so we get a high level of service. Their communication is outstanding."
                </blockquote>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center text-white font-semibold mr-4">
                        CB
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Cathy Beckman</div>
                        <div class="text-sm text-gray-500">Supply Chain Lead, Bishopsgate Trading, London</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Trusted Partners</h2>
            <p class="text-gray-600">Working with industry leaders to provide the best logistics solutions</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center opacity-60 hover:opacity-100 transition-opacity duration-300">
            <div class="flex justify-center">
                <img src="{{ asset('temp/custom/images/content/partner-01.png') }}" alt="Partner Logo" class="h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('temp/custom/images/content/partner-02.png') }}" alt="Partner Logo" class="h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('temp/custom/images/content/partner-03.png') }}" alt="Partner Logo" class="h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('temp/custom/images/content/partner-04.png') }}" alt="Partner Logo" class="h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('temp/custom/images/content/partner-05.png') }}" alt="Partner Logo" class="h-12 object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-gradient-to-r from-primary-600 to-primary-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Ready to Ship with Confidence?
            </h2>
            <p class="text-xl text-primary-100 mb-8 leading-relaxed">
                Tell us what you are shipping and we will send you a quote
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/contact') }}" class="bg-white text-primary-600 px-8 py-4 rounded-lg hover:bg-gray-100 transition-all duration-300 font-semibold text-lg shadow-lg">
                    Get Free Quote
                </a>
                <a href="{{ url('/order') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg hover:bg-white hover:text-primary-600 transition-all duration-300 font-semibold text-lg">
                    Track Shipment
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
