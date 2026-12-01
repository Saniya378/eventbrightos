<?php

namespace App\Support;

class EventData
{
    public static function trustItems(): array
    {
        return [
            ['icon' => 'bi-stars', 'label' => 'Custom-tailored event concepts & decor'],
            ['icon' => 'bi-check2-circle', 'label' => 'Thoughtful planning'],
            ['icon' => 'bi-shield-check', 'label' => 'Seamless execution'],
            ['icon' => 'bi-heart', 'label' => 'Lasting impressions'],
        ];
    }

    public static function services(): array
    {
        return [
            [
                'slug' => 'stage-corporate-conferences',
                'category' => 'Corporate & Stage',
                'title' => 'Stage & Corporate Conferences',
                'description' => 'Executive summits, brand launches, and multi-day conferences designed for clarity, flow, and audience engagement.',
                'lead' => 'Structured, high-impact corporate gatherings where brand identity, speaker production, and guest hospitality align seamlessly.',
                'overview' => 'From executive leadership summits to product unveilings, we manage venue sourcing, stage aesthetics, audiovisual coordination, and attendee flow so your team can focus on delivering its message.',
                'image' => 'images/service-conference.jpg',
                'deliverables' => [
                    'Venue scouting, floorplan layout, and capacity optimization',
                    'Stage design, lighting direction, and AV production coordination',
                    'Run-of-show scripting and speaker cue management',
                    'Registration desk flow, VIP hospitality, and catering oversight',
                ],
                'ideal_for' => ['Leadership Summits', 'Product Launches', 'Annual Conferences', 'Executive Retreats'],
            ],
            [
                'slug' => 'weddings-gala-celebrations',
                'category' => 'Weddings & Galas',
                'title' => 'Weddings & Gala Celebrations',
                'description' => 'Timeless celebrations and black-tie galas curated with bespoke florals, lighting, and attentive guest hospitality.',
                'lead' => 'Warm, deeply personal celebrations crafted around your story, aesthetic sensibility, and the guests you love.',
                'overview' => 'Whether an intimate estate wedding or a black-tie fundraising gala, we translate your moodboard into a cohesive environment—balancing floral artistry, table styling, and calm timeline orchestration.',
                'image' => 'images/service-gala.jpg',
                'deliverables' => [
                    'Custom concept boards, color palette, and floral direction',
                    'Trusted vendor curation, contract review, and scheduling',
                    'Tablescape styling, custom stationery, and lighting ambiance',
                    'Full wedding-day or gala-night direction from setup to final toast',
                ],
                'ideal_for' => ['Estate Weddings', 'Black-Tie Galas', 'Charity Benefits', 'Formal Receptions'],
            ],
            [
                'slug' => 'private-social-soirees',
                'category' => 'Private Celebrations',
                'title' => 'Private & Social Soirées',
                'description' => 'Intimate milestone dinners, anniversaries, and garden receptions crafted around warmth, conversation, and taste.',
                'lead' => 'Thoughtfully scaled social gatherings designed for effortless hosting and unhurried connection.',
                'overview' => 'Celebrate life’s milestones without the stress of logistics. We design intimate dining environments, coordinate bespoke culinary and musical pairings, and oversee every detail behind the scenes.',
                'image' => 'images/service-soiree.jpg',
                'deliverables' => [
                    'Tailored tablescapes, linen selection, and ambient candlelight',
                    'Menu pairing coordination with private chefs or caterers',
                    'Curated live music, acoustic ensembles, or entertainment',
                    'Discreet on-site hosting support and guest comfort management',
                ],
                'ideal_for' => ['Milestone Birthdays', 'Anniversary Dinners', 'Garden Receptions', 'Private Dinners'],
            ],
        ];
    }

