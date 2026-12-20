<?php

namespace App\Console\Commands;

use App\Models\Pengguna;
use App\Models\Peran;
use App\Models\Unit;
use Illuminate\Console\Command;

/** Membuat akun Pengelola Aspirasi pertama untuk pemakaian nyata (tanpa data simulasi). */
class BuatPengelolaCommand extends Command
{
    protected $signature = 'aspirasi:buat-pengelola';

    protected $description = 'Buat akun Pengelola Aspirasi pertama';

    public function handle(): int
    {
        if (! Peran::where('kode', 'PG')->exists()) {
            $this->error('Data master belum ada. Jalankan: php artisan db:seed --class=MasterDataSeeder');

            return self::FAILURE;
        }
        $ni = strtoupper($this->ask('Nomor induk'));
        if (Pengguna::where('nomor_induk', $ni)->exists()) {
            $this->error('Nomor induk sudah terdaftar.');

            return self::FAILURE;
        }
        $nama = $this->ask('Nama lengkap');
        $kelompok = $this->choice('Kelompok', ['pegawai', 'guru'], 0);
        do {
            $sandi = $this->secret('Kata sandi (minimal 8 karakter)');
        } while (strlen((string) $sandi) < 8);
        $p = Pengguna::create(['nomor_induk' => $ni, 'nama' => $nama, 'kelompok' => $kelompok, 'jabatan' => 'Pengelola aspirasi',
            'unit_id' => Unit::where('kode', 'TU')->value('id'), 'password' => $sandi, 'aktif' => true]);
        $p->peran()->sync(Peran::whereIn('kode', ['P', 'PG'])->pluck('id'));
        $this->info("Akun {$nama} ({$ni}) dibuat sebagai Penyampai dan Pengelola Aspirasi. Tambahkan pengguna lain lewat menu Data master.");

        return self::SUCCESS;
    }
}
