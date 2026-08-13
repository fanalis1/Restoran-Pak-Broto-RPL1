<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        $data_pegawai = [
            [
                'nip' => '12345678',
                'nama' => 'Administrator Administrator',
                'alamat' => 'Jl. Admin no 4',
                'no_telp' => '083249787432',
                'jabatan' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin1234')
            ]
        ];

        $jabatan = ['admin', 'pelayan', 'pantry', 'koki', 'kasir'];
        for ($i = 1; $i <= 20; $i++) {
            $data_pegawai[] = [
                'nip' => $faker->numberBetween('10000000', '99999999'),
                'nama' => $faker->name(),
                'alamat' => $faker->address(),
                'no_telp' => '0821' . $faker->numberBetween('10000000', '99999999'),
                'jabatan' => $faker->randomElement($jabatan),
                'email' => $faker->email(),
                'password' => Hash::make($faker->password())
            ];
        }

        foreach ($data_pegawai as $pegawai) {
            Pegawai::create($pegawai);
        }
    }
}
