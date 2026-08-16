{{--
    Site navigation, one component in two modes.

    $overlay = true   sits inside the home hero, over the photography
    $overlay = false  standalone bar on inner pages, dark pill so it reads on white
--}}
@php($overlay = $overlay ?? false)

{{-- Horizontal inset matches the hero body's 24px so the logo lines up with the
     headline beneath it; the reference uses the same figure for both. --}}
<div class="{{ $overlay ? 'relative z-30 px-4 sm:px-6 pt-3' : 'sticky top-0 z-50 px-4 sm:px-6 pt-3' }}"
     x-data="{ open: false, services: false }">
    {{-- Full width: the logo sits hard left and the quote button hard right,
         rather than being centred inside a 1280px column. --}}
    <div class="w-full">
        <div class="flex items-center justify-between gap-4">

            {{-- Overlaid on the hero the logo needs the white wordmark; on an
                 inner page it sits on the light background and needs the dark one. --}}
            <a href="{{ url('/') }}" class="shrink-0">
                <img src="{{ $settings->logo
                        ? asset('storage/app/public/'.$settings->logo)
                        : asset($overlay ? 'temp/custom/images/logo-light.svg' : 'temp/custom/images/logo.svg') }}"
                     alt="{{ $settings->site_name }}"
                     {{-- Sized to the nav capsule's own height (~57px) so the bar
                          reads as one row rather than a small mark beside it. --}}
                     class="h-12 sm:h-14 w-auto object-contain">
            </a>

            {{-- Links live in their own translucent capsule. Measured off the
                 reference: rgba(255,255,255,.1) fill, 8px radius, 4.5px padding,
                 blur(26px), 1px rgba(255,255,255,.2) border, 40px between items.
                 The 40px gap is xl-only — the reference carries five links and we
                 carry six, which at 40px would crowd the quote button by 1280. --}}
            <nav class="hidden lg:flex items-center gap-6 xl:gap-10 rounded-lg {{ $overlay ? 'bg-white/10 ring-white/20' : 'bg-primary-900 ring-white/10' }} backdrop-blur-[26px] ring-1 ring-inset p-[4.5px] font-heading text-base font-medium tracking-[-0.01em] text-white/85">
                <a href="{{ url('/') }}"
                   class="rounded-lg px-3 py-2.5 transition {{ request()->is('/') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">Home</a>

                <div class="relative" @mouseenter="services = true" @mouseleave="services = false">
                    <button type="button" @click="services = !services"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2.5 transition {{ request()->is('services') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">
                        Services
                        <i class="fas fa-chevron-down text-[10px] transition" :class="services && 'rotate-180'"></i>
                    </button>

                    <div x-show="services" x-cloak x-transition.opacity class="absolute left-0 top-full pt-3 w-60">
                        <div class="rounded-2xl bg-primary-900 ring-1 ring-inset ring-white/10 shadow-2xl p-2">
                            @foreach ([
                                ['Air freight', 'services'],
                                ['Ocean freight', 'services'],
                                ['Road transport', 'services'],
                                ['Warehousing', 'services'],
                            ] as [$label, $path])
                                <a href="{{ url('/'.$path) }}"
                                   class="block rounded-xl px-4 py-2.5 text-white/85 hover:bg-white/10 hover:text-white transition">{{ $label }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ url('/order') }}"
                   class="rounded-lg px-3 py-2.5 transition {{ request()->is('order') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">Track</a>
                <a href="{{ url('/about') }}"
                   class="rounded-lg px-3 py-2.5 transition {{ request()->is('about') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">About</a>
                <a href="{{ url('/faq') }}"
                   class="rounded-lg px-3 py-2.5 transition {{ request()->is('faq') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">FAQ</a>
                <a href="{{ url('/contact') }}"
                   class="rounded-lg px-3 py-2.5 transition {{ request()->is('contact') ? 'bg-white/20 text-white' : 'hover:bg-white/10' }}">Contact</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                {{-- Reference CTA is two abutting blocks, not one pill: a 121x42
                     text block (padding 0 16px) and a 42x42 square icon block,
                     both 8px radius, in the same orange and touching with no gap
                     — the seam you see is just their adjacent rounded corners.
                     Text stays navy rather than the reference's white: their
                     orange is #f53c07 where white clears 4.5:1, ours is the
                     lighter accent-400 where it would fall to about 2.2:1. --}}
                <a href="{{ url('/request-quote') }}"
                   class="group inline-flex items-stretch h-[42px] text-sm font-bold text-primary-900">
                    <span class="flex items-center rounded-lg bg-accent-400 group-hover:bg-accent-300 px-4 transition">
                        <span class="hidden sm:inline">Get a quote</span>
                        <span class="sm:hidden">Quote</span>
                    </span>
                    <span class="flex w-[42px] shrink-0 items-center justify-center rounded-lg bg-accent-400 group-hover:bg-accent-300 transition">
                        <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-0.5"></i>
                    </span>
                </a>

                <button type="button" @click="open = !open"
                        class="lg:hidden flex h-[42px] w-[42px] items-center justify-center rounded-lg bg-accent-400 text-primary-900 hover:bg-accent-300 transition"
                        :aria-expanded="open" aria-label="Toggle navigation">
                    <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        {{-- Solid navy: opacity steps outside Tailwind's scale silently produce
             no background, which would leave white links on a white page. --}}
        <div x-show="open" x-cloak x-transition
             class="lg:hidden mt-3 rounded-3xl bg-primary-900 ring-1 ring-inset ring-white/10 shadow-2xl p-3">
            @foreach ([
                ['Home', '/'],
                ['Services', '/services'],
                ['Track a shipment', '/order'],
                ['About', '/about'],
                ['FAQ', '/faq'],
                ['Contact', '/contact'],
            ] as [$label, $path])
                <a href="{{ url($path) }}" class="block rounded-xl px-4 py-3 text-white hover:bg-white/10 transition">{{ $label }}</a>
            @endforeach
            <a href="{{ url('/request-quote') }}"
               class="mt-2 block rounded-xl bg-accent-400 px-4 py-3 text-center font-bold text-primary-900">Get a quote</a>
        </div>
    </div>
</div>
