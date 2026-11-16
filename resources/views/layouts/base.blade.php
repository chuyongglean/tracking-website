<!DOCTYPE html>
<html dir="ltr" lang="en-US" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    {{-- Marks the document as scripted before first paint. The reveal styles
         below hang off `.js`, so with JavaScript off nothing is ever hidden and
         every heading renders normally instead of staying at opacity 0. --}}
    <script>document.documentElement.classList.add('js');</script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="description" content="{{$settings->site_name}} is a global logistics service provider offering premium shipping, courier, and tracking services worldwide." />
    <meta name="keywords" content="logistics, shipping, freight, courier, transport, global delivery, package tracking" />
    <meta name="author" content="{{$settings->site_name}}" />
    <meta name="robots" content="index, follow" />
    <meta name="google-site-verification" content="" />

    <!-- Modern Font -->
    {{-- Outfit stands in for the reference design's Rationaldisplay, which is a
         licensed Webflow face. Same geometric character, and it holds up at the
         300 weight the hero headline uses. --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (pinned, loaded once). The collapse plugin must come first. -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.12.0/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.12.0/dist/cdn.min.js"></script>

    <script>
        // Scroll reveal. One observer for every [data-reveal] on the page rather
        // than an Alpine component per element: these are static decorations
        // with no state, and this also covers markup Alpine never touches.
        // data-reveal="120" offsets that whole heading behind its neighbours.
        document.addEventListener('DOMContentLoaded', () => {
            const targets = document.querySelectorAll('[data-reveal]');
            if (!targets.length) return;

            const STEP = 45;   // ms between consecutive words

            // Wrap every word in its own span so each can carry a delay, which is
            // what makes the line reveal across rather than arrive in one piece.
            // Walks text nodes only, so <br> survives as a line break and inline
            // markup (a coloured span, a link) keeps its element and gets split
            // inside it. Whitespace goes back as real text nodes, otherwise
            // inline-block words would never wrap at the end of a line.
            const splitWords = (root, base) => {
                let i = 0;
                const walk = (node) => {
                    [...node.childNodes].forEach((child) => {
                        if (child.nodeType === Node.TEXT_NODE) {
                            if (!child.textContent.trim()) return;
                            const frag = document.createDocumentFragment();
                            child.textContent.split(/(\s+)/).forEach((part) => {
                                if (!part) return;
                                if (/^\s+$/.test(part)) {
                                    frag.appendChild(document.createTextNode(part));
                                    return;
                                }
                                const w = document.createElement('span');
                                w.className = 'rv-word';
                                w.textContent = part;
                                w.style.transitionDelay = (base + i++ * STEP) + 'ms';
                                frag.appendChild(w);
                            });
                            child.replaceWith(frag);
                        } else if (child.nodeType === Node.ELEMENT_NODE && child.tagName !== 'BR') {
                            walk(child);
                        }
                    });
                };
                walk(root);
            };

            targets.forEach((el) => splitWords(el, parseInt(el.dataset.reveal, 10) || 0));

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                targets.forEach((el) => el.classList.add('is-revealed'));
                return;
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-revealed');
                    io.unobserve(entry.target);   // reveal once, don't re-hide on scroll back
                });
            }, { threshold: 0.2, rootMargin: '0px 0px -8% 0px' });

            targets.forEach((el) => io.observe(el));

            // Timeline legs. Same observer pattern, but no word splitting: these
            // are addresses and reference numbers, which should not be chopped
            // into separately animating fragments.
            const steps = document.querySelectorAll('[data-steps]');
            if (steps.length) {
                const stepIo = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        entry.target.classList.add('is-revealed');
                        stepIo.unobserve(entry.target);
                    });
                }, { threshold: 0.15, rootMargin: '0px 0px -10% 0px' });
                steps.forEach((el) => stepIo.observe(el));
            }
        });

        // Block reveal for [data-animate]. Groups stagger their children by the
        // group's value in ms (default 90) unless a child sets its own --d.
        // With reduced motion asked for, everything is marked in at once and the
        // CSS above drops the animation.
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-animate-group]').forEach((group) => {
                const step = parseInt(group.dataset.animateGroup, 10) || 90;
                [...group.querySelectorAll(':scope > [data-animate]')].forEach((el, i) => {
                    if (!el.style.getPropertyValue('--d')) el.style.setProperty('--d', (i * step) + 'ms');
                });
            });

            const blocks = document.querySelectorAll('[data-animate]');
            if (!blocks.length) return;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                blocks.forEach((el) => el.classList.add('is-in'));
                return;
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-in');
                    io.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

            blocks.forEach((el) => io.observe(el));
        });
    </script>

    <script>
        // Plane flies along the route arc, driven by scroll position rather than
        // a timer, so it tracks the reader instead of running off on its own.
        document.addEventListener('DOMContentLoaded', () => {
            const box = document.querySelector('[data-route]');
            if (!box) return;

            const path  = box.querySelector('[data-route-path]');
            const plane = box.querySelector('[data-route-plane]');
            const icon  = box.querySelector('[data-route-plane-icon]');
            if (!path || !plane) return;

            // Percentages, not pixels: the SVG scales with its container, and the
            // wrapper carries the same aspect, so a point in viewBox space maps
            // straight onto a percentage of the box at any width.
            const VB = { w: 700, h: 200 };
            const length = path.getTotalLength();
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            let ticking = false;

            const place = (t) => {
                const at = path.getPointAtLength(t * length);
                plane.style.left = ((at.x / VB.w) * 100) + '%';
                plane.style.top  = ((at.y / VB.h) * 100) + '%';

                if (!icon) return;
                // Aim the nose down the tangent, sampled a little further along.
                const next = path.getPointAtLength(Math.min(length, t * length + 2));
                const angle = Math.atan2(next.y - at.y, next.x - at.x) * 180 / Math.PI;
                icon.style.transform = 'rotate(' + angle + 'deg)';
            };

            const update = () => {
                ticking = false;
                const r = box.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;

                // Travel is spread over the approach: it departs as the arc enters
                // from the bottom and lands as it clears the upper third, so the
                // whole flight is visible without having to scroll past it.
                const enter = vh * 0.92;
                const exit  = vh * 0.30;
                const t = Math.min(1, Math.max(0, (enter - r.top) / (enter - exit)));
                place(t);
            };

            const onScroll = () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(update);
            };

            if (reduce) {
                place(1);   // land it; no scroll-linked motion
                return;
            }

            place(0);
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll);
            update();
        });
    </script>

    <script>
        // Walks the active item down every [data-steps] list as the reader
        // scrolls, so exactly one marker per list is lit at a time. Shared by the
        // shipment timeline and the FAQ numbering, each tracked independently.
        document.addEventListener('DOMContentLoaded', () => {
            const lists = [...document.querySelectorAll('[data-steps]')]
                .map((list) => ({ list, items: [...list.querySelectorAll('li')] }))
                .filter((entry) => entry.items.length);
            if (!lists.length) return;

            let ticking = false;

            const update = () => {
                ticking = false;
                // A line across the upper-middle of the viewport: an item becomes
                // active once its marker has risen past it. Using the marker rather
                // than the whole li keeps the switch tied to the numbered dot the
                // reader is actually looking at.
                const line = (window.innerHeight || 0) * 0.55;

                lists.forEach(({ items }) => {
                    let active = -1;
                    items.forEach((li, i) => {
                        const marker = li.querySelector('[data-step-marker]') || li;
                        if (marker.getBoundingClientRect().top <= line) active = i;
                    });

                    // Below the whole list, hold the final item lit rather than
                    // dropping back to none: the sequence finished, it was not undone.
                    const last = items[items.length - 1].getBoundingClientRect();
                    if (last.bottom < 0) active = items.length - 1;

                    items.forEach((li, i) => li.classList.toggle('is-active', i === active));
                });
            };

            const onScroll = () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(update);
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll);
            update();
        });
    </script>

    <script>
        // Count-up for the stats figures. Registered on alpine:init because the
        // Alpine bundles above are deferred, so Alpine is not defined yet here.
        // Uses a plain IntersectionObserver rather than x-intersect - that lives
        // in Alpine's Intersect plugin, which this page does not load.
        document.addEventListener('alpine:init', () => {
            // Services carousel. Backed by a real scroll container rather than a
            // transform, so touch swipe and keyboard scrolling work without any
            // extra code and the buttons just drive the same scrollLeft.
            // Services marquee. Cards drift left continuously and wrap seamlessly,
            // which is why the markup renders the set twice: with a single copy
            // there is nothing to show in the gap while the first card travels
            // back round. Scroll position, not a transform, so the arrows, the
            // pager and touch swipe all still work on the same element.
            Alpine.data('serviceCarousel', () => ({
                index: 0,
                count: 0,        // cards in ONE set, not the doubled DOM
                paused: false,
                reduce: false,
                seeking: false,
                seekTimer: null,
                frame: null,
                speed: 0.6,      // px per frame, about 36px/s at 60fps

                init() {
                    const rail = this.$refs.rail;
                    this.count = rail.children.length / 2;
                    this.reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    this.sync();
                    this.play();

                    // Cycling in a hidden tab burns work for nobody, and rAF is
                    // throttled there anyway, so stop cleanly instead.
                    document.addEventListener('visibilitychange', () => {
                        if (document.hidden) this.halt(); else this.play();
                    });
                },

                destroy() { this.halt(); },

                play() {
                    if (this.reduce || this.frame) return;   // no unattended motion
                    const step = () => {
                        this.frame = requestAnimationFrame(step);
                        if (this.paused || this.seeking) return;
                        const rail = this.$refs.rail;
                        // scrollWidth covers both copies, so one set is half of it.
                        const half = rail.scrollWidth / 2;
                        rail.scrollLeft += this.speed;
                        if (rail.scrollLeft >= half) rail.scrollLeft -= half;
                        this.sync();
                    };
                    this.frame = requestAnimationFrame(step);
                },

                halt() {
                    if (this.frame) cancelAnimationFrame(this.frame);
                    this.frame = null;
                },

                go(i) {
                    const rail = this.$refs.rail;
                    const target = ((i % this.count) + this.count) % this.count;   // wraps both ways
                    const card = rail.children[target];
                    if (!card) return;

                    this.index = target;
                    this.seeking = true;
                    clearTimeout(this.seekTimer);
                    this.seekTimer = setTimeout(() => { this.seeking = false; }, 700);

                    // offsetLeft is relative to the rail's offset parent, so the
                    // rail's own offset has to come back out of it.
                    rail.scrollTo({ left: card.offsetLeft - rail.offsetLeft, behavior: 'smooth' });
                },

                next() { this.go(this.index + 1); },
                prev() { this.go(this.index - 1); },

                // Nearest card to the rail's left edge, folded back into the first
                // set so the pager reads 01..05 however far the marquee has run.
                sync() {
                    if (this.seeking) return;
                    const rail = this.$refs.rail;
                    let best = 0;
                    let bestDistance = Infinity;
                    [...rail.children].forEach((card, i) => {
                        const d = Math.abs(card.offsetLeft - rail.offsetLeft - rail.scrollLeft);
                        if (d < bestDistance) { bestDistance = d; best = i; }
                    });
                    this.index = best % this.count;
                },
            }));

            Alpine.data('counter', (target, suffix = '', dec = 0) => ({
                shown: target,
                get display() {
                    return this.shown.toFixed(dec) + suffix;
                },
                init() {
                    // Honour reduced motion by simply staying on the final value.
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                    this.shown = 0;
                    const io = new IntersectionObserver((entries) => {
                        if (!entries[0].isIntersecting) return;
                        io.disconnect();
                        const duration = 1600;
                        const started = performance.now();
                        const tick = (now) => {
                            const p = Math.min(1, (now - started) / duration);
                            // ease-out cubic, so it decelerates onto the number
                            this.shown = target * (1 - Math.pow(1 - p, 3));
                            if (p < 1) {
                                requestAnimationFrame(tick);
                            } else {
                                this.shown = target;   // land exactly, not 31.998
                            }
                        };
                        requestAnimationFrame(tick);
                    }, { threshold: 0.4 });
                    io.observe(this.$el);
                },
            }));
        });
    </script>


    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="{{ $settings->favicon ? asset('storage/app/public/'.$settings->favicon) : asset('temp/custom/images/favicon.png') }}" rel="shortcut icon">
    {{-- Every view sets a `title` section, but this tag used to be hardcoded, so
         all pages shared one title and the Site Title at Admin > Settings did
         nothing. A section given as a string is already escaped by Blade,
         hence the raw echo; the site name is escaped here. --}}
    @php
        $pageTitle = trim($__env->yieldContent('title'));
        $siteName = e($settings->site_name);
        if ($pageTitle === '') {
            $pageTitle = "Welcome to {$siteName} - Premium Global Shipping Solutions";
        } elseif (strpos($pageTitle, $siteName) === false) {
            $pageTitle .= " | {$siteName}";
        }
    @endphp
    <title>{!! $pageTitle !!}</title>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        // One family across the whole site, matching the
                        // reference, which sets body copy in the same face as its
                        // headings at weight 400. `sans` is overridden too so
                        // anything falling back to Tailwind's default picks it up
                        // rather than quietly reverting to system-ui.
                        'sans': ['Outfit', 'Inter', 'sans-serif'],
                        'heading': ['Outfit', 'Inter', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        // Brand blue for structure, navigation and trust
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#172554',
                        },
                        // Brand gold for calls to action and highlights. Pair
                        // 300/400 with dark blue text (400 #facc15 is 11:1
                        // under primary-900) and 600/700 with white. Stock
                        // Tailwind yellow up to 500; from 600 it runs one step
                        // deeper (600 is yellow-700 #a16207, 4.9:1 under white;
                        // 700 is yellow-800 #854d0e, 7.3:1), because stock
                        // yellow-600 is only 2.9:1 under white and the inner
                        // pages put white text on accent-600 throughout. Text
                        // on white or on a tinted panel uses 700.
                        //
                        // The previous accent (blue) shared hex values with
                        // the primary navy above, so colours were swapped
                        // inside this block only, never by a file-wide map.
                        accent: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#fde047',
                            400: '#facc15',
                            500: '#eab308',
                            600: '#a16207',
                            700: '#854d0e',
                            800: '#713f12',
                            900: '#422006',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out forwards',
                        'bounce-slow': 'bounce 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Alpine.js x-cloak directive */
        [x-cloak] {
            display: none !important;
        }


        body {
            top: 0px !important;
        }

        .skiptranslate iframe {
            visibility: hidden !important;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Smooth transitions, only for visitors who have not asked their system
           to reduce motion. */
        @media (prefers-reduced-motion: no-preference) {
            * {
                transition: all 0.3s ease;
            }

            html {
                scroll-behavior: smooth;
            }
        }

        /* Language switcher: appearance only.
           Nothing here touches display, position, visibility or any offset, so
           the widget's own open/close and translation logic is untouched; it
           toggles .gt_options via display and that is left entirely alone.
           !important throughout because GTranslate ships its own stylesheet. */
        /* Root wraps BOTH the chip and the open list, so it must not carry the
           pill radius: that clipped the language list into an oval. Radius
           belongs on .gt-selected and .gt_options individually. */
        .gt_float_switcher {
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
            font-family: 'Outfit', Inter, sans-serif !important;
            font-size: 14px !important;
        }

        /* The chip itself: dark pill, circular flag, white label. */
        .gt_float_switcher .gt-selected {
            background: #0c0b0d !important;
            border: 1px solid rgba(255, 255, 255, .12) !important;
            border-radius: 9999px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .28) !important;
        }

        .gt_float_switcher .gt-selected .gt-current-lang {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 6px 16px 6px 6px !important;
            color: #fff !important;
        }

        .gt_float_switcher .gt-current-lang img {
            width: 28px !important;
            height: 28px !important;
            object-fit: cover !important;
            border-radius: 9999px !important;
            /* GTranslate ships margin-right: 5px here, which stacks on top of the
               flex gap and makes the spacing 13px instead of 8. Gap owns it. */
            margin: 0 !important;
            flex: none !important;
        }

        .gt_float_switcher .gt-lang-code {
            color: #fff !important;
            font-weight: 500 !important;
            text-transform: uppercase !important;
            /* The label sat 2px below the flag's centre: its own line-height and
               offsets were pushing the box down inside the centred row. Reset so
               align-items has a clean box to centre. */
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1 !important;
            position: static !important;
            top: auto !important;
        }

        /* The reference chip carries no chevron. Decorative only: the whole
           chip stays the click target, so hiding it costs no behaviour. */
        .gt_float_switcher .gt_float_switcher-arrow {
            display: none !important;
        }

        /* Open list: same glass and same left-flat, right-rounded hover as the
           nav dropdown. Tinted dark rather than a light film because this floats
           over arbitrary page content, most of it white. */
        .gt_float_switcher .gt_options {
            background: rgba(23, 37, 84, .82) !important;
            -webkit-backdrop-filter: blur(26px) !important;
            backdrop-filter: blur(26px) !important;
            border: 1px solid rgba(255, 255, 255, .15) !important;
            border-radius: 16px !important;
            /* overflow-y must stay auto: the widget caps this list's height and
               relies on it scrolling through all 104 languages. A blanket
               `overflow: hidden` clips the hover fill to the rounded corners but
               silently kills that scroll. Only the x axis is hidden; the radius
               still clips the fill on a scroll container. */
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain !important;
            padding: 8px 8px 8px 0 !important;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .35) !important;
        }

        /* Slim scrollbar so the list reads as scrollable without a chunky bar. */
        .gt_float_switcher .gt_options::-webkit-scrollbar {
            width: 6px;
        }

        .gt_float_switcher .gt_options::-webkit-scrollbar-track {
            background: transparent;
        }

        .gt_float_switcher .gt_options::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .25);
            border-radius: 9999px;
        }

        .gt_float_switcher .gt_options::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, .4);
        }

        .gt_float_switcher .gt_options a {
            background: transparent !important;
            color: rgba(255, 255, 255, .85) !important;
            border-radius: 0 12px 12px 0 !important;
            padding: 10px 16px !important;
            transition: background-color .2s ease, color .2s ease !important;
        }

        .gt_float_switcher .gt_options a:hover {
            background: rgba(255, 255, 255, .15) !important;
            color: #fff !important;
        }

        .gt_float_switcher .gt_options a img {
            width: 20px !important;
            height: 20px !important;
            object-fit: cover !important;
            border-radius: 9999px !important;
        }

        /* The translate switcher is fixed at a very high z-index, so it sits on
           top of the full-screen mobile menu. Hidden for as long as that is open. */
        body.menu-open .gt_float_switcher,
        body.menu-open #google_translate_element {
            display: none !important;
        }

        /* Dark panel texture. A CSS background rather than an <img>, so the plain
           url() line comes first as the fallback and image-set() overrides it
           where supported; browsers that do not understand image-set simply keep
           the JPEG. background-color stays set underneath so the panel is the
           right colour before the texture loads and wherever cover leaves an
           edge. */
        .panel-dark {
            background-color: #0c0b0d;
            background-image: url('{{ asset('temp/custom/images/services/panel-bg.jpg') }}');
            background-image: image-set(
                url('{{ asset('temp/custom/images/services/panel-bg.avif') }}') type('image/avif'),
                url('{{ asset('temp/custom/images/services/panel-bg.webp') }}') type('image/webp'),
                url('{{ asset('temp/custom/images/services/panel-bg.jpg') }}') type('image/jpeg'));
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Partner logo marquee. A CSS animation rather than scroll position: this
           strip has no controls and needs a constant speed, which a keyframe
           holds more smoothly than a per-frame scroll nudge.

           The track holds the set twice and travels exactly -50%, so it lands on
           the duplicate in the same visual position as the start and the loop is
           invisible. */
        @keyframes partner-drift {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        .partner-track {
            animation: partner-drift 45s linear infinite;
            will-change: transform;
        }

        .partner-marquee:hover .partner-track {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .partner-track {
                animation: none;
            }
        }

        /* Swipe rails: keep the scroll behaviour, drop the visible bar. */
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Scroll reveal for section headings. Gated on .js so a no-script
           render never hides anything, and the transition is declared here
           rather than via Tailwind so the universal `* { transition: all .3s }`
           above cannot shorten it. */
        /* The heading itself flows in, word by word from the left, rather than
           the whole block sliding as one piece. Each word is wrapped by the
           script below and given its own transition-delay, so the line reveals
           across instead of arriving all at once. Nothing is hidden until that
           script has actually wrapped the words, which is why the hidden state
           hangs off .rv-word and not the heading. */
        .js [data-reveal] .rv-word {
            display: inline-block;
            opacity: 0;
            transform: translateY(.5em);
            transition: opacity .55s cubic-bezier(.22, .61, .36, 1),
                        transform .55s cubic-bezier(.22, .61, .36, 1);
            will-change: opacity, transform;
        }

        .js [data-reveal].is-revealed .rv-word {
            opacity: 1;
            transform: none;
        }

        /* Timeline legs drop in from above, first to last. Delay is set per item
           in the markup so the stagger follows the journey's order. */
        .js [data-steps] > li {
            opacity: 0;
            transform: translateY(-14px);
            transition: opacity .5s cubic-bezier(.22, .61, .36, 1),
                        transform .5s cubic-bezier(.22, .61, .36, 1);
        }

        .js [data-steps].is-revealed > li {
            opacity: 1;
            transform: none;
        }

        /* Active leg. One at a time, walking down the timeline as the reader
           scrolls, so the marker tracks where they are in the journey. */
        [data-step-marker] {
            transition: background-color .3s ease, color .3s ease, transform .3s ease;
        }

        [data-steps] > li.is-active [data-step-marker] {
            background-color: #facc15;
            color: #172554;
            transform: scale(1.08);
        }

        /* The plane rides the arc under scroll, so it must not also inherit the
           page's universal `* { transition: all .3s }` or it fights the JS. */
        [data-route-plane] {
            transition: none !important;
            will-change: left, top;
        }

        [data-route-plane-icon] {
            transition: transform .25s ease-out;
        }

        @media (prefers-reduced-motion: reduce) {
            .js [data-steps] > li {
                opacity: 1;
                transform: none;
                transition: none;
            }

            [data-route-plane-icon] {
                transition: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .js [data-reveal] .rv-word {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        /* Block reveal. [data-animate] fades a block up as it scrolls into view
           ("fade", "zoom", "left" and "right" vary the entrance); a parent with
           [data-animate-group] staggers its children, and --d on an element sets
           its own delay. Keyframes with fill-mode backwards rather than a
           transition: the element's own transitions (hover lifts, the expanding
           gallery) stay untouched, and once the entrance has run the element is
           back on its normal styles. Gated on .js so a no-script render never
           hides anything. */
        .js [data-animate]:not(.is-in) {
            opacity: 0;
        }

        .js [data-animate].is-in {
            animation: rv-up .8s cubic-bezier(.22, .61, .36, 1) var(--d, 0ms) backwards;
        }

        .js [data-animate="fade"].is-in  { animation-name: rv-fade; }
        .js [data-animate="zoom"].is-in  { animation-name: rv-zoom; }
        .js [data-animate="left"].is-in  { animation-name: rv-left; }
        .js [data-animate="right"].is-in { animation-name: rv-right; }

        @keyframes rv-up    { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
        @keyframes rv-fade  { from { opacity: 0; } to { opacity: 1; } }
        @keyframes rv-zoom  { from { opacity: 0; transform: scale(.95); } to { opacity: 1; transform: none; } }
        @keyframes rv-left  { from { opacity: 0; transform: translateX(-36px); } to { opacity: 1; transform: none; } }
        @keyframes rv-right { from { opacity: 0; transform: translateX(36px); } to { opacity: 1; transform: none; } }

        /* Hero photos settle from a slight zoom as the page opens. */
        .hero-settle {
            animation: hero-settle 1.8s cubic-bezier(.22, .61, .36, 1) both;
        }

        @keyframes hero-settle { from { transform: scale(1.07); } to { transform: scale(1); } }

        /* Legal documents (terms, privacy). Styles the built-in text and
           whatever the admin writes in the rich text editor alike. */
        .legal-prose { color: #374151; font-size: 1rem; line-height: 1.75; }
        .legal-prose > * + * { margin-top: 1rem; }
        .legal-prose h1, .legal-prose h2, .legal-prose h3, .legal-prose h4 {
            font-family: 'Outfit', Inter, sans-serif;
            color: #111827;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1.3;
            margin-top: 2rem;
        }
        .legal-prose h1, .legal-prose h2 { font-size: 1.5rem; }
        .legal-prose h3, .legal-prose h4 { font-size: 1.2rem; }
        .legal-prose > :first-child { margin-top: 0; }
        .legal-prose strong { color: #111827; }
        .legal-prose ul, .legal-prose ol { padding-left: 1.4rem; }
        .legal-prose ul { list-style: disc; }
        .legal-prose ol { list-style: decimal; }
        .legal-prose li + li { margin-top: .5rem; }
        .legal-prose li::marker { color: #a16207; }
        .legal-prose a { color: #854d0e; font-weight: 500; text-decoration: underline; text-underline-offset: 3px; }
        .legal-prose a:hover { color: #713f12; }

        /* Reduced motion: everything arrives in place. Covers the block reveal
           and hero settle above, and as a catch-all cuts any remaining
           transition or animation (Alpine transitions, spinners, hovers) to a
           single instant step. */
        @media (prefers-reduced-motion: reduce) {
            .js [data-animate]:not(.is-in) { opacity: 1; }
            .js [data-animate].is-in,
            .hero-settle { animation: none; }

            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Preloader: three rolling dots. Plain CSS rather than a Tailwind
           keyframe so it paints before the CDN script has parsed its config. */
        .rtlm-dots {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .rtlm-dots span {
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            /* accent-600, the step every other accent fill uses. These dots
               are the only thing on a white overlay, where #a16207 is 4.9:1;
               the bright 400 would be 1.5:1 and vanish. */
            background-color: #a16207;
            /* The universal `* { transition: all .3s }` above would otherwise
               fight the keyframe on transform/opacity. */
            transition: none;
            animation: rtlm-dot-roll 1.4s ease-in-out infinite;
        }

        .rtlm-dots span:nth-child(2) {
            animation-delay: 0.16s;
        }

        .rtlm-dots span:nth-child(3) {
            animation-delay: 0.32s;
        }

        @keyframes rtlm-dot-roll {
            0%, 80%, 100% {
                transform: translateY(0) scale(0.75);
                opacity: 0.4;
            }

            40% {
                transform: translateY(-12px) scale(1);
                opacity: 1;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .rtlm-dots span {
                animation: none;
                opacity: 0.75;
                transform: none;
            }
        }

        /* Phones see a narrow portrait slice of the hero photo. The home view
           sets --hero-focus from the photo's phone_focus in config/homepage.php
           so the slice lands on the subject; wider screens stay centred. */
        @media (max-width: 639px) {
            .hero-photo {
                object-position: var(--hero-focus, 50% 50%);
            }
        }

    </style>
</head>

<body class="font-heading font-normal bg-gray-50" x-data="{ mobileMenuOpen: false, searchOpen: false }" x-cloak>
    <!-- iOS-Compatible Preloader -->
    <div id="preloader" class="fixed inset-0 bg-white z-[9999] flex items-center justify-center" style="-webkit-backdrop-filter: blur(5px); backdrop-filter: blur(5px);">
        {{-- Three rolling dots, no logo. The favicon was being blown up into a
             96px circle when it is only authored for 16-64px, so it rendered soft. --}}
        <div class="rtlm-dots" role="status" aria-label="Loading">
            <span></span><span></span><span></span>
        </div>
    </div>

    {{-- The home hero renders the nav inside itself; other pages get it here. --}}
    @hasSection('own_header')
    @else
    @include('includes.nav')
    @endif


        @yield('content')

        <!-- Footer -->
        {{-- Dark footer following the reference's shape: link columns, then a
             logo and copyright row beside a contact prompt, then a slim bottom
             bar. Near-black #0c0b0d, the base colour of the .panel-dark panels
             (the services carousel and the call to action just above), so the
             foot of every page reads as one dark block. Text is gray-300 /
             gray-400 on it (13:1 and 7:1), links brighten to accent-300, and the
             rules are white at 10%. Every link points at a route that actually exists on this app;
             there are no social columns in settings, so no social icons rather
             than dead placeholder links. Lives in the base layout, so this is
             the footer for every public page. --}}
        {{-- pb clears the fixed language switcher, which floats 26px off the
             bottom-left at 42px tall and otherwise sits on top of the "Terms of
             use" link, on every page. --}}
        <footer class="bg-[#0c0b0d] text-gray-300 pt-12 pb-24 sm:pt-20 lg:pt-[115px]">
            <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-2 gap-x-6 gap-y-8 sm:gap-y-10 sm:grid-cols-4">
                    @foreach ([
                        'Company' => [
                            ['About us', '/about'],
                            ['Contact', '/contact'],
                            ['FAQ', '/faq'],
                        ],
                        'Services' => [
                            ['Air cargo', '/services#air'],
                            ['Ocean cargo', '/services#ocean'],
                            ['Road transport', '/services#road'],
                            ['Rail transport', '/services#rail'],
                        ],
                        'Shipping' => [
                            ['Track shipment', '/order'],
                            ['Get a quote', '/request-quote'],
                        ],
                        'Legal' => [
                            ['Terms of service', '/terms'],
                            ['Privacy policy', '/privacy'],
                        ],
                    ] as $group => $links)
                        <div>
                            <h4 class="font-heading text-base sm:text-lg font-semibold text-white">{{ $group }}</h4>
                            <ul class="mt-3 space-y-2 sm:mt-5 sm:space-y-3">
                                @foreach ($links as [$label, $path])
                                    <li>
                                        <a href="{{ url($path) }}" class="text-[15px] sm:text-base text-gray-300 transition hover:text-accent-300">{{ $label }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 flex flex-col gap-10 border-t border-white/10 pt-8 sm:mt-16 sm:pt-12 lg:mt-24 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4">
                            {{-- Light wordmark: this footer is near-black, so the
                                 standard navy-on-white mark would vanish. An
                                 uploaded logo is used as it is. --}}
                            <img src="{{ $settings->logo ? asset('storage/app/public/'.$settings->logo) : $hp->logo('logo-light.svg') }}"
                                 alt="{{ $settings->site_name }}" class="h-11 sm:h-14 w-auto" loading="lazy">

                            {{-- Phones: the Contact button sits beside the logo
                                 instead of under its own heading. --}}
                            <a href="{{ url('/contact') }}"
                               class="group inline-flex shrink-0 items-stretch gap-1.5 h-[40px] text-sm font-bold text-primary-900 sm:hidden">
                                <span class="flex items-center rounded-lg bg-accent-400 px-3.5 transition group-hover:bg-accent-300">Contact us</span>
                                <span class="flex w-[40px] shrink-0 items-center justify-center rounded-lg bg-accent-400 transition group-hover:bg-accent-300">
                                    <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                                </span>
                            </a>
                        </div>
                        <p class="mt-3 text-xs sm:mt-4 sm:text-sm text-gray-400">
                            Copyright &copy; <span class="font-semibold text-gray-200">{{ $settings->site_name }}</span> {{ date('Y') }} | All rights reserved
                        </p>
                    </div>

                    <div class="hidden sm:block lg:text-right">
                        <p class="font-heading text-3xl font-light tracking-[-0.03em] text-white">Ready to ship smarter?</p>

                        {{-- Same two-block button as the nav and CTA --}}
                        <a href="{{ url('/contact') }}"
                           class="group mt-5 inline-flex items-stretch gap-1.5 h-[42px] text-sm font-bold text-primary-900">
                            <span class="flex items-center rounded-lg bg-accent-400 px-4 transition group-hover:bg-accent-300">Contact us</span>
                            <span class="flex w-[42px] shrink-0 items-center justify-center rounded-lg bg-accent-400 transition group-hover:bg-accent-300">
                                <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-0.5"></i>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="mt-8 flex flex-col items-center gap-3 border-t border-white/10 py-5 text-sm text-gray-400 sm:mt-12 sm:gap-4 sm:py-7 sm:flex-row sm:justify-between">
                    <div class="hidden sm:flex items-center gap-6">
                        <a href="{{ url('/terms') }}" class="transition hover:text-accent-300">Terms of use</a>
                        <a href="{{ url('/privacy') }}" class="transition hover:text-accent-300">Privacy</a>
                    </div>

                    <a href="mailto:{{ $settings->contact_email }}" class="transition hover:text-accent-300">{{ $settings->contact_email }}</a>

                    @if ($settings->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp) }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 transition hover:text-accent-300">
                            <i class="fab fa-whatsapp text-base"></i>{{ $settings->whatsapp }}
                        </a>
                    @else
                        {{-- Keeps the three-cell layout balanced when no number is set --}}
                        <span aria-hidden="true"></span>
                    @endif
                </div>
            </div>
        </footer>

        <!-- WhatsApp Float Button -->


    <!-- Core Scripts -->
    <!-- Alpine.js with iOS compatibility fixes -->
    <script>
        // Fix for iOS Safari issues with Alpine.js
        document.addEventListener('DOMContentLoaded', function() {
            // Force repaint to help with iOS rendering
            document.body.style.display = 'none';
            document.body.offsetHeight; // Trigger reflow
            document.body.style.display = '';
        });
    </script>
    <script>
        // Enhanced preloader functionality for iOS compatibility
        document.addEventListener('DOMContentLoaded', function() {
            // Set a timeout as a fallback in case the load event doesn't fire properly on iOS
            const fallbackTimeout = setTimeout(hidePreloader, 3000); // 3 second fallback

            function hidePreloader() {
                const preloader = document.getElementById('preloader');
                if (preloader) {
                    // Add transition styles programmatically
                    preloader.style.transition = 'opacity 0.5s ease';
                    preloader.style.opacity = '0';

                    // Ensure the preloader is actually hidden
                    setTimeout(() => {
                        preloader.style.display = 'none';
                    }, 500);
                }
                // Clear the fallback timeout if the load event fired properly
                clearTimeout(fallbackTimeout);
            }

            // Try to detect when the page is fully loaded
            window.addEventListener('load', hidePreloader);

            // Set the current year for copyright
            const yearElement = document.getElementById('currentYear');
            if (yearElement) {
                yearElement.textContent = new Date().getFullYear();
            }
        });

        // Google Translate initialization - with iOS compatibility fixes

    </script>

<div class="gtranslate_wrapper"></div>
<script>
    window.gtranslateSettings = {
        default_language: "en",
        alt_flags:{"en":"usa"},
        wrapper_selector: ".gtranslate_wrapper",
        flag_style: "3d",
    };
</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>


    <!-- Custom Scripts -->
    @yield('scripts')

    {{-- Live chat and messaging widgets. Kept inside <body>: this include used
         to sit after </html>, which is invalid markup. --}}
    @include('layouts.livechat')
</body>
</html>
