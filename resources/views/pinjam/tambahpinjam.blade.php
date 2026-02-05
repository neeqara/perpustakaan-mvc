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

    <h2 class="text-center mb-4">Tambah penerbit</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="{{ url('/perpus/pinjam/simpan') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Petugas</label>
                    <select name="id_petugas" class="form-control" required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach ($petugas as $p)
                            <option value="{{ $p->id_petugas }}">
                                {{ $p->id_petugas }} - {{ $p->nama_petugas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Siswa</label>
                    <select name="id_siswa" class="form-control" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id_siswa }}">
                                {{ $s->id_siswa }} - {{ $s->nama_siswa}}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Buku</label>
                    <select name="id_buku" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($buku as $b)
                            <option value="{{ $b->id_buku }}">
                                {{ $b->id_buku }} - {{ $b->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="text"
                        class="form-control"
                        value="{{ date('Y-m-d') }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="text"
                        class="form-control"
                        value="-"
                        readonly>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom">
                        Simpan Data
                    </button>
                </div>

                <div class="d-grid mt-2">
                    <a href="/perpus/pinjam/simpan" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
