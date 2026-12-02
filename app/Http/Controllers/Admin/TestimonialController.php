<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::orderBy('is_published')->latest()->get(),
        ]);
    }

    public function toggle(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_published' => !$testimonial->is_published]);

        $message = $testimonial->is_published
            ? 'Customer review approved and published.'
            : 'Customer review hidden from public website.';

        return back()->with('admin_success', $message);
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('admin_success', 'Customer review deleted.');
    }
}
