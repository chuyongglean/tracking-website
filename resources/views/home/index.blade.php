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
             33KB AVIF / 51KB WebP / 127KB JPEG. Ordered best-first - the browser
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
             for the same reason - just enough to hold white text. --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-transparent to-transparent"></div>
    </div>

    @include('includes.nav', ['overlay' => true])

    <!-- Hero body, anchored to the bottom like the reference -->
    <div class="relative z-10 flex-1 flex items-end">
        {{-- Full width inside the hero card, not a centred max-w-7xl column.
             The reference insets its hero content 24px from the card edge on
             every side - measured as the headline's left gap and the glass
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
                     thumbnail 197x160 at 12px inset ~10px - not flush to the card edge. --}}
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
    {{-- Reference container is 1372px, not the 1280px of max-w-7xl - that extra
         92px is what spreads the four stat columns out to their spacing. --}}
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            {{-- Pill: 14px, full radius, 8px 12px padding, white on orange. The
                 fill is accent-600 rather than accent-400 because white text on
                 the lighter orange lands near 2.2:1; on accent-600 it clears AA.
                 accent-600 (#ea580c) is also all but identical to the
                 reference's own #f53c07. --}}
            <span data-reveal="0" class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Stats</span>

            {{-- Reference h2: 48px / weight 400 / -2px tracking. -2px at 48px is
                 -0.042em, which holds the ratio as the size steps down. --}}
            {{-- Leading is repeated per breakpoint: Tailwind's text-* sizes ship
                 their own line-height, and the responsive ones sit inside media
                 queries that outrank a bare leading-* utility. Without the
                 lg: copy this renders at 1.0 instead of 1.16. --}}
            <h2 data-reveal="120" class="mt-2 mx-auto max-w-[640px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-gray-900">
                Tailored solutions for your<br class="hidden sm:block">
                business requirements
            </h2>
        </div>

        <div class="relative mt-14 lg:mt-[60px]">
            {{-- Rail across the four columns, drawn between the outer icon centres --}}
            <div class="hidden md:block absolute top-0 left-[12.5%] right-[12.5%] border-t border-gray-200"></div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-6 gap-y-14">
                @foreach ([
                    ['icon' => 'fa-truck-fast',   'value' => 32,   'suffix' => 'k', 'dec' => 0, 'label' => 'Deliveries'],
                    ['icon' => 'fa-star',         'value' => 2.8,  'suffix' => 'k', 'dec' => 1, 'label' => 'Reviews'],
                    ['icon' => 'fa-face-smile',   'value' => 1245, 'suffix' => '',  'dec' => 0, 'label' => 'Happy clients'],
                    ['icon' => 'fa-globe',        'value' => 120,  'suffix' => '',  'dec' => 0, 'label' => 'Countries served'],
                ] as $stat)
                    <div class="relative flex flex-col items-center text-center">
                        {{-- Drop line from the rail to the badge --}}
                        <span class="hidden md:block absolute top-0 h-12 w-px bg-gray-200"></span>

                        {{-- 80x80 circle, 30px glyph, white on orange - same
                             contrast reasoning as the pill above. --}}
                        <div class="md:mt-12 flex h-20 w-20 items-center justify-center rounded-full bg-accent-600 text-white">
                            <i class="fas {{ $stat['icon'] }} text-[30px]"></i>
                        </div>

                        {{-- Reference counters are 60px at weight 300, not bold.
                             The element's own text is the final value, so with JS
                             off (or before Alpine hydrates) the real figure shows
                             rather than a zero. --}}
                        <p class="mt-6 font-heading text-4xl lg:text-[60px] font-light leading-none text-gray-900 tabular-nums"
                           x-data="counter({{ $stat['value'] }}, '{{ $stat['suffix'] }}', {{ $stat['dec'] }})"
                           x-text="display">{{ number_format($stat['value'], $stat['dec'], '.', '') }}{{ $stat['suffix'] }}</p>
                        <p class="mt-2 text-base text-gray-900">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
{{-- Replaces the old "Our Services" and "Why Choose Us" blocks.
     Measured off the reference: rounded #f5f5f5 panel at 50px radius with
     80px/20px vertical padding; cards 574x500 and 383x500 at 30px radius with
     16px gaps; the wide card's copy sits at 0 30px 30px with a 24px gap. --}}
{{-- White gutter around the panel so it sits on the same ground as the stats
     section above it; the page default is gray-50, which read as a seam. --}}
<div class="p-2 bg-white">
<section class="rounded-[50px] bg-[#f5f5f5] pt-16 pb-5 lg:pt-20">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <span data-reveal="0" class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Why Choose Us</span>

            <h2 data-reveal="120" class="mt-2 mx-auto max-w-[520px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-gray-900">
                All set for seamless transportation
            </h2>
        </div>

        {{-- Expanding gallery. The reference toggles on click; this opens on hover
             per the brief. One card is open at a time and carries the copy, the
             rest collapse to image-only.

             Widths animate through flex-grow against a 0 basis, so the open card
             holds the reference's 574:383 ratio at any container width. Below lg
             the container is a grid, where flex-grow is simply ignored - so the
             cards stack at full width and every card shows its copy, since there
             is no hover on touch. --}}
        {{-- Below lg this is a snap carousel rather than a stack: three tall
             cards stacked made the section a long scroll on a phone, and swiping
             suits it better. The negative margin lets cards bleed to the screen
             edge while scroll-padding keeps the snap position inset. --}}
        <div class="mt-12 lg:mt-[60px] flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar
                    -mx-4 px-4 pb-3 scroll-px-4
                    sm:-mx-6 sm:px-6 sm:scroll-px-6
                    lg:mx-0 lg:px-0 lg:pb-0 lg:overflow-visible"
             x-data="{ active: 0 }">

            @foreach ([
                [
                    'file'  => 'freight-sea',
                    'alt'   => 'A loaded container ship under way at sea',
                    'title' => 'Ocean freight in motion',
                    'body'  => 'Container shipping carries the bulk of what we move. We arrange space on major lanes, take care of the paperwork, and keep every container trackable from the port of loading through to the final door.',
                ],
                [
                    'file'  => 'freight-road',
                    'alt'   => 'A Freeway Shipments truck under way on the motorway',
                    'title' => 'Road freight, door to door',
                    'body'  => 'Once a container clears the port our road network takes over, from scheduled line hauls to the final mile, with the same tracking number following the shipment the whole way.',
                ],
                [
                    'file'  => 'freight-team',
                    'alt'   => 'A driver in a hi-vis vest stepping into a delivery van',
                    'title' => 'The people behind every delivery',
                    'body'  => 'Planners, drivers and customs staff who know your account. One point of contact from booking through to proof of delivery, and a real person to talk to when plans change.',
                ],
            ] as $i => $card)
                {{-- tabindex + focusin so this is reachable without a mouse; a
                     hover-only control is invisible to keyboard users. --}}
                {{-- Carousel slide below lg (fixed basis, snaps), accordion panel
                     at lg (zero basis so flex-grow drives the width). --}}
                <article tabindex="0"
                         class="group relative isolate overflow-hidden rounded-[30px] min-h-[440px] lg:min-h-[500px]
                                shrink-0 basis-[86%] snap-center sm:basis-[62%]
                                lg:shrink lg:basis-0
                                outline-none transition-[flex-grow] duration-500 ease-out motion-reduce:transition-none
                                focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
                         :style="'flex-grow:' + (active === {{ $i }} ? 574 : 383)"
                         @mouseenter="active = {{ $i }}"
                         @focusin="active = {{ $i }}">

                    <picture class="absolute inset-0 block -z-10">
                        <source srcset="{{ asset('temp/custom/images/feature/'.$card['file'].'.avif') }}" type="image/avif">
                        <source srcset="{{ asset('temp/custom/images/feature/'.$card['file'].'.webp') }}" type="image/webp">
                        <img src="{{ asset('temp/custom/images/feature/'.$card['file'].'.jpg') }}"
                             alt="{{ $card['alt'] }}"
                             class="w-full h-full object-cover" loading="lazy" decoding="async">
                    </picture>

                    {{-- Scrim rides with the copy: a closed card is just its photo --}}
                    <div class="absolute inset-x-0 bottom-0 -z-10 h-2/3 bg-gradient-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 motion-reduce:transition-none"
                         :class="active === {{ $i }} ? 'lg:opacity-100' : 'lg:opacity-0'"></div>

                    {{-- No opacity class in the base list, so the copy stays visible
                         below lg; the lg: variants take over from there. --}}
                    {{-- Top padding is deliberately much larger than the bottom.
                         The copy is bottom-anchored, so this reserves a clear band
                         of photograph above it instead of letting the text crowd
                         up the card; it matters most on the carousel, where the
                         card is shorter and the paragraph would otherwise fill it. --}}
                    <div class="flex h-full min-h-[440px] lg:min-h-[500px] flex-col justify-end gap-6 px-[30px] pt-32 pb-[30px] lg:pt-40 text-white transition-all duration-500 ease-out motion-reduce:transition-none"
                         :class="active === {{ $i }} ? 'lg:opacity-100 lg:translate-y-0' : 'lg:opacity-0 lg:translate-y-3'">
                        <h3 class="font-heading text-2xl sm:text-3xl font-semibold tracking-[-0.02em] whitespace-nowrap">{{ $card['title'] }}</h3>
                        <p class="max-w-[46ch] text-base leading-relaxed text-white/85">{{ $card['body'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
</div>

<!-- Transportation -->
{{-- Reads the demo consignment seeded by SampleShipmentSeeder rather than
     hardcoded copy, so the numbers on the page are a real row that can be looked
     up through the site's own tracking form.

     $sampleShipment is legitimately null when the seeder has not been run, so
     everything below falls back to static text rather than rendering an empty
     card. --}}
@php
    $legs = ($sampleLegs ?? collect())->values();

    $routeFrom = $sampleShipment->take_off_point    ?? 'Hong Kong';
    $routeTo   = $sampleShipment->final_destination ?? 'Los Angeles';
    $routeRef  = $sampleShipment->trackingnumber    ?? 'FS-SAMPLE-88729534';

    if ($legs->isEmpty()) {
        $legs = collect([
            (object) ['status' => 'Picked Up',  'address' => 'Harbour Building, 38 Pier Road', 'city' => 'Tsim Sha Tsui', 'country' => 'Hong Kong', 'comment' => 'Collected from shipper and sealed', 'created_at' => null],
            (object) ['status' => 'On The Way', 'address' => 'Port Jebel Ali',                 'city' => 'Dubai',         'country' => 'United Arab Emirates', 'comment' => 'Transhipment and customs clearance completed', 'created_at' => null],
            (object) ['status' => 'Delivered',  'address' => '410 Terminal Way',               'city' => 'Long Beach',    'country' => 'United States', 'comment' => 'Delivered and signed for by receiver', 'created_at' => null],
        ]);
    }
@endphp

<section class="bg-white pt-20 pb-24 lg:pt-[120px] lg:pb-[150px]">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <span data-reveal="0" class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Transportation</span>

            <h2 data-reveal="120" class="mt-2 mx-auto max-w-[520px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-gray-900">
                From Us to Receiver
            </h2>

            <p class="mt-4 mx-auto max-w-[560px] text-base font-light leading-relaxed text-gray-900">
                Book it, hand it over, and follow it the whole way. One tracking number
                covers every leg, from the first pickup to the final signature.
            </p>
        </div>

        {{-- Route arc. Inline SVG rather than an asset so it takes the brand colour
             and scales; the wrapper holds the viewBox aspect so anything pinned to
             the curve can be placed as a percentage rather than a pixel guess. --}}
        <div class="relative mx-auto mt-12 max-w-[760px]">
            <div class="relative aspect-[700/200]" data-route>
                <svg viewBox="0 0 700 200" fill="none" class="absolute inset-0 h-full w-full" aria-hidden="true">
                    <path data-route-path d="M40 180 Q350 -40 660 180" stroke="#d4d4d8" stroke-width="2"
                          stroke-dasharray="5 9" stroke-linecap="round" />
                </svg>

                {{-- Static exchange badge at the curve's apex, as in the reference.
                     Stacked above the plane so the plane slips behind it at the
                     apex instead of covering it: both sit on the same curve, and at
                     that one moment the plane would otherwise blot the badge out. --}}
                <span class="absolute left-1/2 top-[35%] z-20 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-accent-600 text-white shadow-lg sm:h-16 sm:w-16">
                    <i class="fas fa-right-left text-lg"></i>
                </span>

                {{-- The plane travels the same curve, driven by scroll in
                     base.blade.php. Deliberately a smaller white marker rather than
                     another orange disc: it passes straight over the badge at the
                     apex, and two identical orange circles would read as a glitch
                     at that moment. Sits above the badge so it stays legible.
                     Starts at the "From Us" end, so with JS off it reads as a
                     departure marker rather than parked mid-arc. --}}
                <span data-route-plane
                      class="absolute left-[5.7%] top-[90%] z-10 flex h-10 w-10 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-accent-600 shadow-lg ring-1 ring-gray-900/10">
                    <i data-route-plane-icon class="fas fa-plane text-sm"></i>
                </span>
            </div>

            {{-- Positive margin, not negative: the plane badge is 64px across and
                 its centre rides the arc's end points, so it hangs below the arc
                 box. A negative pull here put it straight on top of the chips. --}}
            <div class="mt-4 flex items-start justify-between">
                {{-- The origin side names the coverage rather than one city: the arc
                     is the general promise, and the card underneath is one worked
                     example of it. --}}
                @foreach ([['From Us', 'USA, UK, AUS, GLOBAL'], ['To Receiver', $routeTo]] as [$leg, $city])
                    <div class="text-center">
                        <span class="inline-block rounded-full bg-[#111111] px-3.5 py-1 text-sm sm:text-base font-medium text-white whitespace-nowrap">{{ $leg }}</span>
                        <p class="mt-3 font-heading text-xl sm:text-2xl font-light text-gray-900">{{ $city }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Sample shipment card. The container overhangs it, so this must not clip.
             Two columns at lg rather than an absolutely placed image over a
             max-width text block: with fixed pixel widths the art kept biting into
             the timeline at some viewport or other, and every fix drifted at the
             next breakpoint. A grid makes the two share the row by construction,
             and the art overflows its own column instead of the text's. --}}
        <div class="relative mx-auto mt-14 max-w-[1240px] rounded-[24px] bg-[#f4bf4f] px-6 py-8 sm:p-10 lg:mb-20
                    lg:grid lg:grid-cols-2 lg:gap-6 lg:items-start">

            <div class="relative z-10 max-w-full">
                <h3 class="font-heading text-xl sm:text-2xl font-semibold text-gray-900">Shipment No {{ $routeRef }}</h3>

                {{-- Steps drop in top down, first leg to last, so the eye follows the
                     journey in the order it happened. --}}
                <ol class="mt-8" data-steps>
                    @foreach ($legs as $i => $leg)
                        <li class="relative flex gap-4 {{ $loop->last ? '' : 'pb-7' }}"
                            style="transition-delay: {{ $i * 140 }}ms">

                            @unless ($loop->last)
                                <span aria-hidden="true"
                                      class="absolute left-[17px] top-9 bottom-2 w-px border-l border-dashed border-gray-900/40"></span>
                            @endunless

                            <span data-step-marker
                                  class="relative z-10 flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-white/55 text-sm font-medium text-gray-900">{{ $i + 1 }}</span>

                            <div class="min-w-0">
                                <p class="text-base text-gray-900">
                                    {{ $leg->status }} <span class="font-semibold">{{ $leg->address }}</span>
                                </p>
                                <p class="mt-0.5 text-sm text-gray-900/75">{{ $leg->city }}, {{ $leg->country }}</p>
                                <p class="text-sm text-gray-900/75">
                                    {{ $leg->comment }}@if ($leg->created_at)
                                        <span class="whitespace-nowrap">&middot; {{ \Carbon\Carbon::parse($leg->created_at)->format('j M Y') }}</span>
                                    @endif
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Top aligned to the card so the hoist cables read as coming straight
                 off the top border. Alpha has to survive, so the fallback is PNG:
                 a JPEG would paint a white box over the yellow. --}}
            {{-- Pulled up by the card's own padding so the hoist cables start at the
                 top border rather than floating inside it, and widened past the
                 column so the container still overhangs the card's right edge.
                 Alpha has to survive, so the fallback is PNG: a JPEG would paint a
                 white box over the yellow. --}}
            <div class="relative mt-8 lg:mt-0">
                <picture class="pointer-events-none block select-none lg:absolute lg:left-0 lg:top-[-40px] lg:w-[calc(100%+72px)]">
                    <source srcset="{{ asset('temp/custom/images/feature/container-hoist.avif') }}" type="image/avif">
                    <source srcset="{{ asset('temp/custom/images/feature/container-hoist.webp') }}" type="image/webp">
                    <img src="{{ asset('temp/custom/images/feature/container-hoist.png') }}"
                         alt="A Freeway Shipments container being hoisted by crane"
                         class="h-auto w-full" loading="lazy" decoding="async">
                </picture>
            </div>
        </div>
    </div>
</section>

<!-- Services -->
{{-- Dark panel carousel. Slots for all five freight modes are wired now; the air
     and rail photographs are still to come, so each card checks for its file and
     falls back to a labelled panel rather than a broken image. Drop
     services/air.{avif,webp,jpg} and services/rail.{avif,webp,jpg} in and they
     appear with no further change. --}}
@php
    $services = [
        ['n' => '01', 'file' => 'air',       'title' => 'Air cargo',          'alt' => 'Palletised freight being loaded into a cargo aircraft'],
        ['n' => '02', 'file' => 'ocean',     'title' => 'Ocean cargo',        'alt' => 'A container ship under way at sea'],
        ['n' => '03', 'file' => 'container', 'title' => 'Container cargo',    'alt' => 'A haulage truck carrying a container'],
        ['n' => '04', 'file' => 'rail',      'title' => 'Rail transport',     'alt' => 'A locomotive hauling tank wagons through a rail yard'],
        ['n' => '05', 'file' => 'lastmile',  'title' => 'Last mile delivery', 'alt' => 'Two couriers checking a parcel against a delivery list'],
    ];

    // Resolved once here rather than per format inside the loop.
    foreach ($services as $i => $s) {
        $services[$i]['has'] = is_file(base_path('temp/custom/images/services/' . $s['file'] . '.jpg'));
    }
@endphp

<div class="p-2">
<section class="panel-dark rounded-[24px] py-16 lg:py-[100px]">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <span data-reveal="0" class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Services</span>

            {{-- White here, unlike the other section headings: this panel is
                 near-black. --}}
            <h2 data-reveal="120" class="mt-2 mx-auto max-w-[760px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-white">
                Freight solutions for your business
            </h2>
        </div>

        {{-- Autoplay pauses on hover and while anything inside has focus, so it
             never yanks a card away from someone reading it or tabbing through
             the pager. --}}
        <div class="mt-12 lg:mt-16" x-data="serviceCarousel"
             @mouseenter="paused = true" @mouseleave="paused = false"
             @focusin="paused = true" @focusout="paused = false"
             @touchstart.passive="paused = true">
            {{-- A real scroll container, so swipe works on touch without extra
                 code and the buttons simply drive scrollLeft.

                 No scroll-snap: it would drag the position back onto a card edge
                 on every frame and fight the continuous drift.

                 The set is rendered twice. The marquee wraps by subtracting one
                 set's width once it has travelled that far, which is only
                 seamless if the next copy is already on screen; with a single
                 copy there would be an empty gap while the first card came back
                 round. The second pass is aria-hidden so screen readers and the
                 accessibility tree see five services, not ten. --}}
            <div x-ref="rail" @scroll.debounce.120ms="sync()"
                 class="flex gap-4 overflow-x-auto no-scrollbar
                        -mx-4 px-4 pb-2
                        sm:-mx-6 sm:px-6
                        lg:mx-0 lg:px-0">

                @foreach ([false, true] as $isDuplicate)
                @foreach ($services as $service)
                    <article @if ($isDuplicate) aria-hidden="true" @endif
                             class="group relative shrink-0 overflow-hidden rounded-[20px]
                                    basis-[78%] sm:basis-[46%] lg:basis-[calc((100%-3rem)/4)]
                                    aspect-[336/400] bg-[#1b1a1d]">

                        @if ($service['has'])
                            <picture class="absolute inset-0 block">
                                <source srcset="{{ asset('temp/custom/images/services/'.$service['file'].'.avif') }}" type="image/avif">
                                <source srcset="{{ asset('temp/custom/images/services/'.$service['file'].'.webp') }}" type="image/webp">
                                <img src="{{ asset('temp/custom/images/services/'.$service['file'].'.jpg') }}"
                                     alt="{{ $service['alt'] }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                     loading="lazy" decoding="async">
                            </picture>
                        @else
                            {{-- Awaiting artwork. A labelled panel rather than a
                                 broken image or an empty box, so the card still
                                 reads and it is obvious what is missing. --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-white/[0.04] text-white/40">
                                <i class="fas fa-image text-2xl"></i>
                                <span class="text-xs">Photo to come</span>
                            </div>
                        @endif

                        {{-- Scrim behind the label only, so the top of the photo stays clean --}}
                        <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>

                        <span class="absolute right-3 top-3 rounded-full bg-black/45 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">/{{ $service['n'] }}</span>

                        <h3 class="absolute inset-x-0 bottom-0 px-5 pb-5 font-heading text-xl font-medium text-white">{{ $service['title'] }}</h3>
                    </article>
                @endforeach
                @endforeach
            </div>

            {{-- Pager. Buttons carry real disabled state at the ends rather than
                 wrapping, so the control matches what the rail can actually do. --}}
            <div class="mt-8 flex items-center justify-center gap-3">
                {{-- No disabled state: the rail wraps, so neither end is a dead end. --}}
                <button type="button" @click="prev()"
                        class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-gray-900 transition hover:bg-white/85"
                        aria-label="Previous service">
                    <i class="fas fa-arrow-left text-sm"></i>
                </button>

                <div class="flex items-center gap-1 rounded-full bg-white/10 px-2 py-1.5 ring-1 ring-inset ring-white/15">
                    @foreach ($services as $i => $service)
                        <button type="button" @click="go({{ $i }})"
                                class="rounded-full px-2.5 py-1 text-sm transition"
                                :class="index === {{ $i }}
                                    ? 'bg-accent-600/20 text-accent-400 ring-1 ring-inset ring-accent-600/60'
                                    : 'text-white/60 hover:text-white'"
                                :aria-current="index === {{ $i }} ? 'true' : 'false'"
                                aria-label="Go to {{ $service['title'] }}">{{ $service['n'] }}</button>
                    @endforeach
                </div>

                <button type="button" @click="next()"
                        class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-gray-900 transition hover:bg-white/85"
                        aria-label="Next service">
                    <i class="fas fa-arrow-right text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</section>
</div>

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

<!-- Testimonials -->
{{-- Reads the admin-managed testimonies table, so real entries added in the
     panel replace the seeded placeholders with no code change. Renders nothing
     at all when the table is empty rather than an empty card. --}}
@php
    $quotes = ($testimonials ?? collect())->values();

    // Where each avatar sits on the map. Percentages of the map box, chosen to
    // land on populated areas rather than open ocean.
    $pins = [
        ['top' => '16%', 'left' => '14%'],
        ['top' => '16%', 'left' => '77%'],
        ['top' => '46%', 'left' => '8%'],
        ['top' => '52%', 'left' => '86%'],
        // Card is 510px centred in a 1152px map, so it covers 28% to 72%.
        // Anything pinned inside that band disappears behind it.
        ['top' => '28%', 'left' => '22%'],
    ];

    // Initials for the monogram fallback. Honorifics dropped, single names
    // handled, so "Dr. Priya Raman" reads PR and "Priya" reads P.
    $initials = function (?string $name) {
        $parts = preg_split('/\s+/', trim((string) $name));
        $parts = array_values(array_filter($parts, fn ($p) => !preg_match('/^(mr|mrs|ms|dr|prof)\.?$/i', $p)));
        if (!$parts) return '';
        return strtoupper(count($parts) === 1
            ? substr($parts[0], 0, 1)
            : substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
    };
@endphp

@if ($quotes->isNotEmpty())
<section class="bg-white pt-20 pb-16 lg:pt-[120px]"
         x-data="{ active: 0, count: {{ $quotes->count() }}, paused: false, timer: null, reduce: false,
                   init() {
                       this.reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                       this.play();
                       document.addEventListener('visibilitychange', () => document.hidden ? this.halt() : this.play());
                   },
                   destroy() { this.halt(); },
                   play() { if (this.reduce) return; this.halt(); this.timer = setInterval(() => { if (!this.paused) this.active = (this.active + 1) % this.count; }, 5000); },
                   halt() { clearInterval(this.timer); this.timer = null; } }"
         @mouseenter="paused = true" @mouseleave="paused = false"
         @focusin="paused = true" @focusout="paused = false">

    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <span data-reveal="0" class="inline-block rounded-full bg-accent-600 px-3 py-2 text-sm font-normal leading-[21px] text-white">Testimonial</span>

            <h2 data-reveal="120" class="mt-2 mx-auto max-w-[640px] font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] text-gray-900">
                Customer testimonials for logistics services
            </h2>
        </div>

        <div class="relative mx-auto mt-10 max-w-[1152px]">

            {{-- Dotted map, decorative only. The source is a 934KB SVG of
                 individual dots, so it ships rasterised: 71KB avif with alpha,
                 which keeps the white section showing through. --}}
            <picture class="pointer-events-none absolute inset-x-0 top-0 hidden select-none sm:block" aria-hidden="true">
                <source srcset="{{ asset('temp/custom/images/testimonials/worldmap.avif') }}" type="image/avif">
                <source srcset="{{ asset('temp/custom/images/testimonials/worldmap.webp') }}" type="image/webp">
                <img src="{{ asset('temp/custom/images/testimonials/worldmap.png') }}" alt=""
                     class="w-full" loading="lazy" decoding="async">
            </picture>

            {{-- Pinned avatars. Hidden below sm, where the map is hidden too and
                 they would have nothing to sit on. --}}
            <div class="pointer-events-none absolute inset-0 hidden sm:block" aria-hidden="true">
                @foreach ($quotes as $i => $quote)
                    @if (isset($pins[$i]))
                        <span class="absolute h-11 w-11 -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-full ring-2 ring-white shadow-md transition-all duration-500"
                              style="top: {{ $pins[$i]['top'] }}; left: {{ $pins[$i]['left'] }}"
                              :class="active === {{ $i }} ? 'opacity-0 scale-50' : 'opacity-100 scale-100'">
                            @if ($quote->picture)
                                <img src="{{ asset('storage/app/public/'.$quote->picture) }}" alt=""
                                     class="h-full w-full object-cover" loading="lazy">
                            @else
                                <span class="flex h-full w-full items-center justify-center bg-accent-600/15 text-xs font-semibold text-accent-700">{{ $initials($quote->name) }}</span>
                            @endif
                        </span>
                    @endif
                @endforeach
            </div>

            {{-- Active speaker, sitting above the card.

                 Fixed height with every slide absolutely positioned. Leaving the
                 first one in normal flow and the rest absolute made the container
                 collapse whenever a later slide was active, which pulled the card
                 up 120px and parked it right on top of the avatar. --}}
            <div class="relative mt-16 flex h-[120px] justify-center sm:mt-24 lg:mt-28">
                @foreach ($quotes as $i => $quote)
                    <div x-show="active === {{ $i }}" x-cloak
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-90"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-90"
                         class="absolute inset-0 flex justify-center">
                        <span class="flex h-[120px] w-[120px] items-center justify-center overflow-hidden rounded-full ring-4 ring-white shadow-xl">
                            @if ($quote->picture)
                                <img src="{{ asset('storage/app/public/'.$quote->picture) }}"
                                     alt="{{ $quote->name }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <span class="flex h-full w-full items-center justify-center bg-accent-600/15 font-heading text-3xl font-semibold text-accent-700">{{ $initials($quote->name) }}</span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Quote card. Fixed minimum height so swapping between a short and a
                 long quote does not make the section jump. --}}
            <div class="relative z-10 mx-auto -mt-10 w-full max-w-[510px] rounded-[30px] bg-white p-[30px] text-center shadow-[0_18px_50px_rgba(17,17,17,0.10)]">
                <div class="flex min-h-[196px] flex-col justify-center">
                    @foreach ($quotes as $i => $quote)
                        <div x-show="active === {{ $i }}" x-cloak
                             x-transition:enter="transition ease-out duration-500 delay-150"
                             x-transition:enter-start="opacity-0 translate-y-3"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             {{-- x-show alone. A static `hidden` class here would
                                  never come off: Alpine merges static classes with
                                  bound ones rather than replacing them, so every
                                  slide but the first stayed display:none forever.
                                  x-cloak covers the pre-hydration flash instead. --}}
                             >
                            <p class="text-base leading-relaxed text-gray-900">"{{ $quote->what_is_said }}"</p>
                            <p class="mt-6 font-semibold text-gray-900">{{ $quote->name }}</p>
                            @if ($quote->position)
                                <p class="mt-1 text-sm text-gray-500">{{ $quote->position }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Dots double as the progress indicator and manual control. --}}
                <div class="mt-6 flex items-center justify-center gap-2">
                    @foreach ($quotes as $i => $quote)
                        <button type="button" @click="active = {{ $i }}"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="active === {{ $i }} ? 'w-6 bg-accent-600' : 'w-2 bg-gray-300 hover:bg-gray-400'"
                                :aria-current="active === {{ $i }} ? 'true' : 'false'"
                                aria-label="Show testimonial {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Partner strip --}}
        <div class="mt-16 text-center">
            <p class="font-heading text-xl text-gray-900">Partners of world leading companies</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-6 sm:gap-x-14">
                @foreach ([
                    ['file' => 'fedex',          'name' => 'FedEx'],
                    ['file' => 'usps',           'name' => 'United States Postal Service'],
                    ['file' => 'tnt',            'name' => 'TNT'],
                    ['file' => 'bring',          'name' => 'Bring'],
                    ['file' => 'singapore-post', 'name' => 'Singapore Post'],
                ] as $partner)
                    {{-- Greyed back so the strip reads as one row rather than five
                         competing brand colours, and lifts on hover. --}}
                    <img src="{{ asset('temp/custom/images/partners/'.$partner['file'].'.svg') }}"
                         alt="{{ $partner['name'] }}"
                         class="h-8 w-auto opacity-35 grayscale transition duration-300 hover:opacity-70 sm:h-9"
                         loading="lazy" decoding="async">
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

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
