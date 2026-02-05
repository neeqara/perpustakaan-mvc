@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /*matiin wrapper bg putih bootstrap*/
    .content,
    .content-wrapper,
    .main-content,
    .card-wrapper {
        background: transparent !important;
        box-shadow: none !important;
    }

    body {
        background-color: #fffff0;
        font-family: 'Trebuchet MS', Arial, sans-serif;
    }

    .btn-custom {
        background-color: #0C2C55;
        color: white;
    }

    .btn-custom:hover {
        background-color: #061932;
        color: white;
    }
</style>

<div class="container mt-1">

    <h2 class="text-center mb-4">Tambah Siswa</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="/perpus/siswa/simpan" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_siswa" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_siswa" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">HP</label>
                    <input type="text" name="hp_siswa" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom">
                        Simpan Data
                    </button>
                </div>

                <div class="d-grid mt-2">
                    <a href="/perpus/siswa" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
