<?php

namespace App\Http\Controllers;

use App\Models\PinjamModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PinjamController extends Controller
{
    public function tampilpinjam()
    {
        $datapinjam = PinjamModel::with([
            'relasi_siswa',
            'relasi_petugas',
            'relasi_pinjamdetail.relasi_buku'
        ])->get();

        return view('pinjam.v_pinjam', ['pinjam' => $datapinjam]);
    }

    public function tambahpinjam()
    {
        $petugas = DB::table('tbl_petugas')->get();
        $siswa   = DB::table('tbl_siswa')->get();
        $buku    = DB::table('tbl_buku')->get();

        return view('pinjam.tambahpinjam', compact('petugas', 'siswa', 'buku'));
    }

    public function simpanpinjam(Request $request)
    {
        $id_pinjam = DB::table('tbl_pinjam')->insertGetId([
            'tanggal_pinjam'  => Carbon::now()->toDateString(),
            'tanggal_kembali' => Carbon::now()->addDays(7)->toDateString(),
            'id_siswa'        => $request->id_siswa,
            'id_petugas'      => $request->id_petugas,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        DB::table('tbl_pinjamdetail')->insert([
            'id_pinjam' => $id_pinjam,
            'id_buku'   => $request->id_buku,
            'jumlah'    => 1,
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        return redirect('/perpus/pinjam')->with('success', 'Data pinjam berhasil disimpan');
    }

    public function editpinjam($id)
    {
        $pinjam  = DB::table('tbl_pinjam')->where('id_pinjam', $id)->first();
        $petugas = DB::table('tbl_petugas')->get();
        $siswa   = DB::table('tbl_siswa')->get();

        return view('pinjam.editpinjam', compact('pinjam', 'petugas', 'siswa'));
    }

    public function updatepinjam(Request $request)
    {
        DB::table('tbl_pinjam')
            ->where('id_pinjam', $request->id_pinjam)
            ->update([
                'id_siswa'   => $request->id_siswa,
                'id_petugas' => $request->id_petugas,
                'updated_at' => now(),
            ]);

        return redirect('/perpus/pinjam')
            ->with('success', 'Data pinjam berhasil diupdate');
    }

    public function hapuspinjam($id)
    {
        DB::table('tbl_pinjam')
            ->where('id_pinjam', $id)
            ->delete();

        return redirect('/perpus/pinjam')
            ->with('success', 'Data pinjam berhasil dihapus');
    }
}
