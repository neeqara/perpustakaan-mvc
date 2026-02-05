<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class penulisController extends Controller
{
    public function tampilpenulis()
    {
        $penulis = DB::table('tbl_penulis')->get();
        return view('penulis.v_penulis', compact('penulis'));
    }

    public function tambahpenulis()
    {
        return view('penulis.tambahpenulis');
    }

    public function simpanpenulis(Request $request)
    {
        DB::table('tbl_penulis')->insert([
            'nama_penulis'    => $request->nama_penulis,
            'hp_penulis'      => $request->hp_penulis,
        ]);

        return redirect('/perpus/penulis');
    }

    public function editpenulis($id)
    {
        $penulis = DB::table('tbl_penulis')
            ->where('id_penulis', $id)
            ->first();

        return view('penulis.editpenulis', compact('penulis'));
    }

    public function updatepenulis(Request $request)
    {
        DB::table('tbl_penulis')
            ->where('id_penulis', $request->id)
            ->update([
                'nama_penulis'    => $request->nama_penulis,
                'hp_penulis'      => $request->hp_penulis,
            ]);

        return redirect('/perpus/penulis');
    }

    public function hapupenulis($id)
    {
        DB::table('tbl_penulis')
            ->where('id_penulis', $id)
            ->delete();

        return redirect('/perpus/penulis');
    }
}
