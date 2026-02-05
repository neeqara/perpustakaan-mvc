<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_siswa', function (Blueprint $table) { 
            $table->increments('id_siswa'); 
            $table->integer('nis'); 
            $table->string('nama_siswa'); 
            $table->string('kelas'); 
            $table->text('alamat_siswa'); 
            $table->integer('hp_siswa'); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_siswa');
    }
};