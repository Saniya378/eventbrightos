<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Support\EventData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'features' => EventData::features(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services.index', [
            'services' => EventData::services(),
            'features' => EventData::features(),
        ]);
    }

    public function serviceShow(string $slug): View
    {
        $service = EventData::findService($slug);
        abort_if($service === null, 404);

        $otherServices = array_values(array_filter(
            EventData::services(),
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('pages.services.show', compact('service', 'otherServices'));
    }

    public function events(): View
    {
        return view('pages.events.index', [
            'portfolioItems' => EventData::portfolioItems(),
        ]);
    }

    public function eventShow(string $slug): View
    {
        $event = EventData::findPortfolioItem($slug);
        abort_if($event === null, 404);

        $relatedEvents = array_values(array_filter(
            EventData::portfolioItems(),
            static fn (array $item): bool => $item['slug'] !== $slug
        ));

        return view('pages.events.show', compact('event', 'relatedEvents'));
    }

    public function gallery(): View
    {
        return view('pages.gallery', [
            'galleryItems' => EventData::galleryItems(),
        ]);
    }

    public function videos(): View
    {
        return view('pages.videos', [
            'videos' => EventData::videos(),
        ]);
    }

    public function packages(): View
    {
        return view('pages.packages', [
            'packages' => EventData::packages(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'services' => EventData::services(),
        ]);
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:150'],
            'event_type' => ['required', 'string', 'max:100'],
            'event_date' => ['nullable', 'string', 'max:80'],
            'event_location' => ['nullable', 'string', 'max:150'],
            'estimated_budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $inquiry = Inquiry::create($validated);

        Log::info('New Eventbrightos public inquiry submitted', [
            'inquiry_id' => $inquiry->id,
            'event_type' => $inquiry->event_type,
            'event_location' => $inquiry->event_location,
        ]);

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you, ' . $validated['name'] . '. Your consultation inquiry has been saved and our planning team will respond shortly.');
    }
}
