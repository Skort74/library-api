<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenFoodFactsService
{
    private const BASE_URL = 'https://world.openfoodfacts.org/api/v2/product';

    // Data fallback untuk demo/pengujian lokal
    private const DEMO_DATA = [
        '8996001300108' => ['nama_produk' => 'Indomie Goreng',          'brand' => 'Indomie',       'jenis' => 'Mie Instan'],
        '8996001300023' => ['nama_produk' => 'Indomie Ayam Bawang',     'brand' => 'Indomie',       'jenis' => 'Mie Instan'],
        '8999007400014' => ['nama_produk' => 'Aqua 600ml',              'brand' => 'Aqua',          'jenis' => 'Air Mineral'],
        '8992388000019' => ['nama_produk' => 'Teh Botol Sosro 350ml',   'brand' => 'Sosro',         'jenis' => 'Minuman Teh'],
        '8999999100012' => ['nama_produk' => 'Indomie Goreng Special',  'brand' => 'Indomie',       'jenis' => 'Mie Instan'],
        '8999999200013' => ['nama_produk' => 'Aqua Botol 600ml',        'brand' => 'Aqua',          'jenis' => 'Air Mineral'],
        '8999999300014' => ['nama_produk' => 'Teh Botol Sosro',         'brand' => 'Sosro',         'jenis' => 'Minuman Teh'],
    ];

    public function lookup(string $barcode): ?array
    {
        // Coba ke Open Food Facts API dulu
        try {
            $response = Http::timeout(5)
                ->get(self::BASE_URL . "/{$barcode}.json");

            if ($response->successful()) {
                $data = $response->json();

                if (($data['status'] ?? 0) === 1) {
                    $product = $data['product'] ?? [];

                    if (!empty($product['product_name'])) {
                        return [
                            'nama_produk' => $product['product_name'],
                            'brand'       => $product['brands'] ?? 'Unknown',
                            'jenis'       => $product['categories'] ?? 'Umum',
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('OpenFoodFacts tidak bisa diakses: ' . $e->getMessage());
        }

        // Fallback ke data demo lokal
        if (isset(self::DEMO_DATA[$barcode])) {
            return self::DEMO_DATA[$barcode];
        }

        return null;
    }
}