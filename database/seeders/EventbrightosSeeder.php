<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Package;
use App\Models\Service;
use App\Models\User;
use App\Models\Video;
use App\Support\EventData;
use Illuminate\Database\Seeder;

class EventbrightosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Admin Account
        User::where('email', 'admin@eventbrightos.local')->delete();
        User::updateOrCreate(
            ['email' => 'eventbritoses@gmail.com'],
            [
                'name' => 'Admin',
                'password' => 'Event.12',
                'is_admin' => true,
                'role' => 'admin',
            ]
        );

        // 2. Seed initial Event Concepts if empty
        if (Event::count() === 0) {
            $events = [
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
                    'is_published' => true,
                    'sort_order' => 1,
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
                    'is_published' => true,
                    'sort_order' => 2,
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
                    'is_published' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($events as $event) {
                Event::updateOrCreate(
                    ['slug' => $event['slug']],
                    array_merge($event, [
                        'gallery' => match ($event['slug']) {
                            'a-gathering-with-purpose' => ['images/portfolio-summit.jpg', 'images/service-conference.jpg', 'images/about-ballroom.jpg'],
                            'an-evening-to-remember' => ['images/portfolio-dinner.jpg', 'images/hero-event.jpg', 'images/service-soiree.jpg'],
                            default => ['images/portfolio-spotlight.jpg', 'images/service-gala.jpg', 'images/about-ballroom.jpg'],
                        },
                    ])
                );
            }
        }

        // 3. Seed initial Gallery Items if empty
        if (GalleryItem::count() === 0) {
            $galleryItems = [
                [
                    'label' => 'Floral Stage & Seating Decoration',
                    'category' => 'decoration',
                    'tag' => 'Stage & Decoration',
                    'image' => 'images/eventbrightos/event-highlight-sept-2026-vi.jpg',
                    'source_url' => 'https://www.youtube.com/shorts/vI6uJRD1b6A',
                    'is_published' => true,
                    'sort_order' => 1,
                ],
                [
                    'label' => 'Event Stage & Decoration',
                    'category' => 'decoration',
                    'tag' => 'Stage & Decoration',
                    'image' => 'images/eventbrightos/event-highlight-es.jpg',
                    'source_url' => 'https://www.youtube.com/shorts/ESspMxpjo1k',
                    'is_published' => true,
                    'sort_order' => 2,
                ],
                [
                    'label' => 'Outdoor Floral Arch Setup',
                    'category' => 'highlights',
                    'tag' => 'Event Highlights',
                    'image' => 'images/eventbrightos/event-management-highlight-0i.jpg',
                    'source_url' => 'https://www.youtube.com/shorts/0ICJb6TWnWA',
                    'is_published' => true,
                    'sort_order' => 3,
                ],
                [
                    'label' => 'Official Eventbrightos Short',
                    'category' => 'weddings',
                    'tag' => 'Weddings',
                    'image' => 'images/eventbrightos/wedding-highlight-te.jpg',
                    'source_url' => 'https://www.youtube.com/shorts/TeRTkb-Quy8',
                    'is_published' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($galleryItems as $item) {
                GalleryItem::create($item);
            }
        }

        // 4. Seed initial playable Videos if empty
        if (Video::count() === 0) {
            $videos = [
                [
                    'youtube_id' => 'DPxQGUQkTsk',
                    'title' => 'Event Highlight 1',
                    'source_caption' => 'Event Stage & Decoration',
                    'category' => 'Stage & Decoration',
                    'thumbnail' => 'images/eventbrightos/event-branding-decoration-dp.jpg',
                    'is_published' => true,
                    'sort_order' => 1,
                ],
                [
                    'youtube_id' => '0ICJb6TWnWA',
                    'title' => 'Event Highlight 2',
                    'source_caption' => 'Official Eventbrightos Short',
                    'category' => 'Event Highlights',
                    'thumbnail' => 'images/eventbrightos/event-management-highlight-0i.jpg',
                    'is_published' => true,
                    'sort_order' => 2,
                ],
                [
                    'youtube_id' => 'jLUvq3biuwM',
                    'title' => 'Event Highlight 3',
                    'source_caption' => 'Wedding Stage Decoration',
                    'category' => 'Weddings',
                    'thumbnail' => 'images/eventbrightos/event-highlight-jl.jpg',
                    'is_published' => true,
                    'sort_order' => 3,
                ],
                [
                    'youtube_id' => 'ESspMxpjo1k',
                    'title' => 'Event Highlight 4',
                    'source_caption' => 'Event Stage & Decoration',
                    'category' => 'Stage & Decoration',
                    'thumbnail' => 'images/eventbrightos/event-highlight-es.jpg',
                    'is_published' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($videos as $video) {
                Video::create($video);
            }
        }

        // 5. Seed / sync Eventbrightos Services
        $staticServices = [
            ['slug' => 'mehndi-ceremony', 'category' => 'Mehndi', 'title' => 'Mehndi Ceremony', 'description' => 'Vibrant Mehndi stage setups with marigold florals, traditional cushions, fairy lights, and lively seating.', 'lead' => 'Colorful, festive Mehndi decor designed for music, dance, and warm family celebrations.', 'overview' => 'From traditional yellow-and-green drapes and floral swings to coordinated guest seating and lighting, we craft an energetic Mehndi atmosphere tailored to your venue.', 'image' => 'images/themes/mehndi-stage.jpg', 'deliverables' => ['Themed Mehndi stage backdrop, jhoola/seating & floral garlands', 'Colorful lounge cushions, drapes, and ambient fairy lighting', 'Sound system & dance floor coordination'], 'ideal_for' => ['Mehndi Night', 'Dholki', 'Family Sangeet']],
            ['slug' => 'mayoun-setup', 'category' => 'Mayoun', 'title' => 'Mayoun Setup', 'description' => 'Intimate, sunlit Mayoun arrangements featuring fresh florals, yellow & ivory draping, and traditional accents.', 'lead' => 'Warm, traditional Mayoun styling crafted for close-knit family rituals and daytime photography.', 'overview' => 'We design serene and photogenic Mayoun spaces—whether in a home courtyard, lawn, or banquet hall—balancing floral freshness with comfortable seating.', 'image' => 'images/themes/mayoun-setup.jpg', 'deliverables' => ['Custom Mayoun backdrop with marigold & jasmine accents', 'Low seating or cushioned sofa setup with coordinated throws', 'Courtyard/garden canopy and daytime shade arrangements'], 'ideal_for' => ['Home Mayoun', 'Lawn Ceremony', 'Intimate Gathering']],
            ['slug' => 'nikkah-ceremony', 'category' => 'Nikkah', 'title' => 'Nikkah Ceremony', 'description' => 'Graceful Nikkah setups with ivory & champagne florals, glass partition/archway, and serene seating.', 'lead' => 'Refined, dignified Nikkah styling centered on purity, timeless elegance, and calm organization.', 'overview' => 'Our Nikkah setups pair soft white and champagne floral arches with clean stage seating, curated acoustics, and thoughtful guest hospitality.', 'image' => 'images/themes/nikkah-ceremony.jpg', 'deliverables' => ['Bespoke floral arch, ivory draping & Nikkah partition styling', 'Elegant white & gold sofa and guest seating layout', 'Clear audio setup for Nikkah recitation'], 'ideal_for' => ['Daytime Nikkah', 'Mosque/Lawn Nikkah', 'Nikkah & Lunch']],
            ['slug' => 'barat-reception', 'category' => 'Barat', 'title' => 'Barat Reception', 'description' => 'Grand Barat stage architecture, red & gold floral styling, welcome entrance, and full banquet coordination.', 'lead' => 'Statement-making Barat production designed for memorable entrances, formal dining, and seamless hospitality.', 'overview' => 'We orchestrate large-scale Barat receptions with custom stage backdrops, grand walkways, dramatic lighting, and smooth catering & guest seating flow.', 'image' => 'images/themes/barat-reception.jpg', 'deliverables' => ['Grand Barat stage design, floral pillars & statement chandelier accents', 'Decorated welcome walkway and Baraat reception staging', 'Banquet tables, chair covers, and synchronized lighting'], 'ideal_for' => ['Barat Reception', 'Grand Wedding', 'Banquet Hall']],
            ['slug' => 'walima-reception', 'category' => 'Walima', 'title' => 'Walima Reception', 'description' => 'Sophisticated Walima styling in champagne gold, sage, and soft pastels with refined tablescapes.', 'lead' => 'Understated luxury and warm hospitality for an unforgettable Walima reception.', 'overview' => 'Our Walima concepts feature soft pastel florals, warm ambient lighting, and thoughtfully spaced dining tables so guests can celebrate comfortably.', 'image' => 'images/themes/walima-reception.jpg', 'deliverables' => ['Pastel & champagne floral stage and sweetheart sofa styling', 'Curated dining tablescapes, centerpieces & ambient lighting', 'Guest welcome desk and VIP family seating coordination'], 'ideal_for' => ['Walima Dinner', 'Outdoor Lawn Reception', 'Hotel Ballroom']],
            ['slug' => 'engagement-ceremony', 'category' => 'Engagement', 'title' => 'Engagement Ceremony', 'description' => 'Romantic engagement backdrops, ring-ceremony floral rings, and stylish cocktail/dinner seating.', 'lead' => 'Tailored engagement celebrations blending modern floral rings with intimate guest hospitality.', 'overview' => 'Whether an indoor lounge gathering or an outdoor garden evening, we create a focal ring-ceremony stage and cohesive table styling.', 'image' => 'images/hero-event.jpg', 'deliverables' => ['Circular floral arch or modern geometric engagement backdrop', 'Ring-ceremony pedestal, candles, and accent florals', 'Coordinated guest seating and refreshment station styling'], 'ideal_for' => ['Engagement Party', 'Ring Ceremony', 'Family Dinner']],
            ['slug' => 'birthday-celebrations', 'category' => 'Birthday', 'title' => 'Birthday Celebrations', 'description' => 'Custom-themed birthday setups with balloon garlands, dessert tables, backdrops, and entertainment.', 'lead' => 'Joyful, custom-styled birthday parties for kids, teens, and milestone adult celebrations.', 'overview' => 'From organic balloon installations and personalized name backdrops to dessert table styling and sound setup, we make every birthday effortless.', 'image' => 'images/themes/birthday-celebration.jpg', 'deliverables' => ['Custom balloon arch, themed backdrop & personalized signage', 'Cake & dessert table styling with matching props', 'Guest seating, kids/family activity zone & music setup'], 'ideal_for' => ['1st Birthday', 'Milestone Birthday', 'Surprise Party']],
            ['slug' => 'anniversary-celebrations', 'category' => 'Anniversary', 'title' => 'Anniversary Celebrations', 'description' => 'Intimate candlelit anniversary dinners, floral table runners, and milestone celebration styling.', 'lead' => 'Romantic, thoughtful anniversary setups honoring years of togetherness.', 'overview' => 'We design warm, refined anniversary dinners and family renewals—combining candlelight, fresh florals, and personalized table touches.', 'image' => 'images/portfolio-dinner.jpg', 'deliverables' => ['Candlelit dining tablescape with bespoke floral runners', 'Intimate photo backdrop and custom milestone signage', 'Ambient acoustic sound and warm lighting direction'], 'ideal_for' => ['Silver/Golden Jubilee', 'Candlelit Dinner', 'Family Renewal']],
            ['slug' => 'event-photography', 'category' => 'Photography', 'title' => 'Event Photography & Videography', 'description' => 'Candid event photography, cinematic highlight reels, couple portraits, and full-day coverage.', 'lead' => 'Timeless visual storytelling capturing every smile, ritual, and architectural detail.', 'overview' => 'Our photography and videography coverage pairs candid documentary moments with editorial portraits and vertical highlight reels ready to share.', 'image' => 'images/themes/event-photography.jpg', 'deliverables' => ['Full-event candid and portrait photography coverage', 'Cinematic highlight film and social-ready short reels', 'Curated high-resolution digital gallery delivery'], 'ideal_for' => ['Weddings', 'Mehndi & Barat', 'Corporate Summits', 'Birthdays']],
            ['slug' => 'stage-corporate-conferences', 'category' => 'Corporate', 'title' => 'Stage & Corporate Conferences', 'description' => 'Executive summits, brand launches, and multi-day conferences designed for clarity, flow, and audience engagement.', 'lead' => 'Structured, high-impact corporate gatherings where brand identity, speaker production, and guest hospitality align seamlessly.', 'overview' => 'From executive leadership summits to product unveilings, we manage venue sourcing, stage aesthetics, audiovisual coordination, and attendee flow.', 'image' => 'images/service-conference.jpg', 'deliverables' => ['Venue scouting, floorplan layout, and capacity optimization', 'Stage design, lighting direction, and AV production coordination', 'Run-of-show scripting and speaker cue management'], 'ideal_for' => ['Leadership Summits', 'Product Launches', 'Annual Conferences']],
        ];

        foreach ($staticServices as $index => $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                [
                    'category' => $service['category'],
                    'title' => $service['title'],
                    'description' => $service['description'],
                    'lead' => $service['lead'],
                    'overview' => $service['overview'],
                    'image' => $service['image'],
                    'gallery' => [
                        $service['image'],
                        'images/hero-event.jpg',
                        'images/about-ballroom.jpg',
                        'images/portfolio-dinner.jpg',
                    ],
                    'deliverables' => $service['deliverables'],
                    'ideal_for' => $service['ideal_for'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }

        // 6. Seed initial Packages if empty
        if (Package::count() === 0) {
            foreach (EventData::packages() as $index => $package) {
                Package::create([
                    'name' => $package['name'],
                    'eyebrow' => $package['eyebrow'],
                    'pricing_label' => $package['pricing_label'],
                    'summary' => $package['summary'],
                    'inclusions' => $package['inclusions'],
                    'is_featured' => $package['featured'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}
