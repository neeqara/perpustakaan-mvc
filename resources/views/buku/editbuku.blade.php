@extends('index')

@section('judul_halaman')

@section('konten')

<style>
    /* mattin wrapper putih*/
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

    <h2 class="text-center mb-4">Edit Buku</h2>

    <div class="card mx-auto" style="max-width: 420px;">
        <div class="card-body">

            <form action="/perpus/buku/update" method="post">
                @csrf

                <input type="hidden" name="id" value="{{ $buku->id_buku }}">

                    <div class="mb-3">
                        <label class="form-label">Kode</label>
                        <input type="text" name="kode_buku" class="form-control"
                            value="{{ $buku->kode_buku }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" class="form-control"
                            value="{{ $buku->judul }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <select name="id_penulis" class="form-control" required>
                            @foreach ($penulis as $p)
                                <option value="{{ $p->id_penulis }}"
                                    {{ $p->id_penulis == $buku->id_penulis ? 'selected' : '' }}>
                                    {{ $p->id_penulis }} - {{ $p->nama_penulis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <select name="id_penerbit" class="form-control" required>
                            @foreach ($penerbit as $pb)
                                <option value="{{ $pb->id_penerbit }}"
                                    {{ $pb->id_penerbit == $buku->id_penerbit ? 'selected' : '' }}>
                                    {{ $pb->id_penerbit }} - {{ $pb->nama_penerbit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="text" name="stok" class="form-control"
                            value="{{ $buku->stok }}" required>
                    </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-custom">
                        Simpan Data
                    </button>
                </div>

                <div class="d-grid mt-2">
                    <a href="/perpus/buku" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
