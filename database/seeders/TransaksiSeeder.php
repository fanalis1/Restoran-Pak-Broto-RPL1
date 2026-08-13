<?php

namespace Database\Seeders;

use App\Models\LaporanTransaksi;
use App\Models\Menu;
use App\Models\NotaPesanan;
use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        $listPegawai = Pegawai::all('nip')->toArray();
        $listMenu = Menu::all('id', 'harga')->toArray();

        $data_transaksi = [];
        for ($i = 1; $i <= 20; $i++) {
            $no_transaksi = 'ST-' . date('YmdHis') . sprintf('%04d', $i);

            if ($i >= 1 && $i <= 5) {
                $status = 'waiting';
            } elseif ($i >= 6 && $i <= 10) {
                $status = 'in progress';
            } elseif ($i >= 11 && $i <= 15) {
                $status = 'paid';
            } elseif ($i >= 16 && $i <= 20) {
                $status = 'void';
            }

            $nota_pesanan = [];
            $total_harga = 0;
            for ($j = 1; $j <= 3; $j++) {
                $harga_satuan = $faker->randomElement($listMenu)['harga'];
                $jumlah_pesanan = $faker->numberBetween(1, 5);
                $harga_pesanan = $harga_satuan * $jumlah_pesanan;

                $nota_pesanan[] = [
                    'no_transaksi' => $no_transaksi,
                    'id_menu' => $faker->randomElement($listMenu)['id'],
                    'harga_satuan' => $harga_satuan,
                    'jumlah_pesanan' => $jumlah_pesanan,
                    'harga_pesanan' => $harga_pesanan
                ];

                $total_harga += $harga_pesanan;
            }

            $harga_bayar = $status == 'paid' ? $faker->numberBetween($total_harga, $total_harga + 100000) : 0;
            $harga_kembalian = $status == 'paid' ? $harga_bayar - $total_harga : 0;

            $data_transaksi[] = [
                'no_transaksi' => $no_transaksi,
                'nip' => $faker->randomElement($listPegawai)['nip'],
                'nama_pelanggan' => $faker->name(),
                'no_meja' => $faker->numberBetween(1, 15),
                'harga_bayar' => $harga_bayar,
                'harga_kembalian' => $harga_kembalian,
                'total_harga' => $total_harga,
                'status' => $status,
                'history' => json_encode([]),
                'nota_pesanan' => $nota_pesanan,
            ];
        }

        foreach ($data_transaksi as $transaksi) {
            LaporanTransaksi::create([
                'no_transaksi' => $transaksi['no_transaksi'],
                'nip' => $transaksi['nip'],
                'nama_pelanggan' => $transaksi['nama_pelanggan'],
                'no_meja' => $transaksi['no_meja'],
                'harga_bayar' => $transaksi['harga_bayar'],
                'harga_kembalian' => $transaksi['harga_kembalian'],
                'total_harga' => $transaksi['total_harga'],
                'status' => $transaksi['status'],
                'history' => $transaksi['history'],
            ]);

            foreach ($transaksi['nota_pesanan'] as $nota_pesanan) {
                NotaPesanan::create($nota_pesanan);
            }
        }
    }
}
