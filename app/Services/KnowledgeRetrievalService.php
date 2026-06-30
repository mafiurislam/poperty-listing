<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class KnowledgeRetrievalService
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Retrieve matching context based on user question keywords.
     */
    public function retrieveContext(string $query): string
    {
        // 1. Search database records using keyword indices
        $matches = $this->searchService->search($query);

        // 2. Fetch basic fallback coordinates
        $siteName = Setting::get('site_name', 'Banglar Bariwala');
        $phone = Setting::get('contact_phone', '+91 (33) 4001-5002');
        $whatsapp = Setting::get('whatsapp_number', '+919876543210');
        $email = Setting::get('contact_email', 'support@banglarbariwala.com');
        $address = Setting::get('office_address', 'Salt Lake Sector V, Kolkata, India');
        $businessHours = Setting::get('business_hours', '9 AM - 6 PM, Monday - Saturday');

        $context = "Website Branding & Information:\n";
        $context .= "- Website Name: {$siteName}\n";
        $context .= "- Phone Contact: {$phone}\n";
        $context .= "- WhatsApp Number: {$whatsapp}\n";
        $context .= "- Support Email: {$email}\n";
        $context .= "- Office Address: {$address}\n";
        $context .= "- Business Hours: {$businessHours}\n\n";

        // 3. Assemble retrieved chunks
        if ($matches->count() > 0) {
            $context .= "Matched Search Chunks from Site Database:\n";
            foreach ($matches as $index => $match) {
                $num = $index + 1;
                $context .= "--- MATCH CHUNK {$num} (Source: {$match->source_type}) ---\n";
                $context .= "Title: {$match->title}\n";
                $context .= "Content:\n{$match->content}\n\n";
            }
        } else {
            $context .= "No specific matching property listings or FAQ records were found in the database. Instruct the user to search using filters on the home/browse page or contact office support directly.\n";
        }

        return $context;
    }
}
