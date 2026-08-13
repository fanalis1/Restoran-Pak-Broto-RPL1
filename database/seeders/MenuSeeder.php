<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data_menu = [
            [
                'nama' => 'Nasi Goreng',
                'harga' => 15000,
                'bahan_baku' => [
                    [
                        'id' => 1,
                        'takaran' => 0.2,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 7,
                        'takaran' => 1,
                        'satuan_takaran' => 'butir'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                ]
            ],
            [
                'nama' => 'Ayam Goreng',
                'harga' => 7500,
                'bahan_baku' => [
                    [
                        'id' => 15,
                        'takaran' => 1,
                        'satuan_takaran' => 'potong'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                ]
            ],
            [
                'nama' => 'Paket Bakso Isi 15',
                'harga' => 15000,
                'bahan_baku' => [
                    [
                        'id' => 12,
                        'takaran' => 15,
                        'satuan_takaran' => 'butir'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                ]
            ],
            [
                'nama' => 'Bala-bala',
                'harga' => 1000,
                'bahan_baku' => [
                    [
                        'id' => 2,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 13,
                        'takaran' => 1,
                        'satuan_takaran' => 'butir'
                    ],
                ]
            ],
            [
                'nama' => 'Gehu',
                'harga' => 1000,
                'bahan_baku' => [
                    [
                        'id' => 2,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 5,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 3,
                        'takaran' => 1,
                        'satuan_takaran' => 'butir'
                    ],
                ]
            ],
            [
                'nama' => 'Tempe Goreng',
                'harga' => 1000,
                'bahan_baku' => [
                    [
                        'id' => 2,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 5,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 9,
                        'takaran' => 0.01,
                        'satuan_takaran' => 'kg'
                    ],
                    [
                        'id' => 4,
                        'takaran' => 1,
                        'satuan_takaran' => 'potong'
                    ],
                ]
            ],
        ];

        foreach ($data_menu as $menu) {
            $data = Menu::create([
                'nama' => $menu['nama'],
                'harga' => $menu['harga'],
            ]);

            foreach ($menu['bahan_baku'] as $bahan_baku) {
                Resep::create([
                    'id_menu' => $data->id,
                    'id_bahan_baku' => $bahan_baku['id'],
                    'takaran' => $bahan_baku['takaran'],
                    'satuan_takaran' => $bahan_baku['satuan_takaran'],
                ]);
            }
        }
    }
}
