<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
            '/services/mehndi-ceremony',
            '/services/mayoun-setup',
            '/services/nikkah-ceremony',
            '/services/barat-reception',
            '/services/walima-reception',
            '/services/engagement-ceremony',
            '/services/birthday-celebrations',
            '/services/anniversary-celebrations',
            '/services/stage-corporate-conferences',
            '/events',
            '/events/a-gathering-with-purpose',
            '/events/an-evening-to-remember',
            '/events/celebration-in-the-spotlight',
            '/gallery',
            '/videos',
            '/testimonials',
            '/packages',
            '/contact',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('eventbrightos-official-brand.jpg');
            $response->assertSee('0310 9436724');
            $response->assertSee('Gilgit, Gilgit-Baltistan, Pakistan');
            $response->assertSee('https://www.facebook.com/eventbrightos.pk');
            $response->assertSee('https://www.youtube.com/@eventbrightos');
            $response->assertSee('https://wa.me/923109436724');
            $response->assertSee('application/ld+json');
            $response->assertDontSee('+1 (555) 234-8910');
            $response->assertDontSee('hello@eventbrightos.com');
        }

        $this->get('/sitemap.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/xml');
    }

    public function test_invalid_service_or_event_slug_returns_404(): void
    {
        $this->get('/services/non-existent-service')->assertStatus(404);
        $this->get('/events/non-existent-event')->assertStatus(404);
    }

    public function test_contact_form_validates_and_stores_inquiry_in_database(): void
    {
        Storage::fake('public');

        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'phone', 'event_type', 'event_location', 'message']);

        $payload = [
            'name' => 'Jordan Taylor',
            'phone' => '0310 9436724',
            'preferred_contact_method' => 'WhatsApp',
            'event_type' => 'Wedding',
            'event_date' => 'October 18, 2026',
            'event_time' => 'Evening 7:00 PM',
            'event_location' => 'Gilgit',
            'expected_guests' => 200,
            'services_required' => ['Stage & Venue Setup', 'Floral & Decoration'],
            'estimated_budget' => 'PKR 300,000',
            'message' => 'Looking for full-service planning.',
            'reference_photo' => UploadedFile::fake()->image('ref.jpg', 800, 600),
        ];

        $response = $this->post('/contact', $payload);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Jordan Taylor',
            'phone' => '0310 9436724',
            'email' => null,
            'preferred_contact_method' => 'WhatsApp',
            'event_type' => 'Wedding',
            'event_time' => 'Evening 7:00 PM',
            'event_location' => 'Gilgit',
            'expected_guests' => 200,
            'status' => 'pending',
        ]);
    }

    public function test_video_gallery_and_homepage_featured_videos_render_all_official_embeds(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('https://www.youtube.com/embed/DPxQGUQkTsk');
        $home->assertSee('https://www.youtube.com/embed/0ICJb6TWnWA');
        $home->assertSee('https://www.youtube.com/embed/jLUvq3biuwM');
        $home->assertDontSee('https://www.youtube.com/embed/ESspMxpjo1k');
        $home->assertDontSee('https://www.youtube.com/embed/vI6uJRD1b6A');
        $home->assertDontSee('https://www.youtube.com/embed/EfVTnXrBpmM');
        $home->assertDontSee('https://www.youtube.com/embed/TeRTkb-Quy8');
        $home->assertDontSee('videos-autoplay.js');
        $home->assertDontSee('data-autoplay-on-scroll="true"');
        $home->assertSee('Event Highlight 1');

        $videos = $this->get('/videos');
        $videos->assertStatus(200);
        $videos->assertSee('videos-autoplay.js');
        $videos->assertSee('data-autoplay-on-scroll="true"', false);
        $videos->assertSee('enablejsapi=1&amp;playsinline=1&amp;mute=1', false);

        $playableIds = ['DPxQGUQkTsk', '0ICJb6TWnWA', 'jLUvq3biuwM', 'ESspMxpjo1k'];
        foreach ($playableIds as $index => $id) {
            $videos->assertSee('https://www.youtube.com/embed/' . $id);
            $videos->assertSee('https://www.youtube.com/shorts/' . $id);
            $videos->assertSee('Event Highlight ' . ($index + 1));
        }

        // Copyright-restricted videos removed
        $videos->assertDontSee('vI6uJRD1b6A');
        $videos->assertDontSee('EfVTnXrBpmM');
        $videos->assertDontSee('TeRTkb-Quy8');
    }

    public function test_gallery_excludes_brand_emblem_and_hidden_child_images_and_verifies_files(): void
    {
        $gallery = $this->get('/gallery');
        $gallery->assertStatus(200);

        // Brand emblem must not be shown as a gallery photo card (only used as site logo/favicon)
        $gallery->assertDontSee('Eventbrightos Official Facebook Brand Emblem');
        $this->assertFileExists(public_path('images/eventbrightos/eventbrightos-official-brand.jpg'));

        // Child-featuring thumbnails are hidden from gallery while files stay on disk
        $gallery->assertDontSee('event-branding-decoration-dp.jpg');
        $gallery->assertDontSee('wedding-decoration-ef.jpg');
        $gallery->assertDontSee('event-highlight-jl.jpg');

        // Visible gallery items and their files
        $visibleFiles = [
            'event-highlight-sept-2026-vi.jpg',
            'event-highlight-es.jpg',
            'event-management-highlight-0i.jpg',
            'wedding-highlight-te.jpg',
        ];
        foreach ($visibleFiles as $file) {
            $gallery->assertSee($file);
            $this->assertFileExists(public_path('images/eventbrightos/' . $file));
        }
    }

    public function test_local_bootstrap_assets_exist_and_are_referenced(): void
    {
        $this->assertFileExists(public_path('vendor/bootstrap/css/bootstrap.min.css'));
        $this->assertFileExists(public_path('vendor/bootstrap/js/bootstrap.bundle.min.js'));
        $this->assertFileExists(public_path('vendor/bootstrap-icons/bootstrap-icons.min.css'));
        $this->assertFileExists(public_path('vendor/bootstrap-icons/fonts/bootstrap-icons.woff2'));

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('vendor/bootstrap/css/bootstrap.min.css');
        $home->assertSee('vendor/bootstrap/js/bootstrap.bundle.min.js');
        $home->assertSee('vendor/bootstrap-icons/bootstrap-icons.min.css');
        $home->assertDontSee('cdn.jsdelivr.net');
    }

    public function test_services_search_category_filter_and_contact_preselection_work(): void
    {
        $this->get('/services?search=Mehndi')
            ->assertStatus(200)
            ->assertSee('Mehndi Ceremony')
            ->assertDontSee('Barat Reception');

        $this->get('/services?category=Nikkah')
            ->assertStatus(200)
            ->assertSee('Nikkah Ceremony')
            ->assertDontSee('Birthday Celebrations');

        $this->get('/contact?event_type=Mehndi+Ceremony')
            ->assertStatus(200)
            ->assertSee('value="Mehndi Ceremony" selected', false);
    }

    public function test_photography_service_and_hero_quick_quote_prefill_work(): void
    {
        $this->get('/services?category=Photography')
            ->assertStatus(200)
            ->assertSee('Event Photography &amp; Videography', false)
            ->assertDontSee('Mehndi Ceremony');

        $this->get('/services/event-photography')
            ->assertStatus(200)
            ->assertSee('Event Photography &amp; Videography', false);

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('eb-whatsapp-float')
            ->assertSee('eb-hero-live-pill')
            ->assertSee('eb-celebration-marquee')
            ->assertSee('homeServiceFilters')
            ->assertSee('eb-experience-band')
            ->assertSee('ebCompareWrap')
            ->assertSee('ebMoodTabs')
            ->assertSee('ebEstOccasion')
            ->assertSee('eb-quick-quote-bar')
            ->assertSee('Get Free Quote')
            ->assertSee('eb-reveal');

        foreach ([
            'mehndi-stage.jpg',
            'mayoun-setup.jpg',
            'nikkah-ceremony.jpg',
            'barat-reception.jpg',
            'walima-reception.jpg',
            'birthday-celebration.jpg',
            'event-photography.jpg',
            'venue-before.jpg',
            'venue-after.jpg',
        ] as $themeImg) {
            $this->assertFileExists(public_path('images/themes/' . $themeImg));
        }

        $this->get('/contact?event_type=Event+Photography+%26+Videography&expected_guests=250&event_location=Gilgit+Serena')
            ->assertStatus(200)
            ->assertSee('value="Event Photography &amp; Videography" selected', false)
            ->assertSee('value="250"', false)
            ->assertSee('value="Gilgit Serena"', false)
            ->assertSee('Photography &amp; Videography', false);
    }
}
