{{-- Inner-page hero, built like the home hero: a full-bleed photo in a panel
     with the overlay nav inside it and the copy anchored bottom left. Corners
     are 3px here; the home hero (home/index.blade.php) uses 5px.

     image: a stem under temp/custom/images/heroes/ with .jpg, .webp and .avif
     siblings (1920x960, IMAGE-SOURCES.md). Pages using this must declare
     @section('own_header', 'hero') so the layout does not print a second nav.
     The slot renders under the intro, for a form or buttons. --}}
@props([
    'image',
    'title',
    'highlight' => null,
    'eyebrow' => null,
    'intro' => null,
    'crumb' => null,
    'size' => 'md',
])

@php
    $base = 'temp/custom/images/heroes/' . $image;
    $v = @filemtime(base_path($base . '.jpg')) ?: '';
    $heights = [
        'sm' => 'min-h-[400px] lg:min-h-[440px]',
        'md' => 'min-h-[460px] lg:min-h-[540px]',
        'lg' => 'min-h-[560px] lg:min-h-[640px]',
    ];
@endphp

<div class="p-2">
<section class="relative flex flex-col overflow-hidden rounded-[3px] bg-primary-900 {{ $heights[$size] ?? $heights['md'] }}">
    <div class="absolute inset-0 z-0" aria-hidden="true">
        <picture class="absolute inset-0 block">
            <source srcset="{{ asset($base . '.avif') }}?v={{ $v }}" type="image/avif">
            <source srcset="{{ asset($base . '.webp') }}?v={{ $v }}" type="image/webp">
            <img src="{{ asset($base . '.jpg') }}?v={{ $v }}" alt=""
                 class="hero-settle h-full w-full object-cover" fetchpriority="high" decoding="async">
        </picture>
        {{-- Neutral black washes, heaviest at the bottom left where the copy
             sits, so white text holds on the brightest photos (fog, open sky). --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/10 to-transparent"></div>
    </div>

    @include('includes.nav', ['overlay' => true])

    <div class="relative z-10 flex-1 flex items-end">
        <div class="w-full px-4 sm:px-6 pb-6 sm:pb-8 pt-20">
            <div class="max-w-[900px] text-white">
                @if ($crumb)
                    <nav aria-label="Breadcrumb" data-animate="fade" class="mb-5 flex items-center gap-2 text-sm text-white/70">
                        <a href="{{ url('/') }}" class="transition hover:text-accent-300">Home</a>
                        <i class="fas fa-chevron-right text-[9px] text-white/40" aria-hidden="true"></i>
                        <span class="text-white" aria-current="page">{{ $crumb }}</span>
                    </nav>
                @endif

                @if ($eyebrow)
                    <span data-reveal="0" class="inline-block rounded-full bg-accent-400 px-3 py-2 text-sm leading-[21px] text-primary-900">{{ $eyebrow }}</span>
                @endif

                <h1 data-reveal="80" class="mt-3 font-heading text-[40px] sm:text-5xl lg:text-6xl xl:text-[68px] font-light leading-[1.08] sm:leading-[1.1] lg:leading-[1.1] xl:leading-[1.08] tracking-[-0.055em] [text-shadow:0_2px_18px_rgba(0,0,0,0.5)]">
                    {!! $title !!}
                    @if ($highlight)
                        <span class="text-accent-400">{{ $highlight }}</span>
                    @endif
                </h1>

                @if ($intro)
                    <p data-animate class="mt-5 max-w-[58ch] text-base sm:text-lg leading-relaxed text-white/85" style="--d: 250ms">{{ $intro }}</p>
                @endif

                @if (trim($slot))
                    <div data-animate class="mt-8" style="--d: 350ms">
                        {{ $slot }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
</div>
