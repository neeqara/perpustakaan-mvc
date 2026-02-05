<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Models\PenulisModel;
use App\Models\PenerbitModel;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function tampilbuku()
    {
        // ambil buku + relasi
        $buku = BukuModel::with(['penulis', 'penerbit'])->get();

        return view('buku.v_buku', compact('buku'));
    }

    public function tambahbuku()
    {
        $penulis  = PenulisModel::all();
        $penerbit = PenerbitModel::all();

        return view('buku.tambahbuku', compact('penulis', 'penerbit'));
    }

    public function simpanbuku(Request $request)
    {
        BukuModel::create([
            'kode_buku'   => $request->kode_buku,
            'judul'       => $request->judul,
            'stok'        => $request->stok,
            'id_penulis'  => $request->id_penulis,
            'id_penerbit' => $request->id_penerbit,
        ]);

        return redirect('/perpus/buku');
    }

    public function editbuku($id)
    {
        $buku     = BukuModel::findOrFail($id);
        $penulis  = PenulisModel::all();
        $penerbit = PenerbitModel::all();

        return view('buku.editbuku', compact('buku', 'penulis', 'penerbit'));
    }

    public function updatebuku(Request $request)
    {
        BukuModel::where('id_buku', $request->id)
            ->update([
                'kode_buku'   => $request->kode_buku,
                'judul'       => $request->judul,
                'stok'        => $request->stok,
                'id_penulis'  => $request->id_penulis,
                'id_penerbit' => $request->id_penerbit,
            ]);

        return redirect('/perpus/buku');
    }

    public function hapusbuku($id)
    {
        BukuModel::where('id_buku', $id)->delete();

        return redirect('/perpus/buku');
    }
}
