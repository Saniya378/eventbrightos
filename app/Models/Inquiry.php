<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'preferred_contact_method',
        'event_type',
        'event_date',
        'event_time',
        'event_location',
        'expected_guests',
        'services_required',
        'estimated_budget',
        'message',
        'reference_photo_path',
        'status',
        'assigned_to',
        'quoted_amount',
        'admin_notes',
        'confirmation_channel',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_guests' => 'integer',
            'services_required' => 'array',
            'confirmed_at' => 'datetime',
        ];
    }

    /**
     * Build a pre-filled WhatsApp confirmation URL for this customer.
     */
    public function whatsappConfirmationUrl(): string
    {
        $digits = preg_replace('/\D+/', '', $this->phone) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '92' . substr($digits, 1);
        }

        $dateText = $this->event_date ? " on {$this->event_date}" : '';
        $locationText = $this->event_location ? " at {$this->event_location}" : '';
        $text = "Assalam-o-Alaikum {$this->name}, thank you for contacting Eventbrightos! We have received your inquiry for {$this->event_type}{$dateText}{$locationText}. Our team will connect with you shortly to finalize your consultation. - Eventbrightos (" . config('eventbrightos.phone') . ")";

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
    }
}
