<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jemaat;
use App\Models\AnggotaKeluarga;
use Faker\Factory as Faker;

class JemaatSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 10; $i++) {
            // Buat jemaat
            $jemaat = Jemaat::create([
                'alamat' => $faker->address,
                'anggota_keluarga' => 0,
            ]);

            // Buat 2-4 anggota keluarga untuk setiap jemaat
            for ($j = 1; $j <= rand(2, 4); $j++) {
                AnggotaKeluarga::create([
                    'jemaat_id'       => $jemaat->id,
                    'nama_lengkap'    => $faker->name,
                    'jenis_kelamin'   => $faker->randomElement(['Laki-laki', 'Perempuan']),
                    'tempat_lahir'    => $faker->city,
                    'tanggal_lahir'   => $faker->date('Y-m-d', '2005-12-31'),
                    'golongan_darah'  => $faker->randomElement(['A', 'B', 'AB', 'O']),
                    'status_menikah'  => $faker->randomElement(['Menikah', 'Belum Menikah']),
                    'status_baptis'   => $faker->randomElement(['Sudah', 'Belum']),
                    'nomor_hp'        => '+62' . $faker->numerify('8##########'),
                ]);
            }
        }
    }
}
