<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PinjamModel extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_pinjam';
    protected $primaryKey = 'id_pinjam';
    public $timestamps = true;

    protected $fillable = [
        'tanggal_pinjam',
        'tanggal_kembali',
        'id_siswa',
        'id_petugas'
    ];

    public function relasi_siswa()
    {
        return $this->belongsTo(
            SiswaModel::class,
            'id_siswa',
            'id_siswa'
        );
    }

    public function relasi_petugas()
    {
        return $this->belongsTo(
            PetugasModel::class,
            'id_petugas',
            'id_petugas'
        );
    }

    public function relasi_pinjamdetail()
    {
        return $this->hasMany(
            PinjamDetailModel::class,
            'id_pinjam',
            'id_pinjam'
        );
    }
}
