<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PinjamDetailSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $pinjam = DB::table('tbl_pinjam')->pluck('id_pinjam');

        foreach ($pinjam as $id_pinjam) {
            DB::table('tbl_pinjamdetail')->insert([
                'id_pinjam' => $id_pinjam,
                'id_buku'   => DB::table('tbl_buku')->inRandomOrder()->value('id_buku'),
                'jumlah'    => rand(1, 3),
                'created_at'=> now(),
                'updated_at'=> now(),
            ]);
        }
    }
}
