<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalInquiries = Inquiry::count();
        $confirmedInquiries = Inquiry::where('status', 'confirmed')->count();

        $statusBreakdown = Inquiry::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $topEventTypes = Inquiry::select('event_type', DB::raw('COUNT(*) as total'))
            ->groupBy('event_type')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topLocations = Inquiry::select('event_location', DB::raw('COUNT(*) as total'))
            ->whereNotNull('event_location')
            ->where('event_location', '!=', '')
            ->groupBy('event_location')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $monthlyInquiries = Inquiry::orderBy('created_at')
            ->get(['created_at'])
            ->groupBy(fn (Inquiry $item): string => $item->created_at->format('M Y'))
            ->map(fn ($group): int => $group->count())
            ->take(-6);

        return view('admin.dashboard', [
            'stats' => [
                'total_inquiries' => $totalInquiries,
                'pending_inquiries' => $statusBreakdown['pending'] ?? 0,
                'confirmed_inquiries' => $confirmedInquiries,
                'conversion_rate' => $totalInquiries > 0 ? round(($confirmedInquiries / $totalInquiries) * 100) : 0,
                'published_events' => Event::where('is_published', true)->count(),
                'gallery_items' => GalleryItem::where('is_published', true)->count(),
                'videos' => Video::where('is_published', true)->count(),
            ],
            'statusBreakdown' => $statusBreakdown,
            'topEventTypes' => $topEventTypes,
            'topLocations' => $topLocations,
            'monthlyInquiries' => $monthlyInquiries,
            'recentInquiries' => Inquiry::latest()->take(6)->get(),
        ]);
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()?->unreadNotifications->markAsRead();

        return back()->with('admin_success', 'All notifications marked as read.');
    }
}
