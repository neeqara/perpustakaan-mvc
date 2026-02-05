@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* MATIIN WRAPPER PUTIH DARI TEMPLATE */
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

    /* CARD SISWA */
    .card 
    {
        background: transparent !important;
        box-shadow: none !important;
        border-radius: 14px;
    }

    /* TABLE */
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

    /* HEADER TABEL (TETEP) */
    .table thead th 
    {
        background-color: #0C2C55;
        color: white;
        border: none;
    }

    /* BORDER HALUS BIAR GA KOTAK KAYAK EXCEL */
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

    /* hover */
    .area-btn:hover 
    {
        background: #061932; /* lebih gelap dikit */
    }

    .btn-custom:is(:hover,:focus,:active) 
    {
        color: #fff;
        box-shadow: none;
        outline: none;
    }

</style>

<div class="container mt-1">

    <h2 class="text-center mb-1">Data Siswa</h2>

    <div class="mb-3 text-end">
        <span class="area-btn">
            <a href="/perpus/siswa/tambah" class="btn btn-custom">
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
                            <th>ID</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th style="width: 20%">Alamat</th>
                            <th>Nomor HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($siswa as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->id_siswa }}</td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->nama_siswa }}</td>
                            <td>{{ $s->kelas }}</td>
                            <td>{{ $s->alamat_siswa }}</td>
                            <td>{{ $s->hp_siswa }}</td>
                            <td>
                                <a href="/perpus/siswa/edit/{{ $s->id_siswa }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="/perpus/siswa/hapus/{{ $s->id_siswa }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus data?')">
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
