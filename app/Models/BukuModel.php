<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = 'tbl_buku';
    protected $primaryKey = 'id_buku';
    public $timestamps = false;

    protected $fillable = [
        'kode_buku',
        'judul',
        'stok',
        'id_penulis',
        'id_penerbit'
    ];

    // relasi ke penulis
    public function penulis()
    {
        return $this->belongsTo(
            PenulisModel::class,
            'id_penulis',
            'id_penulis'
        );
    }

    // relasi ke penerbit
    public function penerbit()
    {
        return $this->belongsTo(
            PenerbitModel::class,
            'id_penerbit',
            'id_penerbit'
        );
    }
}
