<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the Eventbrightos homepage.
     */
    public function index(): View
    {
        $trustItems = [
            ['icon' => 'bi-stars', 'label' => 'Custom-tailored event concepts & decor'],
            ['icon' => 'bi-check2-circle', 'label' => 'Thoughtful planning'],
            ['icon' => 'bi-shield-check', 'label' => 'Seamless execution'],
            ['icon' => 'bi-heart', 'label' => 'Lasting impressions'],
        ];

        $services = [
            [
                'title' => 'Stage & Corporate Conferences',
                'description' => 'Executive summits, brand launches, and multi-day conferences designed for clarity, flow, and audience engagement.',
                'image' => 'images/service-conference.jpg',
            ],
            [
                'title' => 'Weddings & Gala Celebrations',
                'description' => 'Timeless celebrations and black-tie galas curated with bespoke florals, lighting, and attentive guest hospitality.',
                'image' => 'images/service-gala.jpg',
            ],
            [
                'title' => 'Private & Social Soirées',
                'description' => 'Intimate milestone dinners, anniversaries, and garden receptions crafted around warmth, conversation, and taste.',
                'image' => 'images/service-soiree.jpg',
            ],
        ];

        $portfolioItems = [
            [
                'category' => 'Corporate',
                'title' => 'A gathering with purpose',
                'subtitle' => 'Annual Leadership Summit & Awards Dinner',
                'image' => 'images/portfolio-summit.jpg',
            ],
            [
                'category' => 'Private Dining',
                'title' => 'An evening to remember',
                'subtitle' => 'Candlelit Estate Reception & Floral Design',
                'image' => 'images/portfolio-dinner.jpg',
            ],
            [
                'category' => 'Gala & Stage',
                'title' => 'Celebration in the spotlight',
                'subtitle' => 'Live Concert & Cultural Gala Production',
                'image' => 'images/portfolio-spotlight.jpg',
            ],
        ];

        $features = [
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

        $testimonials = [
            [
                'quote' => 'The thoughtful details made our celebration feel deeply personal and completely effortless from start to finish.',
                'author' => 'Sarah & Daniel M.',
                'event' => 'Estate Wedding',
            ],
            [
                'quote' => 'From early planning to the final encore, every cue ran on time and our guests are still talking about the atmosphere.',
                'author' => 'Elena Rostova',
                'event' => 'Tech Summit Director',
            ],
            [
                'quote' => 'A welcoming atmosphere and an event that truly brought our community together with grace and polish.',
                'author' => 'Marcus Vance',
                'event' => 'Charity Gala Chair',
            ],
        ];

        return view('home', compact(
            'trustItems',
            'services',
            'portfolioItems',
            'features',
            'testimonials'
        ));
    }
}
