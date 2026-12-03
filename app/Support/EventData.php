<?php

namespace App\Support;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Package;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Support\Facades\Schema;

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
        if (Schema::hasTable('services') && Service::exists()) {
            return Service::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (Service $service): array => [
                    'slug' => $service->slug,
                    'category' => $service->category,
                    'title' => $service->title,
                    'description' => $service->description,
                    'lead' => $service->lead ?? $service->description,
                    'overview' => $service->overview ?? $service->description,
                    'image' => $service->image,
                    'gallery' => !empty($service->gallery) ? $service->gallery : [$service->image],
                    'deliverables' => $service->deliverables ?? [],
                    'ideal_for' => $service->ideal_for ?? [],
                ])
                ->all();
        }

        return [
            [
                'slug' => 'mehndi-ceremony',
                'category' => 'Mehndi',
                'title' => 'Mehndi Ceremony',
                'description' => 'Vibrant Mehndi stage setups with marigold florals, traditional cushions, fairy lights, and lively seating.',
                'lead' => 'Colorful, festive Mehndi decor designed for music, dance, and warm family celebrations.',
                'overview' => 'From traditional yellow-and-green drapes and floral swings to coordinated guest seating and lighting, we craft an energetic Mehndi atmosphere tailored to your venue.',
                'image' => 'images/themes/mehndi-stage.jpg',
                'deliverables' => [
                    'Themed Mehndi stage backdrop, jhoola/seating & floral garlands',
                    'Colorful lounge cushions, drapes, and ambient fairy lighting',
                    'Sound system & dance floor coordination',
                    'On-site event setup and timeline management',
                ],
                'ideal_for' => ['Mehndi Night', 'Dholki', 'Family Sangeet'],
            ],
            [
                'slug' => 'mayoun-setup',
                'category' => 'Mayoun',
                'title' => 'Mayoun Setup',
                'description' => 'Intimate, sunlit Mayoun arrangements featuring fresh florals, yellow & ivory draping, and traditional accents.',
                'lead' => 'Warm, traditional Mayoun styling crafted for close-knit family rituals and daytime photography.',
                'overview' => 'We design serene and photogenic Mayoun spaces—whether in a home courtyard, lawn, or banquet hall—balancing floral freshness with comfortable seating.',
                'image' => 'images/themes/mayoun-setup.jpg',
                'deliverables' => [
                    'Custom Mayoun backdrop with marigold & jasmine accents',
                    'Low seating or cushioned sofa setup with coordinated throws',
                    'Courtyard/garden canopy and daytime shade arrangements',
                    'Full setup and post-ceremony wrap-up',
                ],
                'ideal_for' => ['Home Mayoun', 'Lawn Ceremony', 'Intimate Gathering'],
            ],
            [
                'slug' => 'nikkah-ceremony',
                'category' => 'Nikkah',
                'title' => 'Nikkah Ceremony',
                'description' => 'Graceful Nikkah setups with ivory & champagne florals, glass partition/archway, and serene seating.',
                'lead' => 'Refined, dignified Nikkah styling centered on purity, timeless elegance, and calm organization.',
                'overview' => 'Our Nikkah setups pair soft white and champagne floral arches with clean stage seating, curated acoustics, and thoughtful guest hospitality.',
                'image' => 'images/themes/nikkah-ceremony.jpg',
                'deliverables' => [
                    'Bespoke floral arch, ivory draping & Nikkah partition styling',
                    'Elegant white & gold sofa and guest seating layout',
                    'Clear audio setup for Nikkah recitation and announcements',
                    'Dedicated on-site coordination from arrival to prayers',
                ],
                'ideal_for' => ['Daytime Nikkah', 'Mosque/Lawn Nikkah', 'Nikkah & Lunch'],
            ],
            [
                'slug' => 'barat-reception',
                'category' => 'Barat',
                'title' => 'Barat Reception',
                'description' => 'Grand Barat stage architecture, red & gold floral styling, welcome entrance, and full banquet coordination.',
                'lead' => 'Statement-making Barat production designed for memorable entrances, formal dining, and seamless hospitality.',
                'overview' => 'We orchestrate large-scale Barat receptions with custom stage backdrops, grand walkways, dramatic lighting, and smooth catering & guest seating flow.',
                'image' => 'images/themes/barat-reception.jpg',
                'deliverables' => [
                    'Grand Barat stage design, floral pillars & statement chandelier accents',
                    'Decorated welcome walkway and Baraat reception staging',
                    'Banquet tables, chair covers, and synchronized lighting',
                    'Full floor management for dining and stage photography',
                ],
                'ideal_for' => ['Barat Reception', 'Grand Wedding', 'Banquet Hall'],
            ],
            [
                'slug' => 'walima-reception',
                'category' => 'Walima',
                'title' => 'Walima Reception',
                'description' => 'Sophisticated Walima styling in champagne gold, sage, and soft pastels with refined tablescapes.',
                'lead' => 'Understated luxury and warm hospitality for an unforgettable Walima reception.',
                'overview' => 'Our Walima concepts feature soft pastel florals, warm ambient lighting, and thoughtfully spaced dining tables so guests can celebrate comfortably.',
                'image' => 'images/themes/walima-reception.jpg',
                'deliverables' => [
                    'Pastel & champagne floral stage and sweetheart sofa styling',
                    'Curated dining tablescapes, centerpieces & ambient lighting',
                    'Guest welcome desk and VIP family seating coordination',
                    'End-to-end event timeline and vendor supervision',
                ],
                'ideal_for' => ['Walima Dinner', 'Outdoor Lawn Reception', 'Hotel Ballroom'],
            ],
            [
                'slug' => 'engagement-ceremony',
                'category' => 'Engagement',
                'title' => 'Engagement Ceremony',
                'description' => 'Romantic engagement backdrops, ring-ceremony floral rings, and stylish cocktail/dinner seating.',
                'lead' => 'Tailored engagement celebrations blending modern floral rings with intimate guest hospitality.',
                'overview' => 'Whether an indoor lounge gathering or an outdoor garden evening, we create a focal ring-ceremony stage and cohesive table styling.',
                'image' => 'images/hero-event.jpg',
                'deliverables' => [
                    'Circular floral arch or modern geometric engagement backdrop',
                    'Ring-ceremony pedestal, candles, and accent florals',
                    'Coordinated guest seating and refreshment station styling',
                    'On-site lighting and photography cue support',
                ],
                'ideal_for' => ['Engagement Party', 'Ring Ceremony', 'Family Dinner'],
            ],
            [
                'slug' => 'birthday-celebrations',
                'category' => 'Birthday',
                'title' => 'Birthday Celebrations',
                'description' => 'Custom-themed birthday setups with balloon garlands, dessert tables, backdrops, and entertainment.',
                'lead' => 'Joyful, custom-styled birthday parties for kids, teens, and milestone adult celebrations.',
                'overview' => 'From organic balloon installations and personalized name backdrops to dessert table styling and sound setup, we make every birthday effortless.',
                'image' => 'images/themes/birthday-celebration.jpg',
                'deliverables' => [
                    'Custom balloon arch, themed backdrop & personalized signage',
                    'Cake & dessert table styling with matching props',
                    'Guest seating, kids/family activity zone & music setup',
                    'Complete setup and post-party teardown',
                ],
                'ideal_for' => ['1st Birthday', 'Milestone Birthday', 'Surprise Party'],
            ],
            [
                'slug' => 'anniversary-celebrations',
                'category' => 'Anniversary',
                'title' => 'Anniversary Celebrations',
                'description' => 'Intimate candlelit anniversary dinners, floral table runners, and milestone celebration styling.',
                'lead' => 'Romantic, thoughtful anniversary setups honoring years of togetherness.',
                'overview' => 'We design warm, refined anniversary dinners and family renewals—combining candlelight, fresh florals, and personalized table touches.',
                'image' => 'images/portfolio-dinner.jpg',
                'deliverables' => [
                    'Candlelit dining tablescape with bespoke floral runners',
                    'Intimate photo backdrop and custom milestone signage',
                    'Ambient acoustic sound and warm lighting direction',
                    'Discreet on-site hosting and catering coordination',
                ],
                'ideal_for' => ['Silver/Golden Jubilee', 'Candlelit Dinner', 'Family Renewal'],
            ],
            [
                'slug' => 'event-photography',
                'category' => 'Photography',
                'title' => 'Event Photography & Videography',
                'description' => 'Candid event photography, cinematic highlight reels, couple portraits, and full-day coverage.',
                'lead' => 'Timeless visual storytelling capturing every smile, ritual, and architectural detail.',
                'overview' => 'Our photography and videography coverage pairs candid documentary moments with editorial portraits and vertical highlight reels ready to share.',
                'image' => 'images/themes/event-photography.jpg',
                'deliverables' => [
                    'Full-event candid and portrait photography coverage',
                    'Cinematic highlight film and social-ready short reels',
                    'Stage lighting-calibrated camera setup for indoor & outdoor venues',
                    'Curated high-resolution digital gallery delivery',
                ],
                'ideal_for' => ['Weddings', 'Mehndi & Barat', 'Corporate Summits', 'Birthdays'],
            ],
            [
                'slug' => 'stage-corporate-conferences',
                'category' => 'Corporate',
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
        if (Schema::hasTable('events') && Event::exists()) {
            return Event::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (Event $event): array => [
                    'slug' => $event->slug,
                    'category' => $event->category,
                    'title' => $event->title,
                    'subtitle' => $event->subtitle ?? '',
                    'image' => $event->image,
                    'format' => $event->format ?? 'Bespoke Event',
                    'focus' => $event->focus ?? 'Design & Coordination',
                    'summary' => $event->summary,
                    'highlights' => $event->highlights ?? [],
                    'gallery' => !empty($event->gallery) ? $event->gallery : [$event->image],
                ])
                ->all();
        }

        // Illustrative event concepts — replace with documented Eventbrightos projects as they become available.
        return [
            [
                'slug' => 'a-gathering-with-purpose',
                'category' => 'Corporate Concept',
                'title' => 'A gathering with purpose',
                'subtitle' => 'Leadership Summit & Awards Dinner Concept',
                'image' => 'images/portfolio-summit.jpg',
                'format' => 'Multi-Session Summit & Evening Reception',
                'focus' => 'Spatial Flow, Stage Direction & Executive Hospitality',
                'summary' => 'An illustrative concept designed to transition smoothly from daytime keynote sessions into an atmospheric evening awards dinner, balancing crisp corporate branding with warm hospitality.',
                'highlights' => [
                    'Cohesive daytime-to-evening room transformation',
                    'Custom stage backdrop and synchronized lighting cues',
                    'Dedicated VIP lounge and organized guest check-in',
                ],
                'gallery' => ['images/portfolio-summit.jpg', 'images/service-conference.jpg', 'images/about-ballroom.jpg'],
            ],
            [
                'slug' => 'an-evening-to-remember',
                'category' => 'Private Dining Concept',
                'title' => 'An evening to remember',
                'subtitle' => 'Candlelit Reception & Floral Design Concept',
                'image' => 'images/portfolio-dinner.jpg',
                'format' => 'Intimate Seated Dinner & Garden Cocktail Hour',
                'focus' => 'Bespoke Florals, Tablescape Styling & Ambient Lighting',
                'summary' => 'An illustrative celebration concept centered around long banquet tables, layered floral runners, and warm candlelight to encourage unhurried conversation.',
                'highlights' => [
                    'Seasonal floral arrangements in champagne and ivory tones',
                    'Custom-printed menus and linen place settings',
                    'Acoustic musical accompaniment from arrival through dessert',
                ],
                'gallery' => ['images/portfolio-dinner.jpg', 'images/hero-event.jpg', 'images/service-soiree.jpg'],
            ],
            [
                'slug' => 'celebration-in-the-spotlight',
                'category' => 'Gala & Stage Concept',
                'title' => 'Celebration in the spotlight',
                'subtitle' => 'Live Stage & Cultural Gala Concept',
                'image' => 'images/portfolio-spotlight.jpg',
                'format' => 'Full-Scale Gala & Live Stage Production',
                'focus' => 'Show Calling, Lighting Architecture & Guest Experience',
                'summary' => 'An illustrative cultural gala concept combining dramatic stage lighting, curated performances, and attentive front-of-house hospitality.',
                'highlights' => [
                    'Dynamic stage lighting tailored to each performance',
                    'Synchronized backstage artist and production schedule',
                    'Refined reception lounge for sponsors and guests',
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
        if (Schema::hasTable('testimonials') && Testimonial::where('is_published', true)->exists()) {
            return Testimonial::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (Testimonial $item): array => [
                    'quote' => $item->quote,
                    'author' => $item->author_name,
                    'event' => $item->event_type,
                    'rating' => $item->rating,
                ])
                ->all();
        }

        // Hidden until genuine client reviews are published from the Admin Dashboard.
        return [];
    }

    public static function videos(): array
    {
        if (Schema::hasTable('videos') && Video::exists()) {
            return Video::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (Video $video): array => [
                    'id' => $video->youtube_id,
                    'title' => $video->title,
                    'source_caption' => $video->source_caption ?? 'Official Eventbrightos Short',
                    'category' => $video->category,
                    'thumbnail' => $video->thumbnail,
                    'embed_url' => 'https://www.youtube.com/embed/' . $video->youtube_id,
                    'watch_url' => 'https://www.youtube.com/shorts/' . $video->youtube_id,
                ])
                ->all();
        }

        // Only playable YouTube Shorts (copyright/embed-restricted videos removed).
        return [
            [
                'id' => 'DPxQGUQkTsk',
                'title' => 'Event Highlight 1',
                'source_caption' => 'Event Stage & Decoration',
                'category' => 'Stage & Decoration',
                'thumbnail' => 'images/eventbrightos/event-branding-decoration-dp.jpg',
                'embed_url' => 'https://www.youtube.com/embed/DPxQGUQkTsk',
                'watch_url' => 'https://www.youtube.com/shorts/DPxQGUQkTsk',
            ],
            [
                'id' => '0ICJb6TWnWA',
                'title' => 'Event Highlight 2',
                'source_caption' => 'Official Eventbrightos Short',
                'category' => 'Event Highlights',
                'thumbnail' => 'images/eventbrightos/event-management-highlight-0i.jpg',
                'embed_url' => 'https://www.youtube.com/embed/0ICJb6TWnWA',
                'watch_url' => 'https://www.youtube.com/shorts/0ICJb6TWnWA',
            ],
            [
                'id' => 'jLUvq3biuwM',
                'title' => 'Event Highlight 3',
                'source_caption' => 'Wedding Stage Decoration',
                'category' => 'Weddings',
                'thumbnail' => 'images/eventbrightos/event-highlight-jl.jpg',
                'embed_url' => 'https://www.youtube.com/embed/jLUvq3biuwM',
                'watch_url' => 'https://www.youtube.com/shorts/jLUvq3biuwM',
            ],
            [
                'id' => 'ESspMxpjo1k',
                'title' => 'Event Highlight 4',
                'source_caption' => 'Event Stage & Decoration',
                'category' => 'Stage & Decoration',
                'thumbnail' => 'images/eventbrightos/event-highlight-es.jpg',
                'embed_url' => 'https://www.youtube.com/embed/ESspMxpjo1k',
                'watch_url' => 'https://www.youtube.com/shorts/ESspMxpjo1k',
            ],
        ];
    }

    public static function galleryItems(): array
    {
        if (Schema::hasTable('gallery_items') && GalleryItem::exists()) {
            return GalleryItem::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (GalleryItem $item): array => [
                    'image' => $item->image,
                    'category' => $item->category,
                    'label' => $item->label,
                    'tag' => $item->tag,
                    'source_url' => $item->source_url,
                ])
                ->all();
        }

        // Authentic media from official Eventbrightos channels.
        // Note: Brand emblem (eventbrightos-official-brand.jpg) is kept as a branding asset only.
        // Note: DPxQGUQkTsk, EfVTnXrBpmM, and jLUvq3biuwM are temporarily hidden from the Photo Gallery
        // pending owner confirmation for publishing photos featuring identifiable children.
        return [
            [
                'image' => 'images/eventbrightos/event-highlight-sept-2026-vi.jpg',
                'category' => 'decoration',
                'label' => 'Floral Stage & Seating Decoration',
                'tag' => 'Stage & Decoration',
                'source_url' => 'https://www.youtube.com/shorts/vI6uJRD1b6A',
            ],
            [
                'image' => 'images/eventbrightos/event-highlight-es.jpg',
                'category' => 'decoration',
                'label' => 'Event Stage & Decoration',
                'tag' => 'Stage & Decoration',
                'source_url' => 'https://www.youtube.com/shorts/ESspMxpjo1k',
            ],
            [
                'image' => 'images/eventbrightos/event-management-highlight-0i.jpg',
                'category' => 'highlights',
                'label' => 'Outdoor Floral Arch Setup',
                'tag' => 'Event Highlights',
                'source_url' => 'https://www.youtube.com/shorts/0ICJb6TWnWA',
            ],
            [
                'image' => 'images/eventbrightos/wedding-highlight-te.jpg',
                'category' => 'weddings',
                'label' => 'Official Eventbrightos Short',
                'tag' => 'Weddings',
                'source_url' => 'https://www.youtube.com/shorts/TeRTkb-Quy8',
            ],
        ];
    }

    public static function packages(): array
    {
        if (Schema::hasTable('packages') && Package::exists()) {
            return Package::where('is_published', true)
                ->orderBy('sort_order')
                ->latest()
                ->get()
                ->map(static fn (Package $pkg): array => [
                    'name' => $pkg->name,
                    'eyebrow' => $pkg->eyebrow,
                    'pricing_label' => $pkg->pricing_label,
                    'summary' => $pkg->summary,
                    'featured' => $pkg->is_featured,
                    'inclusions' => $pkg->inclusions ?? [],
                ])
                ->all();
        }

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
