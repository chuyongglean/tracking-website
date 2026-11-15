{{-- Call to action: dark textured panel with the hoisted container art.
     Copy and art come from Settings > Home page (cta.*), so it reads the same
     on every page it closes. Used at the foot of the home page and the inner
     pages. --}}
<div class="p-2">
<section class="panel-dark relative overflow-hidden rounded-[24px]">
    <div class="relative z-10 max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="max-w-[620px]">
            <h2 data-reveal="0" class="font-heading text-4xl sm:text-5xl lg:text-[64px] font-light leading-[1.12] sm:leading-[1.12] lg:leading-[1.12] tracking-[-0.045em] text-white">
                {!! $hp->lines('cta.heading') !!}
            </h2>

            <p data-animate class="mt-5 max-w-[46ch] text-base leading-relaxed text-white/75" style="--d: 150ms">
                {!! $hp->lines('cta.body') !!}
            </p>

            <div data-animate class="mt-8 flex flex-wrap items-center gap-3" style="--d: 250ms">
                <x-button href="{{ url('/request-quote') }}">{{ $hp->text('cta.button_primary') }}</x-button>
                <x-button href="{{ url('/order') }}" variant="ghost-dark">{{ $hp->text('cta.button_secondary') }}</x-button>
            </div>
        </div>
    </div>

    {{-- Container art bleeding off the panel's right edge, anchored to the top
         so the hoist cables come straight off the panel's border. Hidden below
         lg where it would sit behind the copy. Alpha survives via the PNG
         fallback. --}}
    @php $ctaArt = $hp->image('cta.image'); @endphp
    <picture class="pointer-events-none absolute -right-24 top-0 hidden w-[720px] select-none lg:block xl:w-[820px]" aria-hidden="true" data-animate="right" style="--d: 200ms">
        @foreach ($ctaArt['sources'] as $type => $url)
            <source srcset="{{ $url }}" type="{{ $type }}">
        @endforeach
        <img src="{{ $ctaArt['src'] }}" alt=""
             class="h-auto w-full" loading="lazy" decoding="async">
    </picture>
</section>
</div>
