<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function beranda()
    {
        return view('beranda.v_beranda');
    }

    public function siswa()
    {
        return view('siswa.v_siswa');
    }

    public function penulis()
    {
        return view('penulis.v_penulis');
    }

    public function penerbit()
    {
        return view('penerbit.v_penerbit');
    }

    public function buku()
    {
        return view('buku.v_buku');
    }

    public function petugas()
    {
        return view('petugas.v_petugas');
    }

    public function pinjam()
    {
        return view('pinjam.v_pinjam');
    }
}
