{{-- Partner strip: the logos set at Settings > Home page, as a slow marquee.
     Shared by the home page and the About page so both always show the same
     set. Each logo is a slot; the company name is the slot's description,
     which is also its alt text. A slot with no artwork is skipped rather than
     left as a gap, so a site with three partners shows three. --}}
@php
    $partners = [];
    foreach (range(1, 5) as $n) {
        $logo = $hp->image("partners.$n.image");
        if ($logo['exists']) {
            $partners[] = $logo;
        }
    }
@endphp

@if (count($partners))
<div {{ $attributes->merge(['class' => 'text-center']) }} data-animate="fade">
    <p class="font-heading text-xl text-gray-900">{{ $hp->text('partners.heading') }}</p>

    {{-- Masked at both edges so logos fade in and out rather than being
         chopped off at the container border. --}}
    <div class="partner-marquee mt-8 overflow-hidden"
         style="-webkit-mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);
                        mask-image: linear-gradient(to right, transparent, #000 8%, #000 92%, transparent);">

        {{-- w-max keeps the track on one line so it can slide; the set is
             rendered twice and the animation travels exactly -50%, which is the
             duplicate's start, so the wrap is invisible. --}}
        <div class="partner-track flex w-max items-center gap-x-14 sm:gap-x-20">
            @foreach ([false, true] as $isDuplicate)
                @foreach ($partners as $partner)
                    {{-- Greyed back so the strip reads as one row rather than
                         five competing brand colours. --}}
                    <img src="{{ $partner['src'] }}"
                         @if ($isDuplicate) alt="" aria-hidden="true" @else alt="{{ $partner['alt'] }}" @endif
                         class="h-9 w-auto shrink-0 opacity-60 grayscale transition duration-300 hover:opacity-90 sm:h-11"
                         loading="lazy" decoding="async">
                @endforeach
            @endforeach
        </div>
    </div>
</div>
@endif
