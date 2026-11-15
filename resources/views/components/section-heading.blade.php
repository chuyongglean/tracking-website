{{-- Section heading as the home page sets it: a gold pill, a large light
     heading that reveals word by word, and an optional intro. The pill is
     navy on accent-400 (11:1); the heading is 48px / weight 400 / -0.042em at
     lg. dark: true flips the heading and intro to white for dark panels. --}}
@props(['eyebrow' => null, 'title', 'intro' => null, 'align' => 'center', 'dark' => false, 'width' => 'max-w-[680px]'])

<div {{ $attributes->merge(['class' => $align === 'center' ? 'text-center' : '']) }}>
    @if ($eyebrow)
        <span data-reveal="0" class="inline-block rounded-full bg-accent-400 px-3 py-2 text-sm font-normal leading-[21px] text-primary-900">{{ $eyebrow }}</span>
    @endif

    <h2 data-reveal="120" class="mt-2 {{ $align === 'center' ? 'mx-auto' : '' }} {{ $width }} font-heading text-3xl sm:text-4xl lg:text-5xl font-normal leading-[1.16] sm:leading-[1.16] lg:leading-[1.16] tracking-[-0.042em] {{ $dark ? 'text-white' : 'text-gray-900' }}">
        {!! $title !!}
    </h2>

    @if ($intro)
        <p data-animate class="mt-4 {{ $align === 'center' ? 'mx-auto' : '' }} max-w-[60ch] text-base leading-relaxed {{ $dark ? 'text-white/75' : 'text-gray-600' }}" style="--d: 200ms">{{ $intro }}</p>
    @endif
</div>
