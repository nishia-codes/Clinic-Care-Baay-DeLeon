<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DummyJsonService
{
    /**
     * Fetch 10 products from DummyJSON using config/services.php,
     * timeouts, retries, and a 10-minute cache.
     *
     * @return array<int, array{id: int, name: string, price: float|int}>
     */
    public function getProducts(int $limit = 10): array
    {
        $limit = max(1, min($limit, 10));
        $cacheKey = "dummyjson.products.{$limit}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($limit) {
            $baseUrl = rtrim((string) config('services.dummyjson.base_url'), '/');

            if ($baseUrl === '') {
                Log::error('DummyJSON base URL is missing in config/services.php.');
                throw new RuntimeException('Product service is temporarily unavailable.', 503);
            }

            try {
                $response = Http::baseUrl($baseUrl)
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(10)
                    ->retry(2, 200)
                    ->get('/products', [
                        'limit' => $limit,
                        'select' => 'id,title,price',
                    ]);
            } catch (ConnectionException $e) {
                Log::error('DummyJSON connection failed.', [
                    'base_url' => $baseUrl,
                    'message' => $e->getMessage(),
                ]);

                throw new RuntimeException('Product service connection failed. Please try again later.', 503, $e);
            }

            if ($response->failed()) {
                Log::warning('DummyJSON returned an unsuccessful response.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException('Unable to retrieve products from the external API at this time.', 502);
            }

            $products = collect($response->json('products', []))
                ->take($limit)
                ->map(fn (array $item): array => [
                    'id' => (int) ($item['id'] ?? 0),
                    'name' => (string) ($item['title'] ?? ''),
                    'price' => $item['price'] ?? 0,
                ])
                ->values()
                ->all();

            return $products;
        });
    }
}