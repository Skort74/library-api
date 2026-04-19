<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $produkContoh = [
            [
                'barcode'     => '8999999100012',
                'nama_produk' => 'Indomie Goreng',
                'brand'       => 'Indomie',
                'jenis'       => 'Mie Instan',
                'stok'        => 100,
                'harga'       => 3500,
            ],
            [
                'barcode'     => '8999999200013',
                'nama_produk' => 'Aqua 600ml',
                'brand'       => 'Aqua',
                'jenis'       => 'Air Mineral',
                'stok'        => 200,
                'harga'       => 4000,
            ],
            [
                'barcode'     => '8999999300014',
                'nama_produk' => 'Teh Botol Sosro 350ml',
                'brand'       => 'Sosro',
                'jenis'       => 'Minuman Teh',
                'stok'        => 80,
                'harga'       => 5000,
            ],
            [
                'barcode'     => null,
                'nama_produk' => 'Rokok Gudang Garam 12',
                'brand'       => 'Gudang Garam',
                'jenis'       => 'Rokok',
                'stok'        => 30,
                'harga'       => 26000,
            ],
        ];

        foreach ($produkContoh as $item) {
            Produk::create($item);
        }
    }
}
