<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PinjamSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 16; $i++) {

            DB::table('tbl_pinjam')->insert([
                // id_pinjam AUTO INCREMENT → JANGAN DIISI
                'tanggal_pinjam'  => $faker->date('Y-m-d'),
                'tanggal_kembali' => $faker->date('Y-m-d'),
                'id_siswa'        => DB::table('tbl_siswa')->inRandomOrder()->value('id_siswa'),
                'id_petugas'      => DB::table('tbl_petugas')->inRandomOrder()->value('id_petugas'),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
