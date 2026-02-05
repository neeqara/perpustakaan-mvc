<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Faker\Factory as Faker;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datafaker = Faker::create('id_ID'); 
        for($i = 1; $i <= 16; $i++)
        { 
            DB::table('tbl_petugas')->insert([ 
                'nip_petugas' => $datafaker->randomDigit, 
                'nama_petugas' => $datafaker->name, 
                'hp_petugas' => $datafaker->numberBetween(8000,9000) ]
            ); 
        }
    }
}