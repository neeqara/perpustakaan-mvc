<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerbitController extends Controller
{
    public function tampilpenerbit()
    {
        $penerbit = DB::table('tbl_penerbit')->get();
        return view('penerbit.v_penerbit', compact('penerbit'));
    }

    public function tambahpenerbit()
    {
        return view('penerbit.tambahpenerbit');
    }

    public function simpanpenerbit(Request $request)
    {
        DB::table('tbl_penerbit')->insert([
            'nama_penerbit'    => $request->nama_penerbit,
            'kota'      => $request->kota,
            'isbn'      => $request->isbn
        ]);

        return redirect('/perpus/penerbit');
    }

    public function editpenerbit($id)
    {
        $penerbit = DB::table('tbl_penerbit')
            ->where('id_penerbit', $id)
            ->first();

        return view('penerbit.editpenerbit', compact('penerbit'));
    }

    public function updatepenerbit(Request $request)
    {
        $request->validate([
            'nama_penerbit' => 'required|string',
            'kota'          => 'required|string',
            'isbn'          => 'required|string',
        ]);

        DB::table('tbl_penerbit')
            ->where('id_penerbit', $request->id)
            ->update([
                'nama_penerbit' => $request->nama_penerbit,
                'kota'          => $request->kota,
                'isbn'          => $request->isbn,
            ]);

        return redirect('/perpus/penerbit');
    }

    public function hapuspenerbit($id)
    {
        DB::table('tbl_penerbit')
            ->where('id_penerbit', $id)
            ->delete();

        return redirect('/perpus/penerbit');
    }
}
