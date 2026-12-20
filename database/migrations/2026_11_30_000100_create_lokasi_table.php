<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daftar lokasi untuk pilihan dropdown di formulir aspirasi.
 * Kolom aspirasi.lokasi tetap berupa teks, sehingga isian "Lainnya" (manual) tetap bisa disimpan.
 */
return new class extends Migration
{
    public const BAWAAN = [
        'Gedung A', 'Gedung B', 'Ruang kelas', 'Lab komputer', 'Lab RPL', 'Lab TKJ', 'Lab multimedia', 'Lab jaringan',
        'Perpustakaan', 'Ruang guru', 'Ruang tata usaha', 'Ruang kepala sekolah', 'Ruang rapat', 'Aula', 'Musala',
        'Kantin', 'Toilet guru dan pegawai', 'Toilet siswa', 'UKS', 'Area parkir', 'Lapangan', 'Taman dan halaman',
        'Seluruh area sekolah', 'Tidak terkait lokasi tertentu',
    ];

    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
        $now = now();
        DB::table('lokasi')->insert(collect(self::BAWAAN)->map(fn ($n, $i) => [
            'nama' => $n, 'urutan' => ($i + 1) * 10, 'aktif' => true, 'created_at' => $now, 'updated_at' => $now,
        ])->all());
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
