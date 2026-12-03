<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InquiryConfirmationMail;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public const STATUSES = ['pending', 'contacted', 'quoted', 'confirmed', 'rejected', 'archived'];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Inquiry::latest();

        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->paginate(15)->withQueryString(),
            'activeStatus' => $status,
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,contacted,quoted,confirmed,rejected,archived'],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'quoted_amount' => ['nullable', 'string', 'max:80'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? $inquiry->assigned_to,
            'quoted_amount' => $validated['quoted_amount'] ?? $inquiry->quoted_amount,
            'admin_notes' => $validated['admin_notes'] ?? $inquiry->admin_notes,
        ]);

        return back()->with('admin_success', 'Quotation inquiry updated (' . ucfirst($validated['status']) . ').');
    }

    public function confirmEmail(Inquiry $inquiry): RedirectResponse
    {
        if (!$inquiry->email) {
            return back()->withErrors(['email' => "No email address was provided by {$inquiry->name}. Use WhatsApp or phone instead."]);
        }

        Mail::to($inquiry->email)->send(new InquiryConfirmationMail($inquiry));

        $inquiry->update([
            'confirmation_channel' => 'email',
            'confirmed_at' => now(),
            'status' => $inquiry->status === 'pending' ? 'contacted' : $inquiry->status,
        ]);

        return back()->with('admin_success', "Confirmation email sent to {$inquiry->email}.");
    }

    public function confirmWhatsapp(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update([
            'confirmation_channel' => 'whatsapp',
            'confirmed_at' => now(),
            'status' => $inquiry->status === 'pending' ? 'contacted' : $inquiry->status,
        ]);

        return back()->with('admin_success', "Inquiry for {$inquiry->name} marked as confirmed via WhatsApp.");
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        if ($inquiry->reference_photo_path && str_starts_with($inquiry->reference_photo_path, 'storage/')) {
            Storage::disk('public')->delete(substr($inquiry->reference_photo_path, 8));
        }

        $inquiry->delete();

        return back()->with('admin_success', 'Inquiry deleted.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $status = $request->query('status');
        $query = Inquiry::latest();

        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        $filename = 'eventbrightos-leads-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'ID', 'Name', 'Phone', 'Email', 'Preferred Contact', 'Event Type',
                'Event Date', 'Event Time', 'Event Location', 'Expected Guests',
                'Services Required', 'Estimated Budget', 'Status', 'Assigned To',
                'Quoted Amount', 'Confirmation Channel', 'Submitted At',
            ]);

            $query->chunk(100, function ($rows) use ($handle): void {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->name,
                        $row->phone,
                        $row->email,
                        $row->preferred_contact_method,
                        $row->event_type,
                        $row->event_date,
                        $row->event_time,
                        $row->event_location,
                        $row->expected_guests,
                        is_array($row->services_required) ? implode('; ', $row->services_required) : '',
                        $row->estimated_budget,
                        $row->status,
                        $row->assigned_to,
                        $row->quoted_amount,
                        $row->confirmation_channel,
                        $row->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
