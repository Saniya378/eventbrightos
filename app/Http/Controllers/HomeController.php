<?php

namespace App\Http\Controllers;

use App\Support\EventData;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the Eventbrightos homepage.
     */
    public function index(): View
    {
        return view('home', [
            'trustItems' => EventData::trustItems(),
            'services' => EventData::services(),
            'portfolioItems' => EventData::portfolioItems(),
            'features' => EventData::features(),
            'testimonials' => EventData::testimonials(),
            'featuredVideos' => array_slice(EventData::videos(), 0, 3),
        ]);
    }
}
