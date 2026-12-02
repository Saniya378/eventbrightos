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
        User::updateOrCreate(
            ['email' => 'admin@eventbrightos.local'],
            [
                'name' => 'Eventbrightos Admin',
                'password' => 'Eventbrightos@2026',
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
                Event::create($event);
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

        // 5. Seed initial Services if empty
        if (Service::count() === 0) {
            foreach (EventData::services() as $index => $service) {
                Service::create([
                    'slug' => $service['slug'],
                    'category' => $service['category'],
                    'title' => $service['title'],
                    'description' => $service['description'],
                    'lead' => $service['lead'],
                    'overview' => $service['overview'],
                    'image' => $service['image'],
                    'deliverables' => $service['deliverables'],
                    'ideal_for' => $service['ideal_for'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ]);
            }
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
