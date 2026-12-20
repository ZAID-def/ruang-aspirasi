<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/** Menghitung tenggat SLA dalam jam kerja / hari kerja sekolah (Tabel III.12). */
class JamKerja
{
    private function batas(CarbonImmutable $t, string $jam): CarbonImmutable
    {
        [$h, $m] = array_map('intval', explode(':', $jam));

        return $t->setTime($h, $m);
    }

    private function hariKerja(CarbonImmutable $t): bool
    {
        return in_array($t->dayOfWeekIso, config('aspirasi.hari_kerja'), true);
    }

    /** Geser waktu ke dalam jam kerja terdekat. */
    public function normalisasi(CarbonInterface $waktu): CarbonImmutable
    {
        $t = CarbonImmutable::instance($waktu)->setSecond(0)->setMicrosecond(0);
        for ($i = 0; $i < 14; $i++) {
            $mulai = $this->batas($t, config('aspirasi.jam_mulai'));
            $selesai = $this->batas($t, config('aspirasi.jam_selesai'));
            if ($this->hariKerja($t) && $t->lessThan($selesai)) {
                return $t->lessThan($mulai) ? $mulai : $t;
            }
            $t = $this->batas($t->addDay(), config('aspirasi.jam_mulai'));
        }

        return $t;
    }

    public function tambahJam(CarbonInterface $mulai, int $jam): CarbonImmutable
    {
        $t = $this->normalisasi($mulai);
        $sisa = $jam * 60;
        while (true) {
            $tutup = $this->batas($t, config('aspirasi.jam_selesai'));
            $tersedia = $t->diffInMinutes($tutup);
            if ($sisa <= $tersedia) {
                return $t->addMinutes($sisa);
            }
            $sisa -= $tersedia;
            $t = $this->normalisasi($tutup->addMinute());
        }
    }

    public function tambahHari(CarbonInterface $mulai, int $hari): CarbonImmutable
    {
        $t = $this->normalisasi($mulai);
        for ($i = 0; $i < $hari; $i++) {
            $t = $t->addDay();
            while (! $this->hariKerja($t)) {
                $t = $t->addDay();
            }
        }

        return $t;
    }

    public function tambah(CarbonInterface $mulai, int $nilai, string $satuan): CarbonImmutable
    {
        return $satuan === 'jam' ? $this->tambahJam($mulai, $nilai) : $this->tambahHari($mulai, $nilai);
    }
}
