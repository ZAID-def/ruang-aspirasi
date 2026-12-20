<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Entitas kategori, subkategori, aturan_sla, aspirasi, identitas_penyampai,
 * lampiran, tindak_lanjut, riwayat_status, survei_kepuasan, notifikasi, log_audit
 * (Tabel III.13). Tabel aspirasi sengaja tidak menyimpan identitas penyampai.
 */
return new class extends Migration
{
    private const STATUS = ['Diajukan', 'Perlu Klarifikasi', 'Diverifikasi', 'Ditolak', 'Ditugaskan',
        'Diproses', 'Menunggu Keputusan', 'Dieskalasi', 'Selesai', 'Ditutup'];

    private const URGENSI = ['Tinggi', 'Sedang', 'Rendah'];

    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 3)->unique();
            $table->string('nama', 100);
            $table->timestamps();
        });

        Schema::create('subkategori', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 6)->unique();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('nama', 120);
            $table->foreignId('unit_default_id')->constrained('unit')->restrictOnDelete();
            $table->enum('urgensi_default', self::URGENSI)->default('Sedang');
            $table->boolean('sensitif')->default(false);
            $table->boolean('keselamatan')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('aturan_sla', function (Blueprint $table) {
            $table->id();
            $table->enum('urgensi', self::URGENSI)->unique();
            $table->unsignedSmallInteger('batas_verifikasi');
            $table->enum('satuan_verifikasi', ['jam', 'hari'])->default('jam');
            $table->unsignedSmallInteger('batas_penyelesaian');
            $table->enum('satuan_penyelesaian', ['jam', 'hari'])->default('hari');
            $table->foreignId('diubah_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 20)->unique();
            $table->foreignId('subkategori_id')->constrained('subkategori')->restrictOnDelete();
            $table->string('judul', 100);
            $table->text('deskripsi');
            $table->string('lokasi', 150);
            $table->enum('urgensi', self::URGENSI);
            $table->enum('status', self::STATUS)->default('Diajukan')->index();
            $table->boolean('anonim')->default(false);
            $table->foreignId('unit_id')->nullable()->constrained('unit')->nullOnDelete();
            $table->dateTime('tenggat')->nullable()->index();
            $table->enum('status_sebelum_eskalasi', self::STATUS)->nullable();
            $table->boolean('pernah_dieskalasi')->default(false);
            $table->dateTime('waktu_diverifikasi')->nullable();
            $table->dateTime('waktu_selesai')->nullable();
            $table->dateTime('waktu_ditutup')->nullable();
            $table->timestamps(); // created_at = waktu_dibuat
        });

        // Relasi aspirasi ↔ akun penyampai, dipisah dari isi aspirasi (KNF-02).
        Schema::create('identitas_penyampai', function (Blueprint $table) {
            $table->foreignId('aspirasi_id')->primary()->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('pengguna_id')->constrained('pengguna')->restrictOnDelete();
            $table->index('pengguna_id');
        });

        Schema::create('lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->string('nama_berkas', 200);
            $table->string('path', 255);
            $table->string('jenis', 60);
            $table->unsignedInteger('ukuran');
            $table->timestamps();
        });

        Schema::create('tindak_lanjut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('unit')->nullOnDelete();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->enum('jenis', ['Progres', 'Permintaan keputusan', 'Penyelesaian']);
            $table->text('catatan');
            $table->string('bukti', 255)->nullable();
            $table->string('bukti_nama', 200)->nullable();
            $table->timestamp('waktu')->useCurrent();
        });

        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aspirasi_id')->constrained('aspirasi')->cascadeOnDelete();
            $table->enum('status_lama', self::STATUS)->nullable();
            $table->enum('status_baru', self::STATUS);
            $table->string('pelaku_peran', 4); // P, PG, UN, PM, SYS
            $table->foreignId('pelaku_id')->nullable()->constrained('pengguna')->nullOnDelete(); // null: sistem / penyampai anonim
            $table->text('catatan')->nullable();
            $table->timestamp('waktu')->useCurrent()->index();
        });

        Schema::create('survei_kepuasan', function (Blueprint $table) {
            $table->foreignId('aspirasi_id')->primary()->constrained('aspirasi')->cascadeOnDelete();
            $table->unsignedTinyInteger('skor');
            $table->text('komentar')->nullable();
            $table->timestamp('waktu')->useCurrent();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('aspirasi_id')->nullable()->constrained('aspirasi')->cascadeOnDelete();
            $table->string('pesan', 255);
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
            $table->index(['pengguna_id', 'dibaca']);
        });

        Schema::create('log_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('label', 60)->nullable(); // "Sistem", "Penyampai anonim", "Tidak dikenal"
            $table->string('peran', 4)->nullable();
            $table->string('aksi', 255);
            $table->string('objek', 255)->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('waktu')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        foreach (['log_audit', 'notifikasi', 'survei_kepuasan', 'riwayat_status', 'tindak_lanjut', 'lampiran',
            'identitas_penyampai', 'aspirasi', 'aturan_sla', 'subkategori', 'kategori'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
