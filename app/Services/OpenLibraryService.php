<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin wrapper around the public Open Library Search API.
 *
 * Docs: https://openlibrary.org/dev/docs/api/search
 * No API key is required.
 */
class OpenLibraryService
{
    protected string $endpoint = 'https://openlibrary.org/search.json';

    /**
     * Search Open Library and return a normalised, view-friendly array.
     *
     * Results are cached for 30 minutes so repeated home-page loads do not
     * hammer the external API, and the call is wrapped in try/catch so a
     * network failure never breaks the page.
     *
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query, int $limit = 6): array
    {
        $query = trim($query);

        if ($query === '') {
            return [];
        }

        $cacheKey = 'openlibrary:' . md5(strtolower($query) . ":{$limit}");

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($query, $limit) {
            try {
                $response = Http::timeout(8)->get($this->endpoint, [
                    'q'      => $query,
                    'limit'  => $limit,
                    'fields' => 'key,title,author_name,first_publish_year,cover_i',
                ]);

                if (! $response->successful()) {
                    return [];
                }

                return collect($response->json('docs', []))
                    ->map(fn ($doc) => $this->normalise($doc))
                    ->all();
            } catch (\Throwable $e) {
                Log::warning('Open Library API request failed: ' . $e->getMessage());

                return [];
            }
        });
    }

    /**
     * Map a raw Open Library document into the fields our views need.
     *
     * @param  array<string, mixed>  $doc
     * @return array<string, mixed>
     */
    protected function normalise(array $doc): array
    {
        $coverId = $doc['cover_i'] ?? null;

        return [
            'title'     => $doc['title'] ?? 'Untitled',
            'authors'   => isset($doc['author_name']) ? implode(', ', $doc['author_name']) : 'Unknown author',
            'published' => $doc['first_publish_year'] ?? null,
            'thumbnail' => $coverId ? "https://covers.openlibrary.org/b/id/{$coverId}-M.jpg" : null,
            'info_link' => isset($doc['key']) ? "https://openlibrary.org{$doc['key']}" : null,
        ];
    }
}
