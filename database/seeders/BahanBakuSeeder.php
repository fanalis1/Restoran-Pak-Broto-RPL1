<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data_bahan_baku = [
            [
                'nama' => 'Beras',
                'takaran' => '500',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Tepung Terigu',
                'takaran' => '230',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Tahu',
                'takaran' => '500',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Tempe',
                'takaran' => '200',
                'satuan_takaran' => 'potong'
            ],
            [
                'nama' => 'Tauge',
                'takaran' => '50',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Bawang Putih',
                'takaran' => '1000',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Bawang Merah',
                'takaran' => '2000',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Bawang Bombay',
                'takaran' => '100',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Garam',
                'takaran' => '1000',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Gula',
                'takaran' => '700',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Tepung Tapioka',
                'takaran' => '100',
                'satuan_takaran' => 'kg'
            ],
            [
                'nama' => 'Bakso',
                'takaran' => '100',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Wortel',
                'takaran' => '100',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Kentang',
                'takaran' => '500',
                'satuan_takaran' => 'butir'
            ],
            [
                'nama' => 'Ayam',
                'takaran' => '100',
                'satuan_takaran' => 'potong'
            ],
        ];

        foreach ($data_bahan_baku as $bahan_baku) {
            BahanBaku::create($bahan_baku);
        }
    }
}
