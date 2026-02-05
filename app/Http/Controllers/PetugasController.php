<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function tampilpetugas()
    {
        $petugas = DB::table('tbl_petugas')->get();
        return view('petugas.v_petugas', compact('petugas'));
    }

    public function tambahpetugas()
    {
        return view('petugas.tambahpetugas');
    }

    public function simpanpetugas(Request $request)
    {
        DB::table('tbl_petugas')->insert([
            'nip_petugas' => $request->nip_petugas,
            'nama_petugas' => $request->nama_petugas,
            'hp_petugas'   => $request->hp_petugas
        ]);

        return redirect('/perpus/petugas');
    }


    public function editpetugas($id)
    {
        $petugas = DB::table('tbl_petugas')
            ->where('id_petugas', $id)
            ->first();

        return view('petugas.editpetugas', compact('petugas'));
    }

    public function updatepetugas(Request $request)
    {
        DB::table('tbl_petugas')
            ->where('id_petugas', $request->id)
            ->update([
                'nip_petugas' => $request->nip_petugas,
                'nama_petugas' => $request->nama_petugas,
                'hp_petugas'   => $request->hp_petugas
            ]);

        return redirect('/perpus/petugas');
    }

    public function hapuspetugas($id)
    {
        DB::table('tbl_petugas')
            ->where('id_petugas', $id)
            ->delete();

        return redirect('/perpus/petugas');
    }
}
