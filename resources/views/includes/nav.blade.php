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
                        : $hp->logo($overlay ? 'logo-light.svg' : 'logo.svg') }}"
                     alt="{{ $settings->site_name }}"
                     {{-- Sized to the nav capsule's own height (~57px) so the bar
                          reads as one row rather than a small mark beside it. --}}
                     class="h-12 sm:h-14 w-auto object-contain">
            </a>

            {{-- Links live in their own translucent capsule. Measured off the
                 reference: rgba(255,255,255,.1) fill, 8px radius, 4.5px padding,
                 blur(26px), 1px rgba(255,255,255,.2) border, 40px between items.
                 The 40px gap is xl-only - the reference carries five links and we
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
                        {{-- Near-solid navy in every mode. A see-through film does not
                             work here: the panel sits inside the nav capsule, whose own
                             backdrop blur makes it the backdrop root, so this panel's
                             blur cannot reach the hero headline behind it and the
                             headline's white letters showed straight through the menu.
                             95% navy holds the links readable over any photo or text.
                             overflow-hidden + pl-0: the hover fill runs flush to the
                             panel's left edge and is clipped to its corner radius,
                             which is what lets the fill be square on the left and
                             rounded only on the right. --}}
                        <div class="overflow-hidden rounded-2xl ring-1 ring-inset ring-white/15 shadow-2xl py-2 pr-2 pl-0 bg-primary-900/95">
                            @foreach ([
                                ['Air freight', 'services#air'],
                                ['Ocean freight', 'services#ocean'],
                                ['Road transport', 'services#road'],
                                ['Rail freight', 'services#rail'],
                                ['Warehousing', 'services#warehousing'],
                                ['Packaging and storage', 'services#packaging'],
                            ] as [$label, $path])
                                <a href="{{ url('/'.$path) }}"
                                   class="block rounded-l-none rounded-r-xl px-4 py-2.5 text-white/85 hover:bg-white/15 hover:text-white transition">{{ $label }}</a>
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
                     - the seam you see is just their adjacent rounded corners.
                     Text stays navy rather than the reference's white: their
                     orange is #f53c07 where white clears 4.5:1, ours is the
                     lighter accent-400 where it would fall to about 2.2:1. --}}
                <a href="{{ url('/request-quote') }}"
                   class="group inline-flex items-stretch gap-1.5 h-[42px] text-sm font-bold text-primary-900">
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

        {{-- Full-screen glass menu.

             Teleported to <body> on purpose. Left in place it is a fixed element
             inside the hero's stacking context, so later sections further down the
             document would paint over it; teleporting puts it at the top level
             where a plain z-index is enough.

             The tint is primary-900/70 rather than a light film: this overlay has
             to hold white text over whatever it happens to cover, which includes
             the white page body on inner pages. --}}
        <template x-teleport="body">
            <div x-show="open" x-cloak
                 @keydown.escape.window="open = false"
                 {{-- The body class drives hiding the Google Translate switcher,
                      which is fixed with a z-index in the hundreds of thousands
                      and otherwise floats over the menu. Outbidding it would be a
                      race; taking it out of the picture while the menu is open is
                      the stable fix. --}}
                 x-effect="document.body.style.overflow = open ? 'hidden' : '';
                           document.body.classList.toggle('menu-open', open)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="lg:hidden fixed inset-0 z-[100] bg-primary-900/70 backdrop-blur-2xl"
                 role="dialog" aria-modal="true" aria-label="Menu">

                <div class="flex h-full flex-col">
                    <div class="flex items-center justify-between px-4 sm:px-6 pt-3">
                        <img src="{{ $settings->logo
                                ? asset('storage/app/public/'.$settings->logo)
                                : $hp->logo('logo-light.svg') }}"
                             alt="{{ $settings->site_name }}" class="h-12 w-auto object-contain">

                        <button type="button" @click="open = false"
                                class="flex h-[42px] w-[42px] items-center justify-center rounded-lg bg-accent-400 text-primary-900 transition hover:bg-accent-300"
                                aria-label="Close menu">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    {{-- Same left-flat, right-rounded hover as the desktop dropdown. --}}
                    <nav class="flex-1 flex flex-col justify-center gap-1 pr-6">
                        @foreach ([
                            ['Home', '/'],
                            ['Services', '/services'],
                            ['Track a shipment', '/order'],
                            ['About', '/about'],
                            ['FAQ', '/faq'],
                            ['Contact', '/contact'],
                        ] as [$label, $path])
                            <a href="{{ url($path) }}"
                               class="block rounded-l-none rounded-r-2xl px-6 py-3.5 font-heading text-2xl text-white/90 transition hover:bg-white/15 hover:text-white {{ request()->is(ltrim($path, '/') ?: '/') ? 'bg-white/15 text-white' : '' }}">{{ $label }}</a>
                        @endforeach
                    </nav>

                    <div class="px-6 pb-10">
                        <a href="{{ url('/request-quote') }}"
                           class="flex items-center justify-center gap-3 rounded-lg bg-accent-400 px-4 py-3.5 font-bold text-primary-900 transition hover:bg-accent-300">
                            Get a quote
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
