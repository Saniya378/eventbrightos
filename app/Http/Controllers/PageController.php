<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Testimonial;
use App\Models\User;
use App\Notifications\InquiryReceivedNotification;
use App\Support\EventData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'features' => EventData::features(),
        ]);
    }

    public function services(Request $request): View
    {
        $allServices = EventData::services();
        $categories = array_values(array_unique(array_column($allServices, 'category')));

        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $filtered = array_values(array_filter($allServices, static function (array $service) use ($search, $selectedCategory): bool {
            $matchesCategory = $selectedCategory === '' || strcasecmp($service['category'], $selectedCategory) === 0;
            $matchesSearch = $search === ''
                || stripos($service['title'], $search) !== false
                || stripos($service['category'], $search) !== false
                || stripos($service['description'], $search) !== false;

            return $matchesCategory && $matchesSearch;
        }));

        return view('pages.services.index', [
            'services' => $filtered,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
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

    public function testimonials(): View
    {
        return view('pages.testimonials', [
            'testimonials' => EventData::testimonials(),
        ]);
    }

    public function submitTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'event_type' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:1000'],
        ]);

        Testimonial::create([
            'author_name' => $validated['author_name'],
            'event_type' => $validated['event_type'],
            'rating' => (int) $validated['rating'],
            'quote' => $validated['quote'],
            'is_published' => false,
            'sort_order' => (int) (Testimonial::max('sort_order') + 1),
        ]);

        return redirect()
            ->route('testimonials')
            ->with('testimonial_success', 'Thank you, ' . $validated['author_name'] . '! Your review has been submitted and will appear after admin approval.');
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
            'email' => ['nullable', 'email', 'max:150'],
            'preferred_contact_method' => ['nullable', 'in:Phone Call,WhatsApp,Email'],
            'event_type' => ['required', 'string', 'max:100'],
            'event_date' => ['nullable', 'string', 'max:80'],
            'event_time' => ['nullable', 'string', 'max:60'],
            'event_location' => ['required', 'string', 'max:150'],
            'expected_guests' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'services_required' => ['nullable', 'array'],
            'services_required.*' => ['string', 'max:100'],
            'estimated_budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:2000'],
            'reference_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $referencePhotoPath = null;
        if ($request->hasFile('reference_photo')) {
            $referencePhotoPath = 'storage/' . $request->file('reference_photo')->store('inquiry-references', 'public');
        }

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'preferred_contact_method' => $validated['preferred_contact_method'] ?? null,
            'event_type' => $validated['event_type'],
            'event_date' => $validated['event_date'] ?? null,
            'event_time' => $validated['event_time'] ?? null,
            'event_location' => $validated['event_location'],
            'expected_guests' => $validated['expected_guests'] ?? null,
            'services_required' => $validated['services_required'] ?? null,
            'estimated_budget' => $validated['estimated_budget'] ?? null,
            'message' => $validated['message'],
            'reference_photo_path' => $referencePhotoPath,
            'status' => 'pending',
        ]);

        $admins = User::where('is_admin', true)->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new InquiryReceivedNotification($inquiry));
        }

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
