@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* mattin wrapper putih */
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

    .btn-custom 
    {
        background-color: #0C2C55;
        color: white;
        border: none;
    }

    .btn-custom:hover 
    {
        background-color: #061932;
        color: white;
    }
</style>

<div class="container mt-1">

    <h2 class="text-center mb-4">Edit Petugas</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="/perpus/petugas/update" method="post">
                @csrf

                <input type="hidden" name="id" value="{{ $petugas->id_petugas }}">

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip_petugas" class="form-control"
                        value="{{ $petugas->nip_petugas }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_petugas" class="form-control"
                        value="{{ $petugas->nama_petugas }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="hp_petugas" class="form-control"
                        value="{{ $petugas->hp_petugas }}" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom">
                        Simpan Data
                    </button>
                </div>

                <div class="d-grid mt-2">
                    <a href="/perpus/petugas" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
