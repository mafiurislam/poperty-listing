<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\SellerProfile;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories
        $categories = [
            [
                'name' => 'Apartments & Flats',
                'slug' => 'apartments-flats',
                'icon' => 'building-office',
                'type' => 'residential',
                'description' => 'Modern apartments, high-rise flats, and studio residences.',
                'image' => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800&auto=format&fit=crop',
                'sort_order' => 1
            ],
            [
                'name' => 'Independent Houses & Villas',
                'slug' => 'houses-villas',
                'icon' => 'home',
                'type' => 'residential',
                'description' => 'Luxury villas, independent homes, and duplex estates.',
                'image' => 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=800&auto=format&fit=crop',
                'sort_order' => 2
            ],
            [
                'name' => 'Commercial Offices & Shops',
                'slug' => 'commercial-spaces',
                'icon' => 'briefcase',
                'type' => 'commercial',
                'description' => 'Sleek workspaces, office complexes, retail storefronts, and showrooms.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&auto=format&fit=crop',
                'sort_order' => 3
            ],
            [
                'name' => 'Plots & Land',
                'slug' => 'plots-land',
                'icon' => 'map',
                'type' => 'land',
                'description' => 'Residential plots, commercial lands, and investment layouts.',
                'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&auto=format&fit=crop',
                'sort_order' => 4
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::create($cat);
        }

        // 2. Seed Users & Profiles
        // Super Admin
        User::create([
            'name' => 'Banglar Admin',
            'email' => 'admin@banglarbariwala.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '+919876543210',
            'is_active' => true,
        ]);

        // Regular Seller
        $sellerUser1 = User::create([
            'name' => 'Bimal Mukherjee',
            'email' => 'bimal@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '+919001002003',
            'is_active' => true,
        ]);

        $sellerProfile1 = SellerProfile::create([
            'user_id' => $sellerUser1->id,
            'business_name' => 'Mukherjee Realty & Co.',
            'bio' => 'Serving Kolkata and nearby areas with trusted real estate services for over 10 years.',
            'aadhar_number' => '123456789012',
            'pan_number' => 'ABCDE1234F',
            'kyc_status' => 'approved',
            'membership_status' => 'pending',
            'whatsapp_number' => '+919001002003',
            'website' => 'https://mukherjeerealty.com'
        ]);

        // Premium/Verified Seller
        $sellerUser2 = User::create([
            'name' => 'Sulata Sen',
            'email' => 'sulata@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '+918001002004',
            'is_active' => true,
        ]);

        $sellerProfile2 = SellerProfile::create([
            'user_id' => $sellerUser2->id,
            'business_name' => 'Sen Heritage Properties',
            'bio' => 'Boutique real estate agency specializing in luxury flats and villa listings in South Kolkata.',
            'aadhar_number' => '987654321098',
            'pan_number' => 'XYZWR4321A',
            'kyc_status' => 'approved',
            'membership_status' => 'approved',
            'membership_approved_at' => now(),
            'whatsapp_number' => '+918001002004',
            'website' => 'https://senheritage.com'
        ]);



        // 3. Seed Properties & Images
        $properties = [
            [
                'seller_profile_id' => $sellerProfile2->id,
                'category_id' => $categoryModels[0]->id, // Apartments
                'title' => 'Luxurious 3 BHK Flat in Salt Lake Sector V',
                'description' => 'A spacious, semi-furnished 3 BHK apartment featuring large windows, modern modular kitchen, separate servant quarters, and 24/7 security. Located in the heart of Salt Lake, close to major IT hubs, premium dining options, and shopping complexes.',
                'price' => 8500000.00, // 85 Lakh
                'status' => 'approved',
                'listing_type' => 'sale',
                'area' => 1550.00,
                'area_unit' => 'sqft',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'parking' => 1,
                'address' => 'BJ Block, Sector II, Salt Lake City',
                'city' => 'Kolkata',
                'locality' => 'Salt Lake',
                'state' => 'West Bengal',
                'is_featured' => true,
                'features' => ['Wifi', 'Security Lift', '24/7 Water Supply', 'Power Backup', 'Gym', 'Gated Community'],
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&auto=format&fit=crop',
                ]
            ],
            [
                'seller_profile_id' => $sellerProfile2->id,
                'category_id' => $categoryModels[1]->id, // Villas
                'title' => 'Stunning 4 BHK Bungalow in New Town',
                'description' => 'A gorgeous independent villa with a private lawn, personal parking spaces, terrace access, and top-of-the-line fittings. This eco-friendly house comes equipped with solar panels and rainwater harvesting system.',
                'price' => 17500000.00, // 1.75 Cr
                'status' => 'approved',
                'listing_type' => 'sale',
                'area' => 2800.00,
                'area_unit' => 'sqft',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'parking' => 2,
                'address' => 'Action Area 1C, New Town',
                'city' => 'Kolkata',
                'locality' => 'New Town',
                'state' => 'West Bengal',
                'is_featured' => true,
                'features' => ['Private Garden', 'Security Lift', 'Power Backup', 'Gym', '24/7 Water Supply', 'Gated Community'],
                'images' => [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&auto=format&fit=crop',
                ]
            ],
            [
                'seller_profile_id' => $sellerProfile1->id,
                'category_id' => $categoryModels[0]->id, // Apartments
                'title' => 'Cozy 2 BHK Flat Near Jadavpur University',
                'description' => 'Ideal for students, professionals, or small families. This 2 BHK apartment is located within walking distance of Jadavpur Station and University. It has excellent public transport connectivity and a calm residential neighborhood.',
                'price' => 18000.00, // Rent
                'status' => 'approved',
                'listing_type' => 'rent',
                'area' => 850.00,
                'area_unit' => 'sqft',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'parking' => 0,
                'address' => 'Raja SC Mullick Road, Jadavpur',
                'city' => 'Kolkata',
                'locality' => 'Jadavpur',
                'state' => 'West Bengal',
                'is_featured' => false,
                'features' => ['24/7 Water Supply', 'Intercom', 'Cable TV Connection'],
                'images' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800&auto=format&fit=crop',
                ]
            ],
            [
                'seller_profile_id' => $sellerProfile1->id,
                'category_id' => $categoryModels[2]->id, // Commercial
                'title' => 'Furnished Office Space in Sector V',
                'description' => 'Ready-to-move-in commercial office space equipped with 20 workstations, a manager cabin, a conference room, server room, and an executive cafeteria. Located in a premium IT park with central air conditioning and high-speed elevators.',
                'price' => 65000.00, // Rent per month
                'status' => 'approved',
                'listing_type' => 'rent',
                'area' => 1200.00,
                'area_unit' => 'sqft',
                'bedrooms' => null,
                'bathrooms' => 2,
                'parking' => 1,
                'address' => 'Block EP & GP, Sector V, Salt Lake',
                'city' => 'Kolkata',
                'locality' => 'Salt Lake',
                'state' => 'West Bengal',
                'is_featured' => false,
                'features' => ['Wifi', 'Security Lift', 'Power Backup', 'Fire Alarm', 'Air Conditioning'],
                'images' => [
                    'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800&auto=format&fit=crop',
                ]
            ]
        ];

        foreach ($properties as $propData) {
            $images = $propData['images'];
            unset($propData['images']);
            $propData['slug'] = Str::slug($propData['title']);

            $prop = Property::create($propData);

            // Add images
            foreach ($images as $index => $url) {
                PropertyImage::create([
                    'property_id' => $prop->id,
                    'image_path' => $url,
                    'is_main' => ($index === 0),
                    'sort_order' => $index,
                ]);
            }
        }

        // 4. Seed settings (Demo QR Code & Branding/Contact settings)
        Setting::set('payment_qr_code', 'https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg');
        Setting::set('site_name', 'Banglar Bariwala');
        Setting::set('site_tagline', "Bengal's Premium Property Listing Portal");
        Setting::set('primary_color', '#059669');
        Setting::set('secondary_color', '#10b981');
        Setting::set('company_name', 'Banglar Bariwala');
        Setting::set('contact_phone', '+91 (33) 4001-5002');
        Setting::set('whatsapp_number', '+919876543210');
        Setting::set('contact_email', 'support@banglarbariwala.com');
        Setting::set('office_address', 'Salt Lake Sector V, Kolkata, India');
        Setting::set('theme_header_bg', '#000000');
        Setting::set('theme_body_bg', '#000000');
        Setting::set('theme_footer_bg', '#000000');
        Setting::set('theme_text_color', '#FFFFFF');
        Setting::set('theme_button_bg', '#660033');
        Setting::set('theme_button_hover', '#7A003D');
        Setting::set('theme_link_color', '#FFFFFF');
        Setting::set('logo_width', '150');
    }
}
