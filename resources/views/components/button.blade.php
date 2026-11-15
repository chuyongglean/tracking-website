{{-- The site's button. "gold" is the two-block button from the home page and
     nav: a text block and a square arrow block, both 8px radius, navy text on
     accent-400 (11:1), with a 6px gap so the two read as separate blocks
     rather than touching. The ghost variants are outlined, for use
     beside a gold one: ghost-dark on dark panels and photos, ghost-light on
     white. Renders an <a> when given href, otherwise a <button> (type submit
     unless overridden). --}}
@props(['href' => null, 'variant' => 'gold', 'type' => 'submit', 'icon' => 'fa-arrow-right'])

@php
    $tag = $href ? 'a' : 'button';
    $link = $href ? ['href' => $href] : ['type' => $type];
@endphp

@if ($variant === 'gold')
    <{{ $tag }} {{ $attributes->merge($link)->merge(['class' => 'group inline-flex items-stretch gap-1.5 h-[46px] text-sm font-bold text-primary-900']) }}>
        <span class="flex items-center rounded-lg bg-accent-400 group-hover:bg-accent-300 px-5 transition">{{ $slot }}</span>
        <span class="flex w-[46px] shrink-0 items-center justify-center rounded-lg bg-accent-400 group-hover:bg-accent-300 transition">
            <i class="fas {{ $icon }} text-xs transition group-hover:translate-x-0.5" aria-hidden="true"></i>
        </span>
    </{{ $tag }}>
@else
    <{{ $tag }} {{ $attributes->merge($link)->merge(['class' => 'inline-flex h-[46px] items-center gap-2 rounded-lg px-5 text-sm font-bold ring-1 ring-inset transition ' . ($variant === 'ghost-dark' ? 'text-white ring-white/30 hover:bg-white/10' : 'text-gray-900 ring-gray-300 hover:bg-gray-100')]) }}>
        {{ $slot }}
    </{{ $tag }}>
@endif
