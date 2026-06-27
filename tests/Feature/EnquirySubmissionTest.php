<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\SellerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquirySubmissionTest extends TestCase
{
    use RefreshDatabase;

    private $property;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Apartment',
            'slug' => 'apartment',
            'type' => 'residential',
            'icon' => 'home',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $seller = User::create([
            'name' => 'Host User',
            'email' => 'host@example.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'phone' => '9000000000',
        ]);

        $sellerProfile = SellerProfile::create([
            'user_id' => $seller->id,
            'business_name' => 'Host Agency',
            'kyc_status' => 'approved',
        ]);

        $this->property = Property::create([
            'seller_profile_id' => $sellerProfile->id,
            'category_id' => $category->id,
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
    }

    public function test_guest_can_submit_enquiry(): void
    {
        $response = $this->post("/properties/{$this->property->id}/enquiry", [
            'name' => 'Visitor John',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'message' => 'I would like to rent this flat, please contact.',
        ]);

        $response->assertStatus(302); // redirects back
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'property_id' => $this->property->id,
            'name' => 'Visitor John',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'message' => 'I would like to rent this flat, please contact.',
        ]);
    }
}
