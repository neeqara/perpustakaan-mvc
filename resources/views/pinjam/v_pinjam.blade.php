@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* matiin wrapper putih*/
    .content,
    .content-wrapper,
    .main-content,
    .card-wrapper 
    {
        background: transparent !important;
        box-shadow: none !important;
    }

    body 
    {
        background-color: #fffff0;
        font-family: 'Trebuchet MS', Arial, sans-serif;
    }

    .card 
    {
        background: transparent !important;
        box-shadow: none !important;
        border-radius: 14px;
    }

    .table 
    {
        background: transparent !important;
        margin-bottom: 0;
    }

    .table tbody tr,
    .table td 
    {
        background: transparent !important;
    }

    .table thead th 
    {
        background-color: #0C2C55;
        color: white;
        border: none;
    }

    .table-bordered td,
    .table-bordered th 
    {
        border-color: rgba(0,0,0,0.08);
    }

    .area-btn 
    {
    background: #0C2C55;
    padding: 10px;
    border-radius: 10px;
    transition: background .2s ease;
    }

    .btn-custom 
    {
        background: none;
        border: 0;
        color: #fff;
    }

    .area-btn:hover 
    {
        background: #061932; 
    }

    .btn-custom:is(:hover,:focus,:active) 
    {
        color: #fff;
        box-shadow: none;
        outline: none;
    }

    .aksi-pinjam li 
    {
        margin-bottom: 4px;
    }

    .aksi-pinjam a 
    {
        text-decoration: none;
        font-weight: 500;
    }

    .aksi-pinjam a.text-warning 
    {
        color: #f0ad4e !important;
    }

    .aksi-pinjam a.text-danger 
    {
        color: #dc3545 !important;
    }

    .aksi-pinjam a:hover 
    {
        text-decoration: underline;
    }
</style>

<div class="container mt-1">

    <h2 class="text-center mb-1">Data penulis</h2>

    <div class="mb-3 text-end">
        <span class="area-btn">
            <a href="/perpus/pinjam/tambah" class="btn btn-custom">
                + Tambah
            </a>
        </span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pinjam</th>
                            <th>Siswa</th>
                            <th>Buku</th>
                            <th>Petugas</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach ($pinjam as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->id_pinjam }}</td>

                        <td>{{ $p->relasi_siswa->nama_siswa ?? '-' }}</td>

                        <td>
                            @foreach ($p->relasi_pinjamdetail as $d)
                                {{ $d->relasi_buku->judul }}<br>
                            @endforeach
                        </td>

                        <td>{{ $p->relasi_petugas->nama_petugas ?? '-' }}</td>

                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali ?? '-' }}</td>

                        <td>
                        <a href="/perpus/pinjam/edit/{{ $p->id_pinjam }}"
                        class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="/perpus/pinjam/hapus/{{ $p->id_pinjam }}"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data pinjam ini?')">
                            Hapus
                        </a>
                    </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
