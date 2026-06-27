<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\SellerProfile;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyListingTest extends TestCase
{
    use RefreshDatabase;

    private $seller;
    private $sellerProfile;
    private $category;
    private $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create category
        $this->category = Category::create([
            'name' => 'Apartment',
            'slug' => 'apartment',
            'type' => 'residential',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Create seller
        $this->seller = User::create([
            'name' => 'Host User',
            'email' => 'host@example.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'phone' => '9000000000',
        ]);

        $this->sellerProfile = SellerProfile::create([
            'user_id' => $this->seller->id,
            'business_name' => 'Host Agency',
            'kyc_status' => 'approved',
            'membership_status' => 'approved',
        ]);

        // Create super admin
        $this->admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@banglarbariwala.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'phone' => '9999999999',
        ]);
    }

    public function test_guest_can_browse_properties(): void
    {
        // Create an approved property listing
        Property::create([
            'seller_profile_id' => $this->sellerProfile->id,
            'category_id' => $this->category->id,
            'title' => 'Sample Flat',
            'slug' => 'sample-flat',
            'description' => 'Test description',
            'price' => 12000,
            'listing_type' => 'rent',
            'area' => 1000,
            'area_unit' => 'sqft',
            'address' => 'Salt Lake',
            'city' => 'Kolkata',
            'status' => 'approved',
        ]);

        // Create a pending property listing (should NOT be visible to guests)
        Property::create([
            'seller_profile_id' => $this->sellerProfile->id,
            'category_id' => $this->category->id,
            'title' => 'Secret Flat',
            'slug' => 'secret-flat',
            'description' => 'A pending property description',
            'price' => 18000,
            'listing_type' => 'rent',
            'area' => 1200,
            'area_unit' => 'sqft',
            'address' => 'Jadavpur',
            'city' => 'Kolkata',
            'status' => 'pending_payment',
        ]);

        $response = $this->get('/properties');
        $response->assertStatus(200);
        $response->assertSee('Sample Flat');
        $response->assertDontSee('Secret Flat');
    }

    public function test_seller_can_post_property_and_submit_payment(): void
    {
        $this->actingAs($this->seller);

        $response = $this->get('/seller/properties/create');
        $response->assertStatus(200);

        // Upload images mock
        Storage::fake('public');
        $file = UploadedFile::fake()->image('property.jpg');

        // Post property
        $postResponse = $this->post('/seller/properties', [
            'title' => 'Verified flat for Sale',
            'description' => 'This is a verified listing description.',
            'category_id' => $this->category->id,
            'price' => 5000000,
            'listing_type' => 'sale',
            'area' => 1500,
            'area_unit' => 'sqft',
            'bedrooms' => 3,
            'bathrooms' => 3,
            'address' => 'Action Area 1',
            'city' => 'Kolkata',
            'images' => [$file],
        ]);

        $property = Property::where('title', 'Verified flat for Sale')->first();
        $this->assertNotNull($property);
        $this->assertEquals('pending_payment', $property->status);

        // Redirects to payment page
        $postResponse->assertRedirect(route('seller.properties.pay', $property->id));

        // Submit payment proof screenshot
        $paymentFile = UploadedFile::fake()->image('payment.jpg');
        $payResponse = $this->post(route('seller.properties.submit-payment', $property->id), [
            'payment_screenshot' => $paymentFile,
        ]);

        $payResponse->assertRedirect(route('seller.dashboard'));
        
        $property->refresh();
        $this->assertEquals('payment_submitted', $property->status);
        $this->assertNotNull($property->payment_screenshot);
    }

    public function test_admin_can_approve_or_reject_property(): void
    {
        // Create property in payment_submitted state
        $property = Property::create([
            'seller_profile_id' => $this->sellerProfile->id,
            'category_id' => $this->category->id,
            'title' => 'Awaiting Approval Flat',
            'slug' => 'awaiting-approval-flat',
            'description' => 'Inspection description',
            'price' => 20000,
            'listing_type' => 'rent',
            'area' => 1100,
            'area_unit' => 'sqft',
            'address' => 'Salt Lake',
            'city' => 'Kolkata',
            'status' => 'payment_submitted',
            'payment_screenshot' => '/storage/payments/pay_1.jpg',
        ]);

        // Login as Super Admin
        $this->actingAs($this->admin);

        // Inspect Page
        $inspectResponse = $this->get(route('admin.properties.inspect', $property->id));
        $inspectResponse->assertStatus(200);
        $inspectResponse->assertSee('Awaiting Approval Flat');
        $inspectResponse->assertSee('Verification Details');

        // Approve property
        $verifyResponse = $this->post(route('admin.properties.verify', $property->id), [
            'status' => 'approved',
        ]);

        $verifyResponse->assertRedirect(route('admin.dashboard'));
        $property->refresh();
        $this->assertEquals('approved', $property->status);

        // Reject property
        $property->update(['status' => 'payment_submitted']);
        $rejectResponse = $this->post(route('admin.properties.verify', $property->id), [
            'status' => 'rejected',
            'admin_remarks' => 'UPI transaction reference ID not visible in screenshot.',
        ]);

        $rejectResponse->assertRedirect(route('admin.dashboard'));
        $property->refresh();
        $this->assertEquals('rejected', $property->status);
        $this->assertEquals('UPI transaction reference ID not visible in screenshot.', $property->admin_remarks);
    }
}
