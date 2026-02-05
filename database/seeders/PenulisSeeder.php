<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class PenulisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 16; $i++)
        { 
            DB::table('tbl_penulis')->insert([ 
                'nama_penulis' => $datafaker->name, 
                'hp_penulis' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}