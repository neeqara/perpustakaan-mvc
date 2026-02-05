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
        Schema::create('tbl_pinjamdetail', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->increments('id_pinjamdetail');

            // relasi ke tbl_pinjam
            $table->unsignedInteger('id_pinjam');
            $table->foreign('id_pinjam')
                ->references('id_pinjam')
                ->on('tbl_pinjam')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // relasi ke tbl_buku
            $table->unsignedInteger('id_buku');
            $table->foreign('id_buku')
                ->references('id_buku')
                ->on('tbl_buku')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // jumlah buku dipinjam
            $table->integer('jumlah')->default(1);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pinjamdetail');
    }
};
