<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingCrudTest extends TestCase
{
    use RefreshDatabase, WithoutMiddleware;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->adminUser = User::factory()->create([
            'email' => 'admin@test.com',
        ]);
    }

    public function test_can_access_settings_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
        $response->assertViewHas('settings');
    }

    public function test_can_store_text_settings(): void
    {
        $data = [
            'site_name' => 'Test Store Name',
            'site_email' => 'test@store.com',
            'site_phone' => '+62 812 3456 7890',
            'site_address' => 'Jakarta, Indonesia',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', $data);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Settings updated successfully.']);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'Test Store Name',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_email',
            'value' => 'test@store.com',
        ]);
    }

    public function test_can_store_hero_section_settings(): void
    {
        $data = [
            'hero_headline' => 'New Headline',
            'hero_subheadline' => 'New Subheadline',
            'hero_cta_text' => 'Buy Now',
            'hero_cta_link' => '/shop',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', $data);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Settings updated successfully.']);

        $this->assertDatabaseHas('settings', [
            'key' => 'hero_headline',
            'value' => 'New Headline',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'hero_subheadline',
            'value' => 'New Subheadline',
        ]);
    }

    public function test_can_upload_hero_background_image(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('hero-bg.jpg', 1920, 1080);

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', [
            'hero_bg' => $image,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Hero background updated.']);

        $this->assertDatabaseHas('settings', [
            'key' => 'hero_bg',
            'type' => 'image',
        ]);

        $setting = Setting::where('key', 'hero_bg')->first();
        Storage::disk('public')->assertExists($setting->value);
    }

    public function test_can_upload_site_logo(): void
    {
        Storage::fake('public');

        $logo = UploadedFile::fake()->image('logo.png', 200, 200);

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', [
            'site_logo' => $logo,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Logo updated.']);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_logo',
            'type' => 'image',
        ]);

        $setting = Setting::where('key', 'site_logo')->first();
        Storage::disk('public')->assertExists($setting->value);
    }

    public function test_can_store_social_media_links(): void
    {
        $data = [
            'social_facebook' => 'facebook.com/motoracepro',
            'social_instagram' => 'instagram.com/motoracepro',
            'social_twitter' => 'twitter.com/motoracepro',
            'social_youtube' => 'youtube.com/c/motoracepro',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', $data);

        $response->assertStatus(200);

        foreach ($data as $key => $value) {
            $this->assertDatabaseHas('settings', [
                'key' => $key,
                'value' => $value,
            ]);
        }
    }

    public function test_can_store_footer_settings(): void
    {
        $data = [
            'footer_about' => 'Test footer about text',
            'footer_copyright' => '© 2026 Test Company',
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('settings', [
            'key' => 'footer_about',
            'value' => 'Test footer about text',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'footer_copyright',
            'value' => '© 2026 Test Company',
        ]);
    }

    public function test_can_store_store_locations(): void
    {
        $data = [
            'site_locations' => [
                [
                    'name' => 'Main Store',
                    'phone' => '+62 812 3456 7890',
                    'address' => 'Jakarta Main Street 123',
                    'map_url' => 'https://maps.google.com/?q=jakarta',
                ],
                [
                    'name' => 'Branch Bogor',
                    'phone' => '+62 813 9876 5432',
                    'address' => 'Bogor Branch Avenue 456',
                    'map_url' => 'https://maps.google.com/?q=bogor',
                ],
            ],
        ];

        $response = $this->actingAs($this->adminUser)->post('/admin/settings', $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_locations',
        ]);

        $setting = Setting::where('key', 'site_locations')->first();
        $locations = json_decode($setting->value, true);

        $this->assertCount(2, $locations);
        $this->assertEquals('Main Store', $locations[0]['name']);
        $this->assertEquals('Branch Bogor', $locations[1]['name']);
    }

    public function test_can_update_existing_settings(): void
    {
        // Create initial setting
        Setting::create([
            'key' => 'site_name',
            'value' => 'Original Name',
            'type' => 'text',
        ]);

        // Update setting
        $response = $this->actingAs($this->adminUser)->post('/admin/settings', [
            'site_name' => 'Updated Name',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'Updated Name',
        ]);

        $this->assertDatabaseMissing('settings', [
            'key' => 'site_name',
            'value' => 'Original Name',
        ]);
    }

    public function test_settings_page_loads_existing_values(): void
    {
        // Create some settings
        Setting::create(['key' => 'site_name', 'value' => 'Test Store', 'type' => 'text']);
        Setting::create(['key' => 'hero_headline', 'value' => 'Test Headline', 'type' => 'text']);

        $response = $this->actingAs($this->adminUser)->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertViewHas('settings', function ($settings) {
            return $settings['site_name'] === 'Test Store' && 
                   $settings['hero_headline'] === 'Test Headline';
        });
    }
}
