<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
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
        $quotedInquiries = Inquiry::where('status', 'quoted')->count();
        $pendingInquiries = Inquiry::where('status', 'pending')->count();
        $rejectedInquiries = Inquiry::whereIn('status', ['rejected', 'archived'])->count();

        $statusBreakdown = Inquiry::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $topEventTypes = Inquiry::select('event_type', DB::raw('COUNT(*) as total'))
            ->groupBy('event_type')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Last 7 days mini chart for Overview
        $chartPoints = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartPoints[$date->format('Y-m-d')] = [
                'label' => $date->format('D'),
                'count' => 0,
                'confirmed' => 0,
            ];
        }
        foreach (Inquiry::where('created_at', '>=', now()->subDays(6)->startOfDay())->get(['created_at', 'status']) as $inq) {
            $key = $inq->created_at->format('Y-m-d');
            if (isset($chartPoints[$key])) {
                $chartPoints[$key]['count']++;
                if ($inq->status === 'confirmed') {
                    $chartPoints[$key]['confirmed']++;
                }
            }
        }

        return view('admin.dashboard', [
            'stats' => [
                'total_inquiries' => $totalInquiries,
                'pending_inquiries' => $pendingInquiries,
                'quoted_inquiries' => $quotedInquiries,
                'confirmed_inquiries' => $confirmedInquiries,
                'rejected_inquiries' => $rejectedInquiries,
                'conversion_rate' => $totalInquiries > 0 ? round(($confirmedInquiries / $totalInquiries) * 100, 1) : 0,
                'published_events' => Event::where('is_published', true)->count(),
                'published_services' => Service::where('is_published', true)->count(),
                'published_packages' => Package::where('is_published', true)->count(),
                'gallery_items' => GalleryItem::where('is_published', true)->count(),
                'videos' => Video::where('is_published', true)->count(),
                'pending_reviews' => Testimonial::where('is_published', false)->count(),
                'published_reviews' => Testimonial::where('is_published', true)->count(),
            ],
            'chartPoints' => array_values($chartPoints),
            'statusBreakdown' => $statusBreakdown,
            'topEventTypes' => $topEventTypes,
            'recentInquiries' => Inquiry::latest()->take(5)->get(),
            'events' => Event::orderBy('sort_order')->latest()->take(4)->get(),
            'services' => Service::orderBy('sort_order')->latest()->take(4)->get(),
            'packages' => Package::orderBy('sort_order')->latest()->take(3)->get(),
            'galleryItems' => GalleryItem::orderBy('sort_order')->latest()->take(6)->get(),
            'videos' => Video::orderBy('sort_order')->latest()->take(4)->get(),
            'testimonials' => Testimonial::latest()->take(4)->get(),
            'staffUsers' => User::where('is_admin', true)->orderBy('name')->take(5)->get(),
        ]);
    }

    public function analytics(Request $request): View
    {
        $range = $request->query('range', '30d');
        $daysMap = ['7d' => 7, '30d' => 30, '90d' => 90];
        $days = $daysMap[$range] ?? null;

        $currentQuery = Inquiry::query();
        $previousQuery = Inquiry::query();

        if ($days !== null) {
            $currentStart = now()->subDays($days - 1)->startOfDay();
            $previousStart = now()->subDays(($days * 2) - 1)->startOfDay();
            $previousEnd = $currentStart->copy()->subSecond();

            $currentQuery->where('created_at', '>=', $currentStart);
            $previousQuery->whereBetween('created_at', [$previousStart, $previousEnd]);
        } else {
            $range = 'all';
        }

        $inquiries = $currentQuery->orderBy('created_at')->get();
        $prevInquiries = $days !== null ? $previousQuery->get() : collect();

        $totalInquiries = $inquiries->count();
        $prevTotal = $prevInquiries->count();

        $confirmedInquiries = $inquiries->where('status', 'confirmed')->count();
        $prevConfirmed = $prevInquiries->where('status', 'confirmed')->count();

        $quotedInquiries = $inquiries->where('status', 'quoted')->count();
        $prevQuoted = $prevInquiries->where('status', 'quoted')->count();

        $pendingInquiries = $inquiries->where('status', 'pending')->count();
        $prevPending = $prevInquiries->where('status', 'pending')->count();

        $conversionRate = $totalInquiries > 0 ? round(($confirmedInquiries / $totalInquiries) * 100, 1) : 0.0;
        $prevConversion = $prevTotal > 0 ? round(($prevConfirmed / $prevTotal) * 100, 1) : 0.0;

        $avgGuests = (int) round((float) ($inquiries->whereNotNull('expected_guests')->avg('expected_guests') ?? 0));

        // Sum numeric quoted amounts (e.g. "PKR 350,000" -> 350000)
        $quotedPipeline = $inquiries->sum(function (Inquiry $inq): int {
            if (!$inq->quoted_amount) {
                return 0;
            }
            $digits = preg_replace('/\D+/', '', $inq->quoted_amount);

            return $digits !== '' ? (int) $digits : 0;
        });

        // Build dual-series points (Total vs Confirmed) for the line chart
        $chartPoints = [];
        if ($days !== null) {
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $key = $date->format('Y-m-d');
                $chartPoints[$key] = [
                    'label' => $date->format($days <= 7 ? 'D d' : 'M d'),
                    'count' => 0,
                    'confirmed' => 0,
                ];
            }
            foreach ($inquiries as $inq) {
                $key = $inq->created_at->format('Y-m-d');
                if (isset($chartPoints[$key])) {
                    $chartPoints[$key]['count']++;
                    if ($inq->status === 'confirmed') {
                        $chartPoints[$key]['confirmed']++;
                    }
                }
            }
        } else {
            $grouped = $inquiries->groupBy(fn (Inquiry $i): string => $i->created_at->format('M Y'));
            foreach ($grouped as $label => $group) {
                $chartPoints[$label] = [
                    'label' => $label,
                    'count' => $group->count(),
                    'confirmed' => $group->where('status', 'confirmed')->count(),
                ];
            }
            if (empty($chartPoints)) {
                $chartPoints[now()->format('M Y')] = ['label' => now()->format('M Y'), 'count' => 0, 'confirmed' => 0];
            }
        }

        // Last 6 months bar chart data
        $monthlyBars = [];
        for ($m = 5; $m >= 0; $m--) {
            $monthDate = now()->subMonths($m);
            $mKey = $monthDate->format('Y-m');
            $monthlyBars[$mKey] = [
                'label' => $monthDate->format('M'),
                'count' => 0,
            ];
        }
        foreach (Inquiry::where('created_at', '>=', now()->subMonths(5)->startOfMonth())->get(['created_at']) as $inq) {
            $mKey = $inq->created_at->format('Y-m');
            if (isset($monthlyBars[$mKey])) {
                $monthlyBars[$mKey]['count']++;
            }
        }

        $statusBreakdown = $inquiries->groupBy('status')->map->count()->all();

        $eventTypes = $inquiries
            ->groupBy('event_type')
            ->map->count()
            ->sortDesc()
            ->take(5)
            ->all();

        $contactMethods = [
            'WhatsApp' => $inquiries->where('preferred_contact_method', 'WhatsApp')->count(),
            'Phone Call' => $inquiries->where('preferred_contact_method', 'Phone Call')->count(),
            'Email' => $inquiries->where('preferred_contact_method', 'Email')->count(),
        ];

        $requestedServices = [];
        foreach ($inquiries as $inq) {
            if (is_array($inq->services_required)) {
                foreach ($inq->services_required as $srv) {
                    $requestedServices[$srv] = ($requestedServices[$srv] ?? 0) + 1;
                }
            }
        }
        arsort($requestedServices);

        $topLocations = $inquiries
            ->filter(fn (Inquiry $i): bool => !empty($i->event_location))
            ->groupBy('event_location')
            ->map->count()
            ->sortDesc()
            ->take(5)
            ->all();

        // Period-over-Period Comparisons (Today vs Yesterday, This Week vs Last Week, This Month vs Last Month)
        $todayCount = Inquiry::whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])->count();
        $yesterdayCount = Inquiry::whereBetween('created_at', [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()])->count();

        $thisWeekCount = Inquiry::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $lastWeekCount = Inquiry::whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])->count();

        $thisMonthCount = Inquiry::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $lastMonthCount = Inquiry::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        $periodComparisons = [
            [
                'title' => 'Today vs Yesterday',
                'current_label' => 'Today',
                'previous_label' => 'Yesterday',
                'current' => $todayCount,
                'previous' => $yesterdayCount,
                'delta' => $this->percentDelta($todayCount, $yesterdayCount),
            ],
            [
                'title' => 'This Week vs Last Week',
                'current_label' => 'This Week',
                'previous_label' => 'Last Week',
                'current' => $thisWeekCount,
                'previous' => $lastWeekCount,
                'delta' => $this->percentDelta($thisWeekCount, $lastWeekCount),
            ],
            [
                'title' => 'This Month vs Last Month',
                'current_label' => 'This Month',
                'previous_label' => 'Last Month',
                'current' => $thisMonthCount,
                'previous' => $lastMonthCount,
                'delta' => $this->percentDelta($thisMonthCount, $lastMonthCount),
            ],
        ];

        return view('admin.analytics', [
            'range' => $range,
            'hasComparison' => $days !== null,
            'summary' => [
                'total_inquiries' => $totalInquiries,
                'total_delta' => $this->percentDelta($totalInquiries, $prevTotal),
                'confirmed_inquiries' => $confirmedInquiries,
                'confirmed_delta' => $this->percentDelta($confirmedInquiries, $prevConfirmed),
                'quoted_inquiries' => $quotedInquiries,
                'quoted_delta' => $this->percentDelta($quotedInquiries, $prevQuoted),
                'pending_inquiries' => $pendingInquiries,
                'pending_delta' => $this->percentDelta($pendingInquiries, $prevPending),
                'conversion_rate' => $conversionRate,
                'conversion_delta' => round($conversionRate - $prevConversion, 1),
                'avg_guests' => $avgGuests,
                'quoted_pipeline' => $quotedPipeline,
                'pending_reviews' => Testimonial::where('is_published', false)->count(),
                'published_reviews' => Testimonial::where('is_published', true)->count(),
                'published_events' => Event::where('is_published', true)->count(),
                'gallery_items' => GalleryItem::where('is_published', true)->count(),
                'videos' => Video::where('is_published', true)->count(),
            ],
            'chartPoints' => array_values($chartPoints),
            'monthlyBars' => array_values($monthlyBars),
            'periodComparisons' => $periodComparisons,
            'statusBreakdown' => $statusBreakdown,
            'eventTypes' => $eventTypes,
            'contactMethods' => $contactMethods,
            'requestedServices' => $requestedServices,
            'topLocations' => $topLocations,
            'recentInquiries' => $inquiries->sortByDesc('created_at')->take(5)->values(),
        ]);
    }

    private function percentDelta(int|float $current, int|float $previous): ?float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()?->unreadNotifications->markAsRead();

        return back()->with('admin_success', 'All notifications marked as read.');
    }
}
