<?php

namespace App\Jobs;

use App\Models\Property;
use App\Models\KnowledgeBase;
use App\Models\Setting;
use App\Models\KnowledgeIndex;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReindexKnowledgeBaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('RAG AI Chatbot: Starting knowledge base reindexing process...');

        try {
            // 1. Clear existing search indices
            KnowledgeIndex::truncate();

            // 2. Index Approved Properties
            $properties = Property::with(['sellerProfile', 'category'])
                ->where('status', 'approved')
                ->get();

            foreach ($properties as $property) {
                $features = is_array($property->features) ? implode(', ', $property->features) : '';
                $priceStr = $property->formatted_price;
                
                $title = "Property: {$property->title}";
                
                $content = "Property Listing Details:\n"
                         . "- Title: {$property->title}\n"
                         . "- Category: " . ($property->category->name ?? 'Residential') . "\n"
                         . "- Listing Type: For " . ucfirst($property->listing_type) . "\n"
                         . "- Price: {$priceStr}\n"
                         . "- Bedrooms: {$property->bedrooms}\n"
                         . "- Bathrooms: {$property->bathrooms}\n"
                         . "- Parking spaces: {$property->parking}\n"
                         . "- Area size: {$property->area} {$property->area_unit}\n"
                         . "- Location: Address is {$property->address}, locality: {$property->locality}, City: {$property->city}, State: {$property->state}\n"
                         . "- Features/Amenities: {$features}\n"
                         . "- Seller business name: " . ($property->sellerProfile->business_name ?? 'Bariwala Landlord') . "\n"
                         . "- Description: {$property->description}";

                $searchableText = strtolower($title . ' ' . $content . ' ' . $property->city . ' ' . $property->locality . ' ' . $property->listing_type);

                KnowledgeIndex::create([
                    'source_type' => 'property',
                    'source_id' => $property->id,
                    'title' => $title,
                    'content' => $content,
                    'searchable_text' => $searchableText
                ]);
            }

            Log::info("RAG AI Chatbot: Indexed {$properties->count()} properties.");

            // 3. Index Custom Knowledge Base Docs / FAQs
            $docs = KnowledgeBase::all();
            foreach ($docs as $doc) {
                $title = "FAQ: {$doc->title}";
                $content = "Frequently Asked Question / Knowledge Info:\n"
                         . "- Title: {$doc->title}\n"
                         . "- Answer: {$doc->content}";

                $searchableText = strtolower($title . ' ' . $content);

                KnowledgeIndex::create([
                    'source_type' => 'knowledge_base',
                    'source_id' => $doc->id,
                    'title' => $title,
                    'content' => $content,
                    'searchable_text' => $searchableText
                ]);
            }

            Log::info("RAG AI Chatbot: Indexed {$docs->count()} FAQ documents.");

            // 4. Index CMS Pages & Dynamic settings (Contact / About / Business details)
            $siteName = Setting::get('site_name', 'Banglar Bariwala');
            $siteTagline = Setting::get('site_tagline', 'Bengal\'s Premium Property Listing Portal');
            $phone = Setting::get('contact_phone', '+91 (33) 4001-5002');
            $whatsapp = Setting::get('whatsapp_number', '+919876543210');
            $email = Setting::get('contact_email', 'support@banglarbariwala.com');
            $address = Setting::get('office_address', 'Salt Lake Sector V, Kolkata, India');
            $businessHours = Setting::get('business_hours', '9 AM - 6 PM, Monday - Saturday');
            $companyName = Setting::get('company_name', 'Banglar Bariwala Group');

            $cmsTitle = "Company Profile, Contact Information and Office Timing";
            $cmsContent = "Portal Corporate Profile and Support contacts:\n"
                        . "- Portal Site Name: {$siteName}\n"
                        . "- Slogan/Tagline: {$siteTagline}\n"
                        . "- Corporate Name: {$companyName}\n"
                        . "- Helpdesk Phone Line: {$phone}\n"
                        . "- Direct WhatsApp Support: {$whatsapp}\n"
                        . "- Support Email Inbox: {$email}\n"
                        . "- Corporate Head Office: {$address}\n"
                        . "- Support Business Hours: {$businessHours}";

            $searchableText = strtolower($cmsTitle . ' ' . $cmsContent . ' contact address email timing hours');

            KnowledgeIndex::create([
                'source_type' => 'cms',
                'source_id' => null,
                'title' => $cmsTitle,
                'content' => $cmsContent,
                'searchable_text' => $searchableText
            ]);

            Log::info('RAG AI Chatbot: Knowledge base reindexing completed successfully.');
        } catch (\Exception $e) {
            Log::error('RAG AI Chatbot: Reindexing failed. Exception: ' . $e->getMessage());
            throw $e;
        }
    }
}
