<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenulisModel extends Model
{
    protected $table = 'tbl_penulis';
    protected $primaryKey = 'id_penulis';
    public $timestamps = false;

    protected $fillable = [
        'nama_penulis',
        'hp_penulis'
    ];
}
