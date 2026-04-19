<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenFoodFactsService
{
    private const BASE_URL = 'https://world.openfoodfacts.org/api/v2/product';

    /**
     * Lookup produk berdasarkan barcode dari Open Food Facts API.
     * Mengembalikan array data produk, atau null jika tidak ditemukan.
     */
    public function lookup(string $barcode): ?array
    {
        try {
            $response = Http::timeout(5)
                ->get(self::BASE_URL . "/{$barcode}.json");

            if ($response->failed()) {
                return null;
            }

            $data = $response->json();

            if (($data['status'] ?? 0) !== 1) {
                return null;
            }

            $product = $data['product'] ?? [];

            return [
                'nama_produk' => $product['product_name'] ?? null,
                'brand'       => $product['brands'] ?? null,
                'jenis'       => $product['categories'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::warning('OpenFoodFacts lookup gagal: ' . $e->getMessage(), [
                'barcode' => $barcode,
            ]);
            return null;
        }
    }
}
