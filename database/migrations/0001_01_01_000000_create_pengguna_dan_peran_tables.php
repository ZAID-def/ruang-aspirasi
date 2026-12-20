<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Entitas pengguna, peran, pengguna_peran, dan unit (Tabel III.13).
 * Pengguna hanya guru dan pegawai SMK IT Baitul Aziz Majalaya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->unsignedBigInteger('koordinator_id')->nullable();
            $table->timestamps();
        });

        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_induk', 30)->unique();
            $table->string('nama', 120);
            $table->string('email', 150)->nullable()->unique();
            $table->string('password');
            $table->enum('kelompok', ['guru', 'pegawai']);
            $table->string('jabatan', 150)->nullable();
            $table->foreignId('unit_id')->nullable()->constrained('unit')->nullOnDelete();
            $table->boolean('aktif')->default(true);
            $table->timestamp('waktu_persetujuan')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('unit', function (Blueprint $table) {
            $table->foreign('koordinator_id')->references('id')->on('pengguna')->nullOnDelete();
        });

        Schema::create('peran', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 4)->unique();
            $table->string('nama_peran', 60);
        });

        Schema::create('pengguna_peran', function (Blueprint $table) {
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('peran_id')->constrained('peran')->cascadeOnDelete();
            $table->primary(['pengguna_id', 'peran_id']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('pengguna_peran');
        Schema::dropIfExists('peran');
        Schema::table('unit', fn (Blueprint $t) => $t->dropForeign(['koordinator_id']));
        Schema::dropIfExists('pengguna');
        Schema::dropIfExists('unit');
    }
};
