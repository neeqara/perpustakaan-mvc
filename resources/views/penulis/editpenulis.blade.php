@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* matiin wrapper putih */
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

    <h2 class="text-center mb-4">Edit penulis</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="/perpus/penulis/update" method="post">
                @csrf

                <input type="hidden" name="id" value="{{ $penulis->id_penulis }}">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_penulis" class="form-control"
                        value="{{ $penulis->nama_penulis }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="hp_penulis" class="form-control"
                        value="{{ $penulis->hp_penulis }}" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom">
                        Simpan Data
                    </button>
                </div>

                <div class="d-grid mt-2">
                    <a href="/perpus/penulis" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