    public static function findService(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    public static function portfolioItems(): array
    {
        return [
            [
                'slug' => 'a-gathering-with-purpose',
                'category' => 'Corporate',
                'title' => 'A gathering with purpose',
                'subtitle' => 'Annual Leadership Summit & Awards Dinner',
                'image' => 'images/portfolio-summit.jpg',
                'format' => 'Multi-Session Summit & Evening Reception',
                'focus' => 'Spatial Flow, Stage Direction & Executive Hospitality',
                'summary' => 'Designed to transition smoothly from daytime keynote sessions into an atmospheric evening awards dinner, balancing crisp corporate branding with warm hospitality.',
                'highlights' => [
                    'Cohesive daytime-to-evening room transformation',
                    'Custom stage backdrop and synchronized lighting cues',
                    'Dedicated VIP lounge and seamless guest check-in',
                ],
                'gallery' => ['images/portfolio-summit.jpg', 'images/service-conference.jpg', 'images/about-ballroom.jpg'],
            ],
            [
                'slug' => 'an-evening-to-remember',
                'category' => 'Private Dining',
                'title' => 'An evening to remember',
                'subtitle' => 'Candlelit Estate Reception & Floral Design',
                'image' => 'images/portfolio-dinner.jpg',
                'format' => 'Intimate Seated Dinner & Garden Cocktail Hour',
                'focus' => 'Bespoke Florals, Tablescape Styling & Ambient Lighting',
                'summary' => 'An intimate celebration centered around long banquet tables, layered floral runners, and warm candlelight to encourage unhurried conversation.',
                'highlights' => [
                    'Seasonal floral arrangements in champagne and ivory tones',
                    'Custom-printed menus and linen place settings',
                    'Acoustic string accompaniment from cocktail hour through dessert',
                ],
                'gallery' => ['images/portfolio-dinner.jpg', 'images/hero-event.jpg', 'images/service-soiree.jpg'],
            ],
            [
                'slug' => 'celebration-in-the-spotlight',
                'category' => 'Gala & Stage',
                'title' => 'Celebration in the spotlight',
                'subtitle' => 'Live Concert & Cultural Gala Production',
                'image' => 'images/portfolio-spotlight.jpg',
                'format' => 'Full-Scale Gala & Live Stage Production',
                'focus' => 'Show Calling, Lighting Architecture & Guest Experience',
                'summary' => 'A high-energy cultural gala combining dramatic stage lighting, curated performances, and attentive front-of-house hospitality.',
                'highlights' => [
                    'Dynamic stage lighting tailored to each performance',
                    'Synchronized backstage artist and production schedule',
                    'Refined reception lounge for sponsors and honorees',
                ],
                'gallery' => ['images/portfolio-spotlight.jpg', 'images/service-gala.jpg', 'images/about-ballroom.jpg'],
            ],
        ];
    }

    public static function findPortfolioItem(string $slug): ?array
    {
        foreach (self::portfolioItems() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function features(): array
    {
        return [
            [
                'icon' => 'bi-palette2',
                'title' => 'Curated Artistry & Design',
                'description' => 'Tailored moodboards, bespoke florals, and cohesive spatial styling that reflect your story.',
            ],
            [
                'icon' => 'bi-calendar2-check',
                'title' => 'Seamless Coordination',
                'description' => 'A single dedicated team managing timelines, vetted vendors, and on-site logistics.',
            ],
            [
                'icon' => 'bi-journal-check',
                'title' => 'Transparent Budgeting',
                'description' => 'Clear proposals, structured milestones, and honest pricing with zero hidden surprises.',
            ],
            [
                'icon' => 'bi-gem',
                'title' => 'Memorable Hospitality',
                'description' => 'Every guest touchpoint thoughtfully orchestrated for comfort, warmth, and delight.',
            ],
        ];
    }

    public static function testimonials(): array
    {
        // Placeholder client stories — replace with verified client quotes when available.
        return [
            [
                'quote' => 'The thoughtful details made our celebration feel deeply personal and completely effortless from start to finish.',
                'author' => 'Client Testimonial Placeholder',
                'event' => 'Estate Wedding',
            ],
            [
                'quote' => 'From early planning to the final encore, every cue ran on time and our guests are still talking about the atmosphere.',
                'author' => 'Client Testimonial Placeholder',
                'event' => 'Corporate Summit',
            ],
            [
                'quote' => 'A welcoming atmosphere and an event that truly brought our community together with grace and polish.',
                'author' => 'Client Testimonial Placeholder',
                'event' => 'Charity Gala',
            ],
        ];
    }

    public static function galleryItems(): array
    {
        return [
            ['image' => 'images/hero-event.jpg', 'category' => 'weddings', 'label' => 'Floral Reception Tablescape', 'tag' => 'Weddings'],
            ['image' => 'images/about-ballroom.jpg', 'category' => 'galas', 'label' => 'Grand Ballroom Banquet Setup', 'tag' => 'Galas'],
            ['image' => 'images/service-conference.jpg', 'category' => 'corporate', 'label' => 'Executive Conference Hall', 'tag' => 'Corporate'],
            ['image' => 'images/portfolio-dinner.jpg', 'category' => 'private', 'label' => 'Candlelit Private Dining', 'tag' => 'Private Dining'],
            ['image' => 'images/service-gala.jpg', 'category' => 'weddings', 'label' => 'Estate Reception & Florals', 'tag' => 'Weddings'],
            ['image' => 'images/portfolio-summit.jpg', 'category' => 'corporate', 'label' => 'Leadership Summit Stage', 'tag' => 'Corporate'],
            ['image' => 'images/portfolio-spotlight.jpg', 'category' => 'galas', 'label' => 'Live Gala Stage Production', 'tag' => 'Galas'],
            ['image' => 'images/service-soiree.jpg', 'category' => 'private', 'label' => 'Evening Soirée Table Styling', 'tag' => 'Private Dining'],
        ];
    }

    public static function packages(): array
    {
        return [
            [
                'name' => 'Essential Coordination',
                'eyebrow' => 'MONTH-OF & DAY-OF DIRECTION',
                'pricing_label' => 'Custom Quote',
                'summary' => 'Ideal for hosts who have secured their core vendors and want a dedicated team to step in, finalize timelines, and run the event day seamlessly.',
                'featured' => false,
                'inclusions' => [
                    'Pre-event planning handover & venue walkthrough',
                    'Master production timeline & vendor cue sheet',
                    'Vendor confirmation & load-in coordination',
                    'Full on-site event direction from setup to close',
                ],
            ],
            [
                'name' => 'Full-Service Planning & Design',
                'eyebrow' => 'END-TO-END CURATION',
                'pricing_label' => 'Tailored Proposal',
                'summary' => 'Our signature partnership covering creative direction, venue and vendor sourcing, budget stewardship, and complete on-site production.',
                'featured' => true,
                'inclusions' => [
                    'Bespoke visual moodboard, palette & spatial styling',
                    'Venue scouting & vetted vendor team curation',
                    'Structured budget tracking & milestone management',
                    'Guest hospitality flow, seating & run-of-show direction',
                    'Dedicated lead planner & on-site coordination team',
                ],
            ],
            [
                'name' => 'Bespoke Production',
                'eyebrow' => 'CORPORATE SUMMITS & LARGE GALAS',
                'pricing_label' => 'Inquire for Proposal',
                'summary' => 'Designed for multi-session conferences, brand activations, and large-scale galas requiring stage production, AV direction, and multi-team logistics.',
                'featured' => false,
                'inclusions' => [
                    'Custom stage architecture & AV production oversight',
                    'Speaker, talent & VIP hospitality management',
                    'Multi-room floorplans & registration flow design',
                    'Full technical rehearsal & show-calling team',
                ],
            ],
        ];
    }
}
