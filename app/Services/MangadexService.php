<?php

namespace App\Services;

use OpenAPI\Client\Api\MangaApi;

class MangadexService
{
    const RESULTS_PER_PAGE = 10;

    /**
     * Create a new class instance.
     */
    public function __construct(
        protected MangaApi $mangaApi,
    ) {}

    /**
     * Search for manga by title.
     * @param string $title
     * @param int $page
     * @return array<
     */
    public function searchManga(string $title, int $page = 0): ?array
    {
        $response = $this->mangaApi->getSearchManga(
            limit: self::RESULTS_PER_PAGE,
            title: $title,
            offset: $page * self::RESULTS_PER_PAGE
        );

        return $response->getData();
    }
}
