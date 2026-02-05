<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PinjamDetailModel extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_pinjamdetail';
    protected $primaryKey = 'id_pinjamdetail';
    public $timestamps = true;

    protected $fillable = [
        'id_pinjam',
        'id_buku',
        'jumlah'
    ];

    // tbl_pinjamdetail.id_buku -> tbl_buku.id_buku
    public function relasi_buku()
    {
        return $this->belongsTo(
            BukuModel::class,
            'id_buku',
            'id_buku'
        );
    }
}
