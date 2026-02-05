@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* MATIIN WRAPPER PUTIH DARI TEMPLATE */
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
        border: none;
    }

    .btn-custom:hover {
        background-color: #061932;
        color: white;
    }
</style>

<div class="container mt-1">

    <h2 class="text-center mb-4">Edit Siswa</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="{{ url('/perpus/siswa/update') }}" method="post">
                @csrf

                <input type="hidden" name="id" value="{{ $siswa->id_siswa }}">

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control"
                        value="{{ $siswa->nis }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_siswa" class="form-control"
                        value="{{ $siswa->nama_siswa }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control"
                        value="{{ $siswa->kelas }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_siswa" class="form-control"
                        rows="3" required>{{ $siswa->alamat_siswa }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">HP</label>
                    <input type="text" name="hp_siswa" class="form-control"
                        value="{{ $siswa->hp_siswa }}" required>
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
