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
                    'deliverables' => $service->deliverables ?? [],
                    'ideal_for' => $service->ideal_for ?? [],
                ])
                ->all();
        }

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
                    'gallery' => [$event->image],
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
