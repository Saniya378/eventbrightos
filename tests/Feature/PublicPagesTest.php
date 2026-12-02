<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_return_successful_responses(): void
    {
        $routes = [
            '/',
            '/about',
            '/services',
            '/services/stage-corporate-conferences',
            '/services/weddings-gala-celebrations',
            '/services/private-social-soirees',
            '/events',
            '/events/a-gathering-with-purpose',
            '/events/an-evening-to-remember',
            '/events/celebration-in-the-spotlight',
            '/gallery',
            '/packages',
            '/contact',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('0310 9436724');
            $response->assertSee('Gilgit, Gilgit-Baltistan, Pakistan');
            $response->assertSee('https://www.facebook.com/eventbrightos.pk');
            $response->assertDontSee('+1 (555) 234-8910');
            $response->assertDontSee('hello@eventbrightos.com');
        }
    }

    public function test_invalid_service_or_event_slug_returns_404(): void
    {
        $this->get('/services/non-existent-service')->assertStatus(404);
        $this->get('/events/non-existent-event')->assertStatus(404);
    }

    public function test_contact_form_validates_and_stores_inquiry_in_database(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'event_type', 'message']);

        $payload = [
            'name' => 'Jordan Taylor',
            'phone' => '+1 555 019 2834',
            'email' => 'jordan@example.com',
            'event_type' => 'Weddings & Gala Celebrations',
            'event_date' => 'October 18, 2026',
            'event_location' => 'New York',
            'estimated_budget' => '$25,000 - $50,000',
            'message' => 'Looking for full-service planning for 120 guests.',
        ];

        $response = $this->post('/contact', $payload);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Jordan Taylor',
            'phone' => '+1 555 019 2834',
            'email' => 'jordan@example.com',
            'event_type' => 'Weddings & Gala Celebrations',
            'event_location' => 'New York',
            'estimated_budget' => '$25,000 - $50,000',
            'status' => 'new',
        ]);
    }
}
