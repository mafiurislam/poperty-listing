<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\ChatRepositoryInterface;
use App\Repositories\ChatRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ChatRepositoryInterface::class, ChatRepository::class);
    }

    public function boot(): void
    {
        // Share site settings globally with all views using a view composer
        view()->composer('*', function ($view) {
            $defaults = [
                'site_name' => 'Banglar Bariwala',
                'site_tagline' => 'Bengal\'s Premium Property Listing Portal',
                'site_font' => 'Inter',
                'logo_width' => '180',
                'logo_height' => '45',
                'header_bg_color' => '#003333',
                'footer_bg_color' => '#003333',
                'body_bg_color' => '#004d4d',
                'primary_color' => '#00cc99',
                'secondary_color' => '#00b386',
                'button_color' => '#00cc99',
                'button_hover_color' => '#00b386',
                'link_color' => '#00cc99',
                'hover_color' => '#00b386',
                'card_bg_color' => '#006666',
                'border_color' => '#008080',
                'text_color' => '#FFFFFF',
                'company_name' => 'Banglar Bariwala Group',
                'contact_phone' => '+91 (33) 4001-5002',
                'whatsapp_number' => '+919876543210',
                'contact_email' => 'support@banglarbariwala.com',
                'office_address' => 'Salt Lake Sector V, Kolkata, India',
                'footer_contact_title' => 'Contact Us',
                'working_hours' => 'Mon - Sat: 9:00 AM - 6:00 PM',
                'google_map_link' => '',
                'footer_contact_enabled' => '1',
                'footer_text_color' => '#cbd5e1',
                'footer_link_color' => '#00cc99'
            ];

            $settings = [];
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::pluck('value', 'key')->all();
            }

            $view->with('siteSettings', array_merge($defaults, $settings));
        });
    }
}
