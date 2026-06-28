<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    private $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create super admin
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@banglarbariwala.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '9999999999',
        ]);
    }

    public function test_guest_cannot_access_website_settings(): void
    {
        $response = $this->get(route('admin.settings'));
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_settings_page(): void
    {
        $this->actingAs($this->admin);

        // Seed some defaults
        Setting::set('site_name', 'Test Bariwala');
        Setting::set('site_tagline', 'Test Tagline');

        $response = $this->get(route('admin.settings'));
        $response->assertStatus(200);
        $response->assertSee('Test Bariwala');
        $response->assertSee('Test Tagline');
    }

    public function test_admin_can_update_website_settings_and_branding(): void
    {
        $this->actingAs($this->admin);

        Storage::fake('public');
        $logoFile = UploadedFile::fake()->image('logo.png');
        $faviconFile = UploadedFile::fake()->image('favicon.png');

        $response = $this->post(route('admin.settings.update'), [
            'site_name' => 'Kolkata Homes',
            'site_tagline' => 'Find local rooms',
            'primary_color' => '#1E3A8A',
            'secondary_color' => '#3B82F6',
            'company_name' => 'Kolkata Homes Pvt Ltd',
            'contact_phone' => '+913340015000',
            'whatsapp_number' => '+919999999999',
            'contact_email' => 'support@kolkatahomes.com',
            'office_address' => 'Salt Lake Sector 5, Kolkata',
            'site_logo' => $logoFile,
            'site_favicon' => $faviconFile,
            'logo_width' => '150',
            'theme_header_bg' => '#000000',
            'theme_body_bg' => '#000000',
            'theme_footer_bg' => '#000000',
            'theme_text_color' => '#FFFFFF',
            'theme_button_bg' => '#660033',
            'theme_button_hover' => '#7A003D',
            'theme_link_color' => '#FFFFFF',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // Check settings in DB
        $this->assertEquals('Kolkata Homes', Setting::get('site_name'));
        $this->assertEquals('Find local rooms', Setting::get('site_tagline'));
        $this->assertEquals('#1E3A8A', Setting::get('primary_color'));
        $this->assertEquals('#3B82F6', Setting::get('secondary_color'));
        $this->assertEquals('support@kolkatahomes.com', Setting::get('contact_email'));

        // Check file storage paths updated
        $this->assertNotNull(Setting::get('site_logo'));
        $this->assertStringContainsString('/storage/branding/site_logo_', Setting::get('site_logo'));
        $this->assertNotNull(Setting::get('site_favicon'));
    }
}
