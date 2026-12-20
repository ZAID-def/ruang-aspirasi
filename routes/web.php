<?php

use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk']);
});
Route::redirect('/login', '/masuk')->name('login');

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
    Route::get('/persetujuan', [AuthController::class, 'formPersetujuan'])->name('persetujuan');
    Route::post('/persetujuan', [AuthController::class, 'setuju']);

    Route::middleware('persetujuan')->group(function () {
        Route::get('/', [AspirasiController::class, 'beranda'])->name('beranda');
        Route::post('/peran', [AuthController::class, 'gantiPeran'])->name('peran');
        Route::get('/akun/sandi', [AuthController::class, 'formSandi'])->name('akun.sandi');
        Route::post('/akun/sandi', [AuthController::class, 'simpanSandi']);

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
        Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
        Route::get('/notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');

        // Penyampai (seluruh guru dan pegawai)
        Route::middleware('peran:P')->group(function () {
            Route::get('/beranda', [AspirasiController::class, 'berandaPenyampai'])->name('penyampai.beranda');
            Route::get('/aspirasi/ajukan', [AspirasiController::class, 'create'])->name('aspirasi.create');
            Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store')->middleware('throttle:10,1');
            Route::get('/aspirasi-saya', [AspirasiController::class, 'milikSaya'])->name('aspirasi.saya');
        });

        Route::get('/aspirasi/{aspirasi}', [AspirasiController::class, 'show'])->name('aspirasi.show')->whereNumber('aspirasi');
        Route::post('/aspirasi/{aspirasi}/aksi/{aksi}', [AspirasiController::class, 'aksi'])->name('aspirasi.aksi')->whereNumber('aspirasi');
        Route::get('/berkas/lampiran/{lampiran}', [AspirasiController::class, 'lampiran'])->name('berkas.lampiran');
        Route::get('/berkas/bukti/{tindakLanjut}', [AspirasiController::class, 'bukti'])->name('berkas.bukti');
        Route::get('/cari-tiket', [AspirasiController::class, 'cari'])->name('aspirasi.cari');

        Route::get('/antrean', [AspirasiController::class, 'antrean'])->name('antrean')->middleware('peran:PG');
        Route::get('/unit', [AspirasiController::class, 'unit'])->name('unit')->middleware('peran:UN');
        Route::get('/eskalasi', [AspirasiController::class, 'eskalasi'])->name('eskalasi')->middleware('peran:PM');
        Route::get('/aspirasi', [AspirasiController::class, 'semua'])->name('aspirasi.semua')->middleware('peran:PG,PM');

        Route::middleware('peran:PG,PM,UN')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/dashboard/ekspor.csv', [DashboardController::class, 'csv'])->name('dashboard.csv');
            Route::get('/laporan/cetak', [DashboardController::class, 'cetak'])->name('laporan.cetak');
        });

        Route::middleware('peran:PG,PM')->group(function () {
            Route::get('/audit', [AuditController::class, 'index'])->name('audit');
            Route::get('/master', [MasterController::class, 'index'])->name('master');
            Route::post('/master/sla', [MasterController::class, 'simpanSla'])->name('master.sla');
            Route::post('/master/pengguna', [MasterController::class, 'simpanPengguna'])->name('master.pengguna');
            Route::post('/master/pengguna/{pengguna}', [MasterController::class, 'simpanPengguna'])->name('master.pengguna.ubah');
            Route::post('/master/pengguna/{pengguna}/status', [MasterController::class, 'togglePengguna'])->name('master.pengguna.status');
            Route::post('/master/pengguna/{pengguna}/hapus', [MasterController::class, 'hapusPengguna'])->name('master.pengguna.hapus');
            Route::post('/master/unit', [MasterController::class, 'simpanUnitBaru'])->name('master.unit.baru');
            Route::post('/master/unit/{unit}/hapus', [MasterController::class, 'hapusUnit'])->name('master.unit.hapus');
            Route::post('/master/lokasi/{lokasi}/hapus', [MasterController::class, 'hapusLokasi'])->name('master.lokasi.hapus');
            Route::post('/master/kategori/{kategori}/hapus', [MasterController::class, 'hapusKategori'])->name('master.kategori.hapus');
            Route::post('/master/subkategori/{subkategori}/hapus', [MasterController::class, 'hapusSubkategori'])->name('master.subkategori.hapus');
            Route::post('/master/unit/{unit}', [MasterController::class, 'simpanUnit'])->name('master.unit');
            Route::post('/master/lokasi', [MasterController::class, 'simpanLokasi'])->name('master.lokasi');
            Route::post('/master/lokasi/{lokasi}', [MasterController::class, 'simpanLokasi'])->name('master.lokasi.ubah');
            Route::post('/master/kategori', [MasterController::class, 'simpanKategori'])->name('master.kategori');
            Route::post('/master/subkategori', [MasterController::class, 'simpanSubkategori'])->name('master.subkategori');
            Route::post('/master/subkategori/{subkategori}', [MasterController::class, 'simpanSubkategori'])->name('master.subkategori.ubah');
        });
    });
});
