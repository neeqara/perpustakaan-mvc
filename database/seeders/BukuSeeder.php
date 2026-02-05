<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 16; $i++) {
            DB::table('tbl_buku')->insert([
                'kode_buku'   => 'BK-' . rand(1000,9999),
                'judul'       => $faker->sentence(3),
                'stok'        => rand(1, 20),
                'id_penulis'  => DB::table('tbl_penulis')->inRandomOrder()->value('id_penulis'),
                'id_penerbit' => DB::table('tbl_penerbit')->inRandomOrder()->value('id_penerbit'),
            ]);
        }
    }
}
