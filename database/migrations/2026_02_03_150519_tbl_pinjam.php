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
         Schema::create('tbl_pinjam', function (Blueprint $table)
         {
            $table->engine = 'InnoDB';

            $table->increments('id_pinjam');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');

            $table->unsignedInteger('id_siswa');
            // FK ke tbl_siswa
            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('tbl_siswa')
                ->onDelete('cascade');

            $table->unsignedInteger('id_petugas');
            // FK ke tbl_petugas
            $table->foreign('id_petugas')
                ->references('id_petugas')
                ->on('tbl_petugas')
                ->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjam');
    }
};
