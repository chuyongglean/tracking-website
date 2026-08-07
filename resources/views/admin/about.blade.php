@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner rt-page">

                <x-danger-alert />
                <x-success-alert />

                <!-- Hero -->
                <section class="rt-hero">
                    <p class="rt-eyebrow">Roddy Technologies</p>
                    <h1 class="rt-hero-title">Scripts built properly.<br>Supported for life.</h1>
                    <p class="rt-hero-sub">
                        Custom Laravel development, professional installation and ongoing support
                        for businesses worldwide
                    </p>

                    <div class="rt-actions">
                        <a href="https://discord.gg/nppG3GAt9v" target="_blank" rel="noopener" class="rt-btn rt-btn-light">
                            <i class="fab fa-discord"></i> Get support
                        </a>
                        <a href="https://roddytechnologies.com" target="_blank" rel="noopener" class="rt-btn rt-btn-ghost">
                            Visit website <i class="fas fa-arrow-right rt-btn-arrow"></i>
                        </a>
                    </div>
                </section>

                <!-- What we do -->
                <section class="rt-section">
                    <h2 class="rt-h2">What we do</h2>

                    <div class="rt-grid rt-grid-4">
                        @foreach ([
                            ['icon' => 'fa-code',        'title' => 'Custom development', 'body' => 'Laravel applications built around how your business actually works'],
                            ['icon' => 'fa-server',      'title' => 'Installation',       'body' => 'Setup, database, SSL and server configuration handled end to end'],
                            ['icon' => 'fa-life-ring',   'title' => 'Lifetime support',   'body' => 'Fixes, security patches and updates for as long as you run it'],
                            ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Customization', 'body' => 'Branding, UI and interface work that makes the product yours'],
                        ] as $card)
                            <article class="rt-card">
                                <span class="rt-icon"><i class="fas {{ $card['icon'] }}"></i></span>
                                <h3 class="rt-card-title">{{ $card['title'] }}</h3>
                                <p class="rt-card-body">{{ $card['body'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <!-- Detail -->
                <section class="rt-section">
                    <div class="rt-grid rt-grid-2">
                        <article class="rt-panel">
                            <h3 class="rt-panel-title">Custom Laravel development</h3>
                            <p class="rt-panel-body">
                                Need a feature that does not exist yet, or a script built from scratch?
                                We modify existing systems and build new ones
                            </p>
                            <ul class="rt-list">
                                <li>Courier and shipment tracking software</li>
                                <li>Online banking systems</li>
                                <li>Investment and trading platforms</li>
                                <li>Custom feature integration</li>
                            </ul>
                        </article>

                        <article class="rt-panel">
                            <h3 class="rt-panel-title">Installation and setup</h3>
                            <p class="rt-panel-body">
                                Not comfortable with servers? We handle the whole install so you can
                                start using the product the same day
                            </p>
                            <ul class="rt-list">
                                <li>Quick and secure setup</li>
                                <li>Database configuration</li>
                                <li>SSL certificate setup</li>
                                <li>Bug fixes and optimisation</li>
                            </ul>
                        </article>

                        <article class="rt-panel">
                            <h3 class="rt-panel-title">Lifetime support and updates</h3>
                            <p class="rt-panel-body">
                                Every script stays secure, fast and compatible with current versions
                                of PHP and Laravel
                            </p>
                            <ul class="rt-list">
                                <li>Technical support for minor issues</li>
                                <li>Bug fixes and performance work</li>
                                <li>Security and feature updates</li>
                                <li>Expert guidance and consultation</li>
                            </ul>
                        </article>

                        <article class="rt-panel">
                            <h3 class="rt-panel-title">Branding and design</h3>
                            <p class="rt-panel-body">
                                Interface and identity work so the product looks like it belongs
                                to your company, not a template
                            </p>
                            <ul class="rt-list">
                                <li>Custom logo and branding</li>
                                <li>UI and UX enhancements</li>
                                <li>Mobile and SEO optimisation</li>
                                <li>Modern responsive design</li>
                            </ul>
                        </article>
                    </div>
                </section>

                <!-- Contact -->
                <section class="rt-contact">
                    <h2 class="rt-contact-title">Ready to get started?</h2>
                    <p class="rt-contact-sub">Reach us on any of these for a quote or a consultation</p>

                    <div class="rt-grid rt-grid-3">
                        <a href="https://discord.gg/nppG3GAt9v" target="_blank" rel="noopener" class="rt-tile">
                            <span class="rt-tile-icon"><i class="fab fa-discord"></i></span>
                            <span class="rt-tile-label">Discord</span>
                            <span class="rt-tile-value">Join the server</span>
                        </a>

                        <a href="https://roddytechnologies.com" target="_blank" rel="noopener" class="rt-tile">
                            <span class="rt-tile-icon"><i class="fas fa-globe"></i></span>
                            <span class="rt-tile-label">Website</span>
                            <span class="rt-tile-value">roddytechnologies.com</span>
                        </a>

                        <a href="tel:+19402386229" class="rt-tile">
                            <span class="rt-tile-icon"><i class="fas fa-phone"></i></span>
                            <span class="rt-tile-label">Phone</span>
                            <span class="rt-tile-value">+1 940 238 6229</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <style>
        /* Scoped to this page with the .rt- prefix so it cannot affect the
           rest of the admin theme. */
        .rt-page {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Segoe UI', Inter, Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            color: #1d1d1f;
        }

        .rt-page .rt-section { margin: 88px 0; }

        /* Hero ---------------------------------------------------------- */
        .rt-page .rt-hero {
            background: linear-gradient(160deg, #0b3aa8 0%, #1d4ed8 45%, #2563eb 100%);
            border-radius: 28px;
            padding: 96px 32px 104px;
            text-align: center;
            color: #fff;
        }

        .rt-page .rt-eyebrow {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: .04em;
            color: rgba(255, 255, 255, .72);
            margin: 0 0 14px;
        }

        .rt-page .rt-hero-title {
            font-size: clamp(34px, 5vw, 62px);
            font-weight: 700;
            letter-spacing: -.025em;
            line-height: 1.06;
            margin: 0 0 22px;
            color: #fff;
        }

        .rt-page .rt-hero-sub {
            font-size: clamp(17px, 1.6vw, 21px);
            line-height: 1.5;
            color: rgba(255, 255, 255, .8);
            max-width: 620px;
            margin: 0 auto 36px;
        }

        .rt-page .rt-actions {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .rt-page .rt-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border-radius: 980px;
            padding: 13px 28px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: transform .25s ease, background-color .25s ease, opacity .25s ease;
        }

        .rt-page .rt-btn:hover { transform: translateY(-1px); text-decoration: none; }

        .rt-page .rt-btn-light { background: #fff; color: #0b3aa8; }
        .rt-page .rt-btn-light:hover { background: #f2f4ff; color: #0b3aa8; }

        .rt-page .rt-btn-ghost {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .55);
        }
        .rt-page .rt-btn-ghost:hover { background: rgba(255, 255, 255, .12); color: #fff; }
        .rt-page .rt-btn-arrow { font-size: 12px; }

        /* Headings ------------------------------------------------------ */
        .rt-page .rt-h2 {
            font-size: clamp(26px, 3vw, 40px);
            font-weight: 700;
            letter-spacing: -.02em;
            text-align: center;
            margin: 0 0 44px;
            color: #1d1d1f;
        }

        /* Grids --------------------------------------------------------- */
        .rt-page .rt-grid { display: grid; gap: 20px; }
        .rt-page .rt-grid-4 { grid-template-columns: repeat(4, 1fr); }
        .rt-page .rt-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .rt-page .rt-grid-2 { grid-template-columns: repeat(2, 1fr); }

        @media (max-width: 1100px) {
            .rt-page .rt-grid-4 { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 760px) {
            .rt-page .rt-grid-4,
            .rt-page .rt-grid-3,
            .rt-page .rt-grid-2 { grid-template-columns: 1fr; }
            .rt-page .rt-hero { padding: 64px 22px 72px; border-radius: 22px; }
            .rt-page .rt-section { margin: 60px 0; }
        }

        /* Cards --------------------------------------------------------- */
        .rt-page .rt-card {
            background: #f5f5f7;
            border-radius: 20px;
            padding: 32px 26px;
            text-align: center;
        }

        .rt-page .rt-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #fff;
            color: #1d4ed8;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .rt-page .rt-card-title {
            font-size: 19px;
            font-weight: 600;
            letter-spacing: -.01em;
            margin: 0 0 8px;
            color: #1d1d1f;
        }

        .rt-page .rt-card-body {
            font-size: 15px;
            line-height: 1.5;
            color: #6e6e73;
            margin: 0;
        }

        /* Panels -------------------------------------------------------- */
        .rt-page .rt-panel {
            background: #fff;
            border: 1px solid #e8e8ed;
            border-radius: 20px;
            padding: 34px 32px;
        }

        .rt-page .rt-panel-title {
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -.015em;
            margin: 0 0 12px;
            color: #1d1d1f;
        }

        .rt-page .rt-panel-body {
            font-size: 16px;
            line-height: 1.55;
            color: #6e6e73;
            margin: 0 0 22px;
        }

        .rt-page .rt-list { list-style: none; padding: 0; margin: 0; }

        .rt-page .rt-list li {
            position: relative;
            padding: 11px 0 11px 26px;
            font-size: 15px;
            color: #1d1d1f;
            border-top: 1px solid #f0f0f2;
        }

        .rt-page .rt-list li:first-child { border-top: 0; }

        .rt-page .rt-list li::before {
            content: '';
            position: absolute;
            left: 4px;
            top: 50%;
            width: 6px;
            height: 6px;
            margin-top: -3px;
            border-radius: 50%;
            background: #1d4ed8;
        }

        /* Contact ------------------------------------------------------- */
        .rt-page .rt-contact {
            background: #f5f5f7;
            border-radius: 28px;
            padding: 76px 32px 84px;
            text-align: center;
            margin-bottom: 24px;
        }

        .rt-page .rt-contact-title {
            font-size: clamp(26px, 3vw, 40px);
            font-weight: 700;
            letter-spacing: -.02em;
            margin: 0 0 10px;
            color: #1d1d1f;
        }

        .rt-page .rt-contact-sub {
            font-size: 17px;
            color: #6e6e73;
            margin: 0 auto 42px;
            max-width: 520px;
        }

        .rt-page .rt-tile {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            background: #fff;
            border-radius: 18px;
            padding: 30px 20px;
            text-decoration: none;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .rt-page .rt-tile:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            text-decoration: none;
        }

        .rt-page .rt-tile-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #eef2ff;
            color: #1d4ed8;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .rt-page .rt-tile-label {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .03em;
            text-transform: uppercase;
            color: #6e6e73;
        }

        .rt-page .rt-tile-value {
            font-size: 17px;
            font-weight: 600;
            color: #1d4ed8;
        }
    </style>
@endsection
