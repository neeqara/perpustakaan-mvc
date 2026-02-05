<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PinjamController;

Route::get('/', function () {
    return view('welcome');
});

//template umum
Route::get('/perpus', [TemplateController::class, 'beranda']);
Route::get('/perpus/penulis', [TemplateController::class, 'penulis']);
Route::get('/perpus/penerbit', [TemplateController::class, 'penerbit']);
Route::get('/perpus/buku', [TemplateController::class, 'buku']);
Route::get('/perpus/petugas', [TemplateController::class, 'petugas']);
Route::get('/perpus/pinjam', [TemplateController::class, 'pinjam']);

//siswa
Route::get('/perpus/siswa', [SiswaController::class, 'tampilsiswa']);
Route::get('/perpus/siswa/tambah', [SiswaController::class, 'tambahsiswa']);
Route::post('/perpus/siswa/simpan', [SiswaController::class, 'simpansiswa']);
Route::get('/perpus/siswa/edit/{id}', [SiswaController::class, 'editsiswa']);
Route::post('/perpus/siswa/update', [SiswaController::class, 'updatesiswa']);
Route::get('/perpus/siswa/hapus/{id}', [SiswaController::class, 'hapusiswa']);

//penulis
Route::get('/perpus/penulis', [PenulisController::class, 'tampilpenulis']);
Route::get('/perpus/penulis/tambah', [PenulisController::class, 'tambahpenulis']);
Route::post('/perpus/penulis/simpan', [PenulisController::class, 'simpanpenulis']);
Route::get('/perpus/penulis/edit/{id}', [PenulisController::class, 'editpenulis']);
Route::post('/perpus/penulis/update', [PenulisController::class, 'updatepenulis']);
Route::get('/perpus/penulis/hapus/{id}', [PenulisController::class, 'hapupenulis']);

//penerbit
Route::get('/perpus/penerbit', [PenerbitController::class, 'tampilpenerbit']);
Route::get('/perpus/penerbit/tambah', [PenerbitController::class, 'tambahpenerbit']);
Route::post('/perpus/penerbit/simpan', [PenerbitController::class, 'simpanpenerbit']);
Route::get('/perpus/penerbit/edit/{id}', [PenerbitController::class, 'editpenerbit']);
Route::post('/perpus/penerbit/update', [PenerbitController::class, 'updatepenerbit']);
Route::get('/perpus/penerbit/hapus/{id}', [PenerbitController::class, 'hapuspenerbit']);

//buku
Route::get('/perpus/buku', [BukuController::class, 'tampilbuku']);
Route::get('/perpus/buku/tambah', [BukuController::class, 'tambahbuku']);
Route::post('/perpus/buku/simpan', [BukuController::class, 'simpanbuku']);
Route::get('/perpus/buku/edit/{id}', [BukuController::class, 'editbuku']);
Route::post('/perpus/buku/update', [BukuController::class, 'updatebuku']);
Route::get('/perpus/buku/hapus/{id}', [BukuController::class, 'hapusbuku']);

//petugas
Route::get('/perpus/petugas', [PetugasController::class, 'tampilpetugas']);
Route::get('/perpus/petugas/tambah', [PetugasController::class, 'tambahpetugas']);
Route::post('/perpus/petugas/simpan', [PetugasController::class, 'simpanpetugas']);
Route::get('/perpus/petugas/edit/{id}', [PetugasController::class, 'editpetugas']);
Route::post('/perpus/petugas/update', [PetugasController::class, 'updatepetugas']);
Route::get('/perpus/petugas/hapus/{id}', [PetugasController::class, 'hapuspetugas']);

//pinjam
Route::get('/perpus/pinjam', [PinjamController::class, 'tampilpinjam']);
Route::get('/perpus/pinjam/tambah', [PinjamController::class, 'tambahpinjam']);
Route::post('/perpus/pinjam/simpan', [PinjamController::class, 'simpanpinjam']);
Route::get('/perpus/pinjam/edit/{id}', [PinjamController::class, 'editpinjam']);
Route::post('/perpus/pinjam/update', [PinjamController::class, 'updatepinjam']);
Route::get('/perpus/pinjam/hapus/{id}', [PinjamController::class, 'hapuspinjam']);