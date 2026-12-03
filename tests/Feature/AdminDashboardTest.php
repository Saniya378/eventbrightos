<?php

namespace Tests\Feature;

use App\Mail\InquiryConfirmationMail;
use App\Models\Inquiry;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/inquiries')->assertRedirect('/admin/login');
        $this->get('/admin/events')->assertRedirect('/admin/login');
        $this->get('/admin/gallery')->assertRedirect('/admin/login');
        $this->get('/admin/videos')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_receives_403(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertStatus(403);
    }

    public function test_admin_can_login_and_manage_inquiries_events_gallery_and_videos(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'email' => 'admin@eventbrightos.local',
            'password' => 'secret123',
            'is_admin' => true,
        ]);

        // Login
        $this->post('/admin/login', [
            'email' => 'admin@eventbrightos.local',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        // Dashboard & all admin pages
        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/analytics')->assertStatus(200)
            ->assertSee('Inquiries Analytics')
            ->assertSee('Monthly Growth')
            ->assertSee('Today vs Yesterday')
            ->assertSee('This Week vs Last Week')
            ->assertSee('This Month vs Last Month');
        $this->get('/admin/analytics?range=7d')->assertStatus(200);
        $this->get('/admin/analytics?range=all')->assertStatus(200);
        $this->get('/admin/inquiries')->assertStatus(200);
        $this->get('/admin/events')->assertStatus(200);
        $this->get('/admin/gallery')->assertStatus(200);
        $this->get('/admin/videos')->assertStatus(200);

        // Manage inquiry status
        $inquiry = Inquiry::create([
            'name' => 'Amina Shah',
            'phone' => '0310 9436724',
            'email' => 'amina@example.com',
            'event_type' => 'Weddings & Gala Celebrations',
            'message' => 'Wedding inquiry for Gilgit.',
        ]);

        $this->patch("/admin/inquiries/{$inquiry->id}/status", [
            'status' => 'quoted',
            'assigned_to' => 'Sana Tariq',
            'quoted_amount' => 'PKR 350,000',
        ])->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'quoted',
            'assigned_to' => 'Sana Tariq',
            'quoted_amount' => 'PKR 350,000',
        ]);

        // Add video via YouTube Shorts URL
        $this->post('/admin/videos', [
            'youtube_url' => 'https://www.youtube.com/shorts/DPxQGUQkTsk',
            'title' => 'Event Highlight 1',
            'category' => 'Stage & Decoration',
            'source_caption' => 'Event Stage & Decoration',
        ])->assertRedirect();

        $this->assertDatabaseHas('videos', ['youtube_id' => 'DPxQGUQkTsk', 'is_published' => true]);
        $video = Video::where('youtube_id', 'DPxQGUQkTsk')->firstOrFail();
        $this->put("/admin/videos/{$video->id}", [
            'youtube_url' => 'DPxQGUQkTsk',
            'title' => 'Updated Highlight 1',
            'category' => 'Stage & Decoration',
            'source_caption' => 'Updated Caption',
        ])->assertRedirect();
        $this->assertDatabaseHas('videos', ['id' => $video->id, 'title' => 'Updated Highlight 1']);

        $this->patch("/admin/videos/{$video->id}/toggle")->assertRedirect();
        $this->assertDatabaseHas('videos', ['id' => $video->id, 'is_published' => false]);

        // Create event with uploaded image
        $this->post('/admin/events', [
            'title' => 'Gilgit Spring Gala',
            'category' => 'Galas',
            'subtitle' => 'Evening Celebration',
            'summary' => 'Bespoke stage and floral styling.',
            'is_published' => '1',
            'image_file' => UploadedFile::fake()->image('gala.jpg', 1200, 800),
        ])->assertRedirect('/admin/events');

        $this->assertDatabaseHas('events', ['slug' => 'gilgit-spring-gala', 'is_published' => true]);
        $this->get('/events')->assertSee('Gilgit Spring Gala');

        // Upload gallery photo
        $this->post('/admin/gallery', [
            'label' => 'Stage Floral Setup',
            'category' => 'decoration',
            'image_file' => UploadedFile::fake()->image('stage.jpg', 800, 1200),
        ])->assertRedirect();

        $this->assertDatabaseHas('gallery_items', ['label' => 'Stage Floral Setup', 'tag' => 'Stage & Decoration']);
    }

    public function test_inquiry_notifies_admin_and_supports_email_and_whatsapp_confirmations(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);

        // Customer submits consultation inquiry with location
        $this->post('/contact', [
            'name' => 'Zainab Ali',
            'phone' => '0310 9436724',
            'email' => 'zainab@example.com',
            'event_type' => 'Weddings & Gala Celebrations',
            'event_date' => 'November 12, 2026',
            'event_location' => 'Gilgit Serena Hotel',
            'message' => 'Full wedding planning inquiry.',
        ])->assertRedirect('/contact');

        $inquiry = Inquiry::where('email', 'zainab@example.com')->firstOrFail();

        // Admin receives database notification
        $this->assertCount(1, $admin->fresh()->unreadNotifications);

        // Admin views Overview dashboard & marks notifications read
        $this->actingAs($admin)->get('/admin')
            ->assertStatus(200)
            ->assertSee('Analytics (Last 7 Days)')
            ->assertSee('Manage Inquiries')
            ->assertSee('Manage Events')
            ->assertSee('Manage Services')
            ->assertSee('Manage Packages')
            ->assertSee('Manage Photo Gallery')
            ->assertSee('Manage Video Gallery')
            ->assertDontSee('Moderate Testimonials')
            ->assertDontSee('Manage Staff')
            ->assertSee('Gilgit Serena Hotel');

        $this->actingAs($admin)->post('/admin/notifications/read')->assertRedirect();
        $this->assertCount(0, $admin->fresh()->unreadNotifications);

        // Admin sends Email confirmation
        $this->actingAs($admin)->post("/admin/inquiries/{$inquiry->id}/confirm-email")->assertRedirect();
        Mail::assertSent(InquiryConfirmationMail::class, fn ($mail) => $mail->hasTo('zainab@example.com'));
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'confirmation_channel' => 'email',
            'status' => 'contacted',
        ]);

        // Admin marks WhatsApp confirmation & WhatsApp URL formats Pakistani number
        $this->assertStringStartsWith('https://wa.me/923109436724?text=', $inquiry->whatsappConfirmationUrl());
        $this->actingAs($admin)->post("/admin/inquiries/{$inquiry->id}/confirm-whatsapp")->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'confirmation_channel' => 'whatsapp',
        ]);
    }

    public function test_customer_submits_testimonial_and_admin_approves_before_public_display(): void
    {
        $this->get('/admin/testimonials')->assertRedirect('/admin/login');

        // Customer submits review on public /testimonials page
        $this->post('/testimonials', [
            'author_name' => 'Ayesha & Hamza',
            'event_type' => 'Wedding Reception, Gilgit',
            'rating' => 5,
            'quote' => 'Everything was organized seamlessly from stage setup to lighting.',
        ])->assertRedirect('/testimonials')->assertSessionHas('testimonial_success');

        // Pending approval: stored with is_published = false and NOT shown publicly yet
        $this->assertDatabaseHas('testimonials', [
            'author_name' => 'Ayesha & Hamza',
            'is_published' => false,
        ]);
        $this->get('/')->assertDontSee('Everything was organized seamlessly');
        $this->get('/testimonials')->assertStatus(200)->assertDontSee('Everything was organized seamlessly');

        // Admin approves & publishes it
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $testimonial = Testimonial::where('author_name', 'Ayesha & Hamza')->firstOrFail();

        $this->actingAs($admin)->get('/admin/testimonials')->assertStatus(200)->assertSee('Pending Approval');
        $this->actingAs($admin)->patch("/admin/testimonials/{$testimonial->id}/toggle")->assertRedirect();

        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'is_published' => true,
        ]);

        // Now appears on Homepage and /testimonials
        $this->get('/')->assertSee('Ayesha & Hamza')->assertSee('Everything was organized seamlessly');
        $this->get('/testimonials')->assertStatus(200)->assertSee('Ayesha & Hamza');
    }

    public function test_admin_can_manage_services_packages_content_staff_and_export_csv(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'admin']);
        $this->actingAs($admin);

        // 1. Create Service & verify on /services
        $this->post('/admin/services', [
            'title' => 'Outdoor Canopy & Lighting',
            'category' => 'Production',
            'description' => 'Custom outdoor marquee and ambient lighting setup.',
            'is_published' => '1',
            'image_file' => UploadedFile::fake()->image('canopy.jpg', 900, 600),
        ])->assertRedirect('/admin/services');
        $this->get('/services')->assertSee('Outdoor Canopy & Lighting');

        // 2. Create Package & verify on /packages
        $this->post('/admin/packages', [
            'name' => 'Signature Wedding Package',
            'eyebrow' => 'FULL COORDINATION',
            'pricing_label' => 'PKR 250,000',
            'summary' => 'Complete planning and on-site execution.',
            'is_published' => '1',
        ])->assertRedirect('/admin/packages');
        $this->get('/packages')->assertSee('Signature Wedding Package')->assertSee('PKR 250,000');

        // 3. Update Homepage Content & verify on /
        $this->put('/admin/content', [
            'hero_eyebrow' => 'GILGIT PREMIER EVENT STUDIO',
            'hero_subtitle' => 'Tailored celebrations in Gilgit-Baltistan.',
            'hero_trust' => 'Thoughtful planning & execution',
            'promo_eyebrow' => 'START TODAY',
            'promo_title' => 'Let us craft your next celebration.',
            'promo_cta_text' => 'Request a Quote',
        ])->assertRedirect();
        $this->get('/')->assertSee('GILGIT PREMIER EVENT STUDIO')->assertSee('Request a Quote');

        // 4. Create Staff account & verify role-based permission
        $this->post('/admin/staff', [
            'name' => 'Bilal Staff',
            'email' => 'bilal@eventbrightos.local',
            'password' => 'Password123',
            'role' => 'staff',
        ])->assertRedirect();

        $staff = User::where('email', 'bilal@eventbrightos.local')->firstOrFail();
        $this->actingAs($staff)->get('/admin/inquiries')->assertStatus(200);
        $this->actingAs($staff)->get('/admin/staff')->assertStatus(403);

        // 5. Export Inquiries CSV
        Inquiry::create([
            'name' => 'Lead One',
            'phone' => '0310 9436724',
            'email' => 'lead@example.com',
            'event_type' => 'Weddings',
            'event_location' => 'Gilgit',
            'message' => 'Test inquiry.',
            'status' => 'pending',
        ]);

        $export = $this->actingAs($admin)->get('/admin/inquiries/export');
        $export->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('Content-Type'));
    }
}
