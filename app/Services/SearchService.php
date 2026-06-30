<?php

namespace App\Services;

use App\Models\KnowledgeIndex;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class SearchService
{
    /**
     * Search knowledge indices and rank by keyword relevance score.
     */
    public function search(string $query): Collection
    {
        $cleanQuery = strtolower(trim($query));
        if (empty($cleanQuery)) {
            return collect();
        }

        $cacheKey = 'rag_search_query_' . md5($cleanQuery);

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($cleanQuery) {
            $keywords = $this->extractKeywords($cleanQuery);
            if (empty($keywords)) {
                return collect();
            }

            // Fetch candidates matching at least one keyword
            $candidates = KnowledgeIndex::where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('searchable_text', 'like', '%' . $word . '%');
                }
            })->get();

            // Perform simple term frequency scoring
            $scored = $candidates->map(function ($item) use ($keywords) {
                $score = 0;
                $text = $item->searchable_text;
                
                foreach ($keywords as $word) {
                    // Match occurrences of keyword
                    $occurrences = substr_count($text, $word);
                    if ($occurrences > 0) {
                        // Give extra weight to matches in the title
                        $titleWeight = str_contains(strtolower($item->title), $word) ? 5 : 1;
                        $score += ($occurrences * $titleWeight);
                    }
                }
                
                $item->relevance_score = $score;
                return $item;
            });

            // Filter records with zero match score and sort descending
            return $scored->filter(function ($item) {
                return $item->relevance_score > 0;
            })->sortByDesc('relevance_score')
              ->take(5)
              ->values();
        });
    }

    /**
     * Extract alphanumeric keywords, ignoring small stop words.
     */
    protected function extractKeywords(string $query): array
    {
        // Strip non-alphanumeric chars (retaining spaces)
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', '', $query);
        $words = explode(' ', $clean);

        $stopWords = [
            'is', 'a', 'the', 'in', 'to', 'for', 'of', 'and', 'or', 'with', 'at', 'on', 'by', 'an', 'this', 'that', 'from',
            'কি', 'কোথায়', 'কত', 'আছে', 'না', 'হ্যাঁ', 'এবং', 'বা', 'এর', 'কে', 'হবে', 'করতে', 'জন্য'
        ];

        $filtered = array_filter($words, function ($word) use ($stopWords) {
            $word = trim($word);
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });

        return array_values(array_unique($filtered));
    }
}
