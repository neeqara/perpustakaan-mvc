<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function tampilsiswa()
    {
        $siswa = DB::table('tbl_siswa')->get();
        return view('siswa.v_siswa', compact('siswa'));
    }

    public function tambahsiswa()
    {
        return view('siswa.tambahsiswa');
    }

    public function simpansiswa(Request $request)
    {
        DB::table('tbl_siswa')->insert([
            'nis'           => $request->nis,
            'nama_siswa'    => $request->nama_siswa,
            'kelas'         => $request->kelas,
            'alamat_siswa'  => $request->alamat_siswa,
            'hp_siswa'      => $request->hp_siswa,
        ]);

        return redirect('/perpus/siswa');
    }

    public function editsiswa($id)
    {
        $siswa = DB::table('tbl_siswa')
            ->where('id_siswa', $id)
            ->first();

        return view('siswa.editsiswa', compact('siswa'));
    }

    public function updatesiswa(Request $request)
    {
        DB::table('tbl_siswa')
            ->where('id_siswa', $request->id)
            ->update([
                'nis'           => $request->nis,
                'nama_siswa'    => $request->nama_siswa,
                'kelas'         => $request->kelas,
                'alamat_siswa'  => $request->alamat_siswa,
                'hp_siswa'      => $request->hp_siswa,
            ]);

        return redirect('/perpus/siswa');
    }

    public function hapusiswa($id)
    {
        DB::table('tbl_siswa')
            ->where('id_siswa', $id)
            ->delete();

        return redirect('/perpus/siswa');
    }
}
