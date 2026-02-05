@extends('index')

@section('konten')

<style>
    /* mattin wrapper putih */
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

    .card {
        background: transparent !important;
        box-shadow: none !important;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.08);
    }

    .form-control {
        border-radius: 8px;
    }

    .form-control:disabled {
        background-color: #f3f3e8;
        color: #555;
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

    .btn-warning {
        border: none;
        font-weight: 500;
    }

    .btn-warning:hover {
        background-color: #d39e00;
        color: #fff;
    }

    .btn-secondary {
        border-radius: 8px;
    }
</style>

<div class="container mt-3">
    <h3 class="text-center mb-4">Edit Pinjam</h3>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="/perpus/pinjam/update" method="post">
                @csrf

                <input type="hidden" name="id_pinjam" value="{{ $pinjam->id_pinjam }}">

                <div class="mb-3">
                    <label class="form-label">Petugas</label>
                    <select name="id_petugas" class="form-control" required>
                        @foreach ($petugas as $p)
                            <option value="{{ $p->id_petugas }}"
                                {{ $pinjam->id_petugas == $p->id_petugas ? 'selected' : '' }}>
                                {{ $p->nama_petugas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Siswa</label>
                    <select name="id_siswa" class="form-control" required>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id_siswa }}"
                                {{ $pinjam->id_siswa == $s->id_siswa ? 'selected' : '' }}>
                                {{ $s->nama_siswa }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="text" class="form-control"
                           value="{{ $pinjam->tanggal_pinjam }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="text" class="form-control"
                           value="{{ $pinjam->tanggal_kembali }}" disabled>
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
