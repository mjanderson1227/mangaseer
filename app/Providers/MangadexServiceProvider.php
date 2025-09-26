<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Foundation\Application;
use OpenAPI\Client\Api\MangaApi;
use GuzzleHttp\Client;
use OpenAPI\Client\Api\CoverApi;
use OpenAPI\Client\Api\RatingApi;
use OpenAPI\Client\Api\ChapterApi;

class MangadexServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $client = new Client([
            'base_uri' => 'https://api.mangadex.org/',
            'timeout'  => 10.0,
            'allow_redirects' => true,
        ]);

        $this->app->singleton(MangaApi::class, function () use ($client) {
            return new MangaApi($client);
        });

        $this->app->singleton(CoverApi::class, function () use ($client) {
            return new CoverApi($client);
        });

        $this->app->singleton(RatingApi::class, function () use ($client) {
            return new RatingApi($client);
        });

        $this->app->singleton(ChapterApi::class, function () use ($client) {
            return new ChapterApi($client);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
