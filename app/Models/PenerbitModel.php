<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    protected $table = 'tbl_penerbit';
    protected $primaryKey = 'id_penerbit';
    public $timestamps = false;

    protected $fillable = [
        'nama_penerbit',
        'kota',
        'isbn'
    ];
}
