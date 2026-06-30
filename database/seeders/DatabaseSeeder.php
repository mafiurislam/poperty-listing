<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\SellerProfile;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Setting;
use App\Models\Translation;
use App\Models\KnowledgeBase;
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

        // 4. Seed settings (UPI QR Code and branding)
        Setting::set('payment_qr_code', 'https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg');
        Setting::set('site_name', 'Banglar Bariwala');
        Setting::set('site_tagline', 'Bengal\'s Premium Property Listing Portal');
        Setting::set('site_font', 'Inter');
        Setting::set('logo_width', '130');
        Setting::set('logo_height', '32');
        Setting::set('header_bg_color', '#003333');
        Setting::set('footer_bg_color', '#003333');
        Setting::set('body_bg_color', '#004d4d');
        Setting::set('primary_color', '#00cc99');
        Setting::set('secondary_color', '#00b386');
        Setting::set('button_color', '#00cc99');
        Setting::set('button_hover_color', '#00b386');
        Setting::set('link_color', '#00cc99');
        Setting::set('hover_color', '#00b386');
        Setting::set('card_bg_color', '#006666');
        Setting::set('border_color', '#008080');
        Setting::set('text_color', '#FFFFFF');
        Setting::set('company_name', 'Banglar Bariwala Group');
        Setting::set('contact_phone', '+91 (33) 4001-5002');
        Setting::set('whatsapp_number', '+919876543210');
        Setting::set('contact_email', 'support@banglarbariwala.com');
        Setting::set('office_address', 'Salt Lake Sector V, Kolkata, India');

        // 5. Seed translations
        $translations = [
            'nav_home' => ['en' => 'Home', 'bn' => 'হোম'],
            'nav_browse' => ['en' => 'Browse Properties', 'bn' => 'প্রপার্টি খুঁজুন'],
            'nav_rentals' => ['en' => 'Rentals', 'bn' => 'ভাড়া বাড়ি'],
            'nav_buy' => ['en' => 'Buy Property', 'bn' => 'ক্রয় করুন'],
            'nav_dashboard' => ['en' => 'Dashboard', 'bn' => 'ড্যাশবোর্ড'],
            'nav_logout' => ['en' => 'Log Out', 'bn' => 'লগ আউট'],
            'nav_login' => ['en' => 'Login', 'bn' => 'লগইন'],
            'nav_register' => ['en' => 'Register', 'bn' => 'রেজিস্ট্রেশন'],
            'hero_title' => ['en' => 'Find Your Dream Home in Bengal', 'bn' => 'বাংলায় আপনার স্বপ্নের ঠিকানা খুঁজুন'],
            'hero_subtitle' => ['en' => 'Connecting you with verified landlords and premium properties.', 'bn' => 'ভেরিফাইড বাড়িওয়ালা এবং প্রিমিয়াম প্রপার্টির নির্ভরযোগ্য মাধ্যম।'],
            'search_keyword_placeholder' => ['en' => 'Search by city, locality, title...', 'bn' => 'শহর, এলাকা বা নাম দিয়ে খুঁজুন...'],
            'search_type_rent' => ['en' => 'Rent', 'bn' => 'ভাড়া'],
            'search_type_buy' => ['en' => 'Buy', 'bn' => 'ক্রয়'],
            'search_btn' => ['en' => 'Search', 'bn' => 'খুঁজুন'],
            'featured_title' => ['en' => 'Featured Properties', 'bn' => 'বিশেষ প্রপার্টি সমূহ'],
            'featured_subtitle' => ['en' => 'Premium handpicked listings from top verified sellers', 'bn' => 'সেরা ভেরিহাইড বিক্রেতাদের প্রিমিয়াম প্রপার্টি সমূহ'],
            'latest_title' => ['en' => 'Latest Listings', 'bn' => 'নতুন প্রপার্টি সমূহ'],
            'latest_subtitle' => ['en' => 'Freshly listed homes and commercial spaces', 'bn' => 'নতুন যুক্ত হওয়া বাড়ি এবং বাণিজ্যিক স্পেস সমূহ'],
            'footer_text' => ['en' => 'Bengal\'s premium property listing portal. Connecting home seekers with verified hosts and real estate experts.', 'bn' => 'বাংলার প্রিমিয়াম প্রপার্টি লিস্টিং পোর্টাল। ভেরিহাইড বাড়িওয়ালাদের সাথে প্রপার্টি সন্ধানকারীদের সংযোগস্থল।'],
            'contact_us' => ['en' => 'Contact Us', 'bn' => 'যোগাযোগ করুন'],
            'quick_links' => ['en' => 'Quick Links', 'bn' => 'প্রয়োজনীয় লিঙ্ক'],
            'seller_program' => ['en' => 'Seller Program', 'bn' => 'বিক্রেতা প্রোগ্রাম'],
            'how_it_works' => ['en' => 'How it Works', 'bn' => 'যেভাবে কাজ করে'],
            'register_as_seller' => ['en' => 'Register as Seller', 'bn' => 'সেলার হিসেবে রেজিস্ট্রেশন করুন'],
            'host_login' => ['en' => 'Host Login', 'bn' => 'হোস্ট লগইন'],
            'price' => ['en' => 'Price', 'bn' => 'মূল্য'],
            'area' => ['en' => 'Area', 'bn' => 'এলাকা'],
            'bedrooms' => ['en' => 'Bedrooms', 'bn' => 'শোবার ঘর'],
            'bathrooms' => ['en' => 'Bathrooms', 'bn' => 'বাথরুম'],
            'parking' => ['en' => 'Parking', 'bn' => 'পার্কিং'],
            'view_details' => ['en' => 'View Details', 'bn' => 'বিস্তারিত দেখুন'],
            'enquiry_title' => ['en' => 'Contact Seller', 'bn' => 'বিক্রেতার সাথে যোগাযোগ করুন'],
            'enquiry_name' => ['en' => 'Your Name', 'bn' => 'আপনার নাম'],
            'enquiry_email' => ['en' => 'Your Email', 'bn' => 'আপনার ইমেল'],
            'enquiry_phone' => ['en' => 'Phone Number', 'bn' => 'ফোন নম্বর'],
            'enquiry_message' => ['en' => 'Message', 'bn' => 'বার্তা'],
            'enquiry_submit' => ['en' => 'Send Enquiry', 'bn' => 'অনুসন্ধান পাঠান']
        ];

        foreach ($translations as $key => $values) {
            foreach ($values as $locale => $val) {
                Translation::create([
                    'key' => $key,
                    'locale' => $locale,
                    'value' => $val
                ]);
            }
        }

        // Seed chatbot settings
        Setting::set('chatbot_enabled', '1');
        Setting::set('chatbot_name', 'Bariwala AI');
        Setting::set('chatbot_welcome_message_en', 'Hello! How can I assist you with West Bengal properties today?');
        Setting::set('chatbot_welcome_message_bn', 'হ্যালো! আজ আপনাকে কীভাবে সাহায্য করতে পারি?');
        Setting::set('chatbot_fallback_message_en', 'I am sorry, but I am currently experiencing connection difficulties. Please try again or call our support office.');
        Setting::set('chatbot_fallback_message_bn', 'আমি দুঃখিত, আমার সংযোগে সমস্যা হচ্ছে। অনুগ্রহ করে একটু পর চেষ্টা করুন বা সরাসরি আমাদের অফিসে যোগাযোগ করুন।');
        Setting::set('chatbot_suggested_questions', 'Show me 2 BHK flats, Under 30 Lakhs, Kolkata, Listing fee FAQ');
        Setting::set('chatbot_ai_provider', 'gemini');
        Setting::set('chatbot_ai_model', 'gemini-2.5-flash-lite');
        Setting::set('chatbot_logging_enabled', '1');

        // Seed custom FAQs in knowledge base
        KnowledgeBase::create([
            'title' => 'Property Listing Fee',
            'content' => 'The property listing fee is ₹1,000 per property. To publish your property, scan the UPI QR code on the payment page, upload a screenshot of your transaction, and submit. The Super Admin will review and approve it.'
        ]);

        KnowledgeBase::create([
            'title' => 'Verification Time',
            'content' => 'Property verification and payment screenshot audit typically takes between 1 to 2 hours during business hours (9 AM - 6 PM). Once approved, your listing goes live immediately.'
        ]);

        KnowledgeBase::create([
            'title' => 'How to register as seller',
            'content' => 'To register as a seller, click on "Register" in the top right menu of the header. Complete the signup form. All new registrations automatically create a Seller Profile.'
        ]);
    }
}
