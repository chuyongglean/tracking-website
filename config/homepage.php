<?php

/*
|--------------------------------------------------------------------------
| Home page content registry
|--------------------------------------------------------------------------
|
| Every editable piece of the home page is declared here once. The page reads
| it through App\Support\HomepageContent ($hp in the views) and the admin
| screen at Settings > Front page management renders its form straight off the
| same list, so making a new field editable is one entry here rather than an
| edit in two places.
|
| A field's 'default' is the copy the page shipped with. Nothing is written to
| the database until an admin actually changes something: an untouched site
| renders these defaults, and Reset deletes the override to come back to them.
|
| Types:
|   text     single line
|   textarea multi line; rendered with its line breaks preserved
|   image    upload; 'default' is the bundled file's path with no extension,
|            'sources' the better formats offered ahead of it, 'ext' the
|            extension of the fallback the <img> itself carries
|
*/

return [

    // Uploads land here under the public disk (storage/app/public), which the
    // root .htaccess deliberately leaves fetchable.
    'upload_path' => 'homepage',

    'sections' => [

        'hero' => [
            'label' => 'Hero',
            'note'  => 'The full width photograph at the top of the page and the tracking form over it.',
            'fields' => [
                'hero.image' => [
                    'type'    => 'image',
                    'label'   => 'Hero photograph',
                    'hint'    => 'Landscape, about 1720x915. Shown full bleed, so keep the subject clear of the bottom left where the headline sits.',
                    // Pexels 16229885 (see IMAGE-SOURCES.md): a container ship
                    // loading under cranes at night, from above. 1920x1022, dark
                    // enough at the bottom left for the white headline, and no
                    // terminal or carrier name legible anywhere in it.
                    'default' => 'temp/custom/images/hero/motion-2',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A container ship being loaded under cranes at night, seen from above',
                    // On a phone the portrait frame keeps a narrow slice; the
                    // ship's loading cranes sit just left of centre. Bundled
                    // photo only: an uploaded replacement is centred as usual.
                    'phone_focus' => '45% 50%',
                ],
                'hero.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Headline',
                    'hint'    => 'Press Enter for a line break. The gold words below are added to the end of the last line.',
                    'default' => "Ready to see where\nyour cargo is",
                ],
                'hero.heading_highlight' => [
                    'type'    => 'text',
                    'label'   => 'Headline words in gold',
                    'default' => 'right now?',
                ],
                'hero.placeholder' => [
                    'type'    => 'text',
                    'label'   => 'Tracking box placeholder',
                    'default' => 'Enter your tracking number',
                ],
                'hero.button' => [
                    'type'    => 'text',
                    'label'   => 'Tracking button',
                    'default' => 'Track it',
                ],
                'hero.bullet_1' => [
                    'type'    => 'text',
                    'label'   => 'Tick 1',
                    'default' => 'No account needed',
                ],
                'hero.bullet_2' => [
                    'type'    => 'text',
                    'label'   => 'Tick 2',
                    'default' => 'Live map and timeline',
                ],
                'hero.bullet_3' => [
                    'type'    => 'text',
                    'label'   => 'Tick 3',
                    'default' => 'Email updates at every step',
                ],
                'hero.card_title' => [
                    'type'    => 'text',
                    'label'   => 'Glass card heading',
                    'hint'    => 'The panel at the bottom right of the hero. Desktop only.',
                    'default' => 'See how we move it',
                ],
                'hero.card_link' => [
                    'type'    => 'text',
                    'label'   => 'Glass card link',
                    'default' => 'Our services',
                ],
                'hero.card_image' => [
                    'type'    => 'image',
                    'label'   => 'Glass card thumbnail',
                    'hint'    => 'Roughly square. Shown at 197x160 behind the play button.',
                    'default' => 'temp/custom/images/slider/trucks',
                    'sources' => [],
                    'ext'     => 'jpg',
                    'alt'     => '',
                ],
            ],
        ],

        'stats' => [
            'label' => 'Stats',
            'note'  => 'The four counters that animate as the reader scrolls to them.',
            'fields' => [
                'stats.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Stats',
                ],
                'stats.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => "Tailored solutions for your\nbusiness requirements",
                ],
                'stats.1.icon' => [
                    'type'    => 'text',
                    'label'   => 'Counter 1 icon',
                    'hint'    => 'A Font Awesome 6 name, for example fa-truck-fast.',
                    'default' => 'fa-truck-fast',
                ],
                'stats.1.value' => [
                    'type'    => 'text',
                    'label'   => 'Counter 1 number',
                    'hint'    => 'Digits only, one decimal point allowed: 32, 2.8, 1245.',
                    'default' => '32',
                ],
                'stats.1.suffix' => [
                    'type'    => 'text',
                    'label'   => 'Counter 1 suffix',
                    'hint'    => 'Runs straight after the number, for example k or +. Leave empty for none.',
                    'default' => 'k',
                ],
                'stats.1.label' => [
                    'type'    => 'text',
                    'label'   => 'Counter 1 caption',
                    'default' => 'Deliveries',
                ],
                'stats.2.icon' => [
                    'type'    => 'text',
                    'label'   => 'Counter 2 icon',
                    'default' => 'fa-star',
                ],
                'stats.2.value' => [
                    'type'    => 'text',
                    'label'   => 'Counter 2 number',
                    'default' => '2.8',
                ],
                'stats.2.suffix' => [
                    'type'    => 'text',
                    'label'   => 'Counter 2 suffix',
                    'default' => 'k',
                ],
                'stats.2.label' => [
                    'type'    => 'text',
                    'label'   => 'Counter 2 caption',
                    'default' => 'Reviews',
                ],
                'stats.3.icon' => [
                    'type'    => 'text',
                    'label'   => 'Counter 3 icon',
                    'default' => 'fa-face-smile',
                ],
                'stats.3.value' => [
                    'type'    => 'text',
                    'label'   => 'Counter 3 number',
                    'default' => '1245',
                ],
                'stats.3.suffix' => [
                    'type'    => 'text',
                    'label'   => 'Counter 3 suffix',
                    'default' => '',
                ],
                'stats.3.label' => [
                    'type'    => 'text',
                    'label'   => 'Counter 3 caption',
                    'default' => 'Happy clients',
                ],
                'stats.4.icon' => [
                    'type'    => 'text',
                    'label'   => 'Counter 4 icon',
                    'default' => 'fa-globe',
                ],
                'stats.4.value' => [
                    'type'    => 'text',
                    'label'   => 'Counter 4 number',
                    'default' => '120',
                ],
                'stats.4.suffix' => [
                    'type'    => 'text',
                    'label'   => 'Counter 4 suffix',
                    'default' => '',
                ],
                'stats.4.label' => [
                    'type'    => 'text',
                    'label'   => 'Counter 4 caption',
                    'default' => 'Countries served',
                ],
            ],
        ],

        'why' => [
            'label' => 'Why choose us',
            'note'  => 'The three photograph cards that open on hover.',
            'fields' => [
                'why.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Why Choose Us',
                ],
                'why.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => 'All set for seamless transportation',
                ],
                'why.1.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 1 photograph',
                    'hint'    => 'Portrait, at least 600x800. The card crops it to fill.',
                    'default' => 'temp/custom/images/feature/freight-sea',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A loaded container ship at sea, seen from above',
                ],
                'why.1.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 1 heading',
                    'hint'    => 'The design holds this on one line, so a short phrase works best.',
                    'default' => 'Ocean freight in motion',
                ],
                'why.1.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 1 text',
                    'default' => 'Container shipping carries the bulk of what we move. We arrange space on major lanes, take care of the paperwork, and keep every container trackable from the port of loading through to the final door.',
                ],
                'why.2.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 2 photograph',
                    'default' => 'temp/custom/images/feature/freight-road',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'Two freight trucks on a highway',
                ],
                'why.2.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 2 heading',
                    'default' => 'Road freight, door to door',
                ],
                'why.2.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 2 text',
                    'default' => 'Once a container clears the port our road network takes over, from scheduled line hauls to the final mile, with the same tracking number following the shipment the whole way.',
                ],
                'why.3.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 3 photograph',
                    'default' => 'temp/custom/images/feature/freight-team',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A courier standing in the back of a van full of parcels',
                ],
                'why.3.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 3 heading',
                    'default' => 'The people behind every delivery',
                ],
                'why.3.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 3 text',
                    'default' => 'Planners, drivers and customs staff who know your account. One point of contact from booking through to proof of delivery, and a real person to talk to when plans change.',
                ],
            ],
        ],

        'transport' => [
            'label' => 'Transportation',
            'note'  => 'The arc, its two end chips and the worked example card. While the sample shipment exists, the card shows its tracking number and real steps. Delete it in Manage Shipments and the card shows a generic journey under the heading below, with no tracking number on the page.',
            'fields' => [
                'transport.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Transportation',
                ],
                'transport.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => 'From Us to Receiver',
                ],
                'transport.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Intro text',
                    'default' => 'Book it, hand it over, and follow it the whole way. One tracking number covers every leg, from the first pickup to the final signature.',
                ],
                'transport.from_label' => [
                    'type'    => 'text',
                    'label'   => 'Left chip',
                    'default' => 'From Us',
                ],
                'transport.from_value' => [
                    'type'    => 'text',
                    'label'   => 'Left chip caption',
                    'default' => 'USA, UK, AUS, GLOBAL',
                ],
                'transport.to_label' => [
                    'type'    => 'text',
                    'label'   => 'Right chip',
                    'default' => 'To Receiver',
                ],
                'transport.to_value' => [
                    'type'    => 'text',
                    'label'   => 'Right chip caption',
                    'hint'    => 'Used only when the sample shipment is missing; otherwise its destination shows here.',
                    'default' => 'Los Angeles',
                ],
                'transport.card_title' => [
                    'type'    => 'text',
                    'label'   => 'Example card heading',
                    'hint'    => 'Used only when the sample shipment is missing; otherwise the card is headed with its tracking number.',
                    'default' => 'How your shipment moves',
                ],
                'transport.image' => [
                    'type'    => 'image',
                    'label'   => 'Container artwork',
                    'hint'    => 'Sits over the yellow card with its cables running off the top edge. Needs a transparent background, so upload PNG or WebP rather than JPEG.',
                    'default' => 'temp/custom/images/feature/container-hoist',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'png',
                    'alt'     => 'A shipping container being hoisted by crane',
                ],
            ],
        ],

        'services' => [
            'label' => 'Services',
            'note'  => 'The dark panel whose cards drift continuously. A card with no photograph shows a "Photo to come" panel rather than a broken image.',
            'fields' => [
                'services.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Services',
                ],
                'services.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => 'Freight solutions for your business',
                ],
                'services.1.number' => [
                    'type'    => 'text',
                    'label'   => 'Card 1 number',
                    'hint'    => 'Shown at the top right of the card after a slash.',
                    'default' => '01',
                ],
                'services.1.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 1 name',
                    'default' => 'Air cargo',
                ],
                'services.1.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 1 photograph',
                    'hint'    => 'Portrait, 336x400 or larger.',
                    'default' => 'temp/custom/images/services/air',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'Freight being loaded through the nose of a cargo aircraft',
                ],
                'services.2.number' => [
                    'type'    => 'text',
                    'label'   => 'Card 2 number',
                    'default' => '02',
                ],
                'services.2.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 2 name',
                    'default' => 'Ocean cargo',
                ],
                'services.2.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 2 photograph',
                    'default' => 'temp/custom/images/services/ocean',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A container ship under way at sea',
                ],
                'services.3.number' => [
                    'type'    => 'text',
                    'label'   => 'Card 3 number',
                    'default' => '03',
                ],
                'services.3.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 3 name',
                    'default' => 'Container cargo',
                ],
                'services.3.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 3 photograph',
                    'default' => 'temp/custom/images/services/container',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'Stacked containers and cranes in a container yard',
                ],
                'services.4.number' => [
                    'type'    => 'text',
                    'label'   => 'Card 4 number',
                    'default' => '04',
                ],
                'services.4.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 4 name',
                    'default' => 'Rail transport',
                ],
                'services.4.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 4 photograph',
                    'default' => 'temp/custom/images/services/rail',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A locomotive hauling containers through the hills',
                ],
                'services.5.number' => [
                    'type'    => 'text',
                    'label'   => 'Card 5 number',
                    'default' => '05',
                ],
                'services.5.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 5 name',
                    'default' => 'Last mile delivery',
                ],
                'services.5.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 5 photograph',
                    'default' => 'temp/custom/images/services/lastmile',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A courier handing a parcel to a customer at her door',
                ],
            ],
        ],

        'specialist' => [
            'label' => 'Specialist shipments',
            'note'  => 'Three cards between the services panel and the testimonials. Empty a card heading to leave that card out.',
            'fields' => [
                'specialist.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Specialist shipping',
                ],
                'specialist.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'hint'    => 'Press Enter for a line break.',
                    'default' => "Cargo that needs more\nthan a standard label",
                ],
                'specialist.intro' => [
                    'type'    => 'textarea',
                    'label'   => 'Introduction',
                    'hint'    => 'One or two sentences under the heading. Leave empty to hide it.',
                    'default' => 'Some shipments need extra care, extra cover or extra muscle. Each one is handled by a team that does it every day, with the same tracking number following it from collection to delivery.',
                ],
                'specialist.cta' => [
                    'type'    => 'text',
                    'label'   => 'Link text on each card',
                    'hint'    => 'Every card links to the quote form.',
                    'default' => 'Get a quote',
                ],
                // Card photographs are 960x720 cuts of free Pexels licence
                // photos: 17206208 (Robert So), 9603490 (Ron Lach) and
                // 34277926 (Erik Mclean).
                'specialist.1.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 1 photograph',
                    'hint'    => 'Landscape 4:3, at least 960x720. The card crops it to fill.',
                    'default' => 'temp/custom/images/specialist/vehicles',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A car transporter truck parked in the evening sun',
                ],
                'specialist.1.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 1 heading',
                    'default' => 'Vehicles and parts',
                ],
                'specialist.1.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 1 text',
                    'default' => 'From a single brake disc to a complete car. Cars, vans and bikes travel strapped down on transporters, and heavy parts are crated or palletised with the right lifting gear at both ends.',
                ],
                'specialist.1.points' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 1 ticks',
                    'hint'    => 'One per line. Leave empty for none.',
                    'default' => "Cars, vans and motorcycles on transporters\nEngines, gearboxes, panels and wheels\nDoor to door or dealer to dealer",
                ],
                'specialist.2.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 2 photograph',
                    'hint'    => 'Landscape 4:3, at least 960x720. The card crops it to fill.',
                    'default' => 'temp/custom/images/specialist/fragile',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'An item being wrapped in kraft paper before it is boxed',
                ],
                'specialist.2.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 2 heading',
                    'default' => 'Fragile and high value',
                ],
                'specialist.2.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 2 text',
                    'default' => 'Artwork, instruments, glassware, electronics and anything else that cannot take a knock. Each piece is packed to suit it, travels with declared value cover, and is handled by people who know what is inside.',
                ],
                'specialist.2.points' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 2 ticks',
                    'hint'    => 'One per line. Leave empty for none.',
                    'default' => "Custom crates and foam fitted packing\nDeclared value cover on every piece\nSigned handover at both ends",
                ],
                'specialist.3.image' => [
                    'type'    => 'image',
                    'label'   => 'Card 3 photograph',
                    'hint'    => 'Landscape 4:3, at least 960x720. The card crops it to fill.',
                    'default' => 'temp/custom/images/specialist/pets',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'jpg',
                    'alt'     => 'A small dog travelling in a carrier bag',
                ],
                'specialist.3.title' => [
                    'type'    => 'text',
                    'label'   => 'Card 3 heading',
                    'default' => 'Pets and live animals',
                ],
                'specialist.3.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 3 text',
                    'default' => 'Moving a dog, a cat or another companion animal? We plan a pet friendly route, sort out a travel crate that suits their size, and keep you posted until they are home.',
                ],
                'specialist.3.points' => [
                    'type'    => 'textarea',
                    'label'   => 'Card 3 ticks',
                    'hint'    => 'One per line. Leave empty for none.',
                    'default' => "Airline approved travel crates\nHelp with health and import papers\nUpdates from collection to arrival",
                ],
            ],
        ],

        'testimonials' => [
            'label' => 'Testimonials and partners',
            'note'  => 'The quotes themselves live on the Testimonials tab of this page; what follows is the heading and the artwork around them.',
            'fields' => [
                'testimonials.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Testimonial',
                ],
                'testimonials.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => 'Customer testimonials for logistics services',
                ],
                'testimonials.map' => [
                    'type'    => 'image',
                    'label'   => 'World map',
                    'hint'    => 'Wide, transparent background. The customer portraits are pinned over it.',
                    'default' => 'temp/custom/images/testimonials/worldmap',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'png',
                    'alt'     => '',
                ],
                'partners.heading' => [
                    'type'    => 'text',
                    'label'   => 'Partner strip heading',
                    'default' => 'Partners of world leading companies',
                ],
                'partners.1.image' => [
                    'type'    => 'image',
                    'label'   => 'Partner 1 logo',
                    'hint'    => 'SVG or transparent PNG. Shown 44px tall in grey, so a single colour mark reads best.',
                    'default' => 'temp/custom/images/partners/fedex',
                    'sources' => [],
                    'ext'     => 'svg',
                    'alt'     => 'FedEx',
                ],
                'partners.2.image' => [
                    'type'    => 'image',
                    'label'   => 'Partner 2 logo',
                    'default' => 'temp/custom/images/partners/usps',
                    'sources' => [],
                    'ext'     => 'svg',
                    'alt'     => 'United States Postal Service',
                ],
                'partners.3.image' => [
                    'type'    => 'image',
                    'label'   => 'Partner 3 logo',
                    'default' => 'temp/custom/images/partners/tnt',
                    'sources' => [],
                    'ext'     => 'svg',
                    'alt'     => 'TNT',
                ],
                'partners.4.image' => [
                    'type'    => 'image',
                    'label'   => 'Partner 4 logo',
                    'default' => 'temp/custom/images/partners/bring',
                    'sources' => [],
                    'ext'     => 'svg',
                    'alt'     => 'Bring',
                ],
                'partners.5.image' => [
                    'type'    => 'image',
                    'label'   => 'Partner 5 logo',
                    'default' => 'temp/custom/images/partners/singapore-post',
                    'sources' => [],
                    'ext'     => 'svg',
                    'alt'     => 'Singapore Post',
                ],
            ],
        ],

        'faq' => [
            'label' => 'FAQ',
            'note'  => 'The questions come from the FAQ tab of this page; this is the heading above them.',
            'fields' => [
                'faq.eyebrow' => [
                    'type'    => 'text',
                    'label'   => 'Pill',
                    'default' => 'Faqs',
                ],
                'faq.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => "Questions?\nGlad you asked",
                ],
            ],
        ],

        'cta' => [
            'label' => 'Closing call to action',
            'fields' => [
                'cta.heading' => [
                    'type'    => 'textarea',
                    'label'   => 'Heading',
                    'default' => 'Ready to ship with confidence?',
                ],
                'cta.body' => [
                    'type'    => 'textarea',
                    'label'   => 'Text',
                    'default' => 'Tell us what you are shipping and we will come back with a quote, or drop a tracking number in and follow your cargo right now.',
                ],
                'cta.button_primary' => [
                    'type'    => 'text',
                    'label'   => 'Orange button',
                    'default' => 'Get a quote',
                ],
                'cta.button_secondary' => [
                    'type'    => 'text',
                    'label'   => 'Outlined button',
                    'default' => 'Track shipment',
                ],
                'cta.image' => [
                    'type'    => 'image',
                    'label'   => 'Container artwork',
                    'hint'    => 'Decorative, to the right of the dark panel. Needs a transparent background.',
                    'default' => 'temp/custom/images/feature/container-hoist',
                    'sources' => ['image/avif' => 'avif', 'image/webp' => 'webp'],
                    'ext'     => 'png',
                    'alt'     => '',
                ],
            ],
        ],
    ],
];
