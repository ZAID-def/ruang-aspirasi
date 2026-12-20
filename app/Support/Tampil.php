<?php

namespace App\Support;

use App\Models\Aspirasi;
use Carbon\CarbonInterface;
use Illuminate\Support\HtmlString;

/** Pembantu tampilan Blade. */
class Tampil
{
    public static function status(?string $s): HtmlString
    {
        $i = array_search($s, Aspirasi::STATUS, true);

        return new HtmlString('<span class="badge st'.($i === false ? 0 : $i).'">'.e($s).'</span>');
    }

    public static function urgensi(?string $u): HtmlString
    {
        return new HtmlString('<span class="urg u-'.e($u).'">'.e($u).'</span>');
    }

    public static function waktu(?CarbonInterface $t, bool $panjang = false): string
    {
        if (! $t) {
            return '—';
        }

        return $t->locale('id')->translatedFormat($panjang ? 'l, j F Y, H.i' : 'j M Y, H.i');
    }

    public static function durasi(int $menit): string
    {
        $menit = abs($menit);
        $h = intdiv($menit, 1440);
        $j = intdiv($menit % 1440, 60);
        $m = $menit % 60;

        return $h ? "{$h} hari {$j} jam" : ($j ? "{$j} jam".($m ? " {$m} menit" : '') : "{$m} menit");
    }

    public static function sla(Aspirasi $a): string
    {
        if (in_array($a->status, Aspirasi::AKTIF_SLA, true) && $a->tenggat) {
            $sisa = (int) now()->diffInMinutes($a->tenggat, false);

            return $sisa >= 0 ? 'Sisa '.self::durasi($sisa) : 'Lewat '.self::durasi($sisa);
        }

        return match ($a->status) {
            'Dieskalasi' => 'Melewati tenggat',
            'Perlu Klarifikasi', 'Menunggu Keputusan' => 'Dijeda',
            default => '—',
        };
    }

    public static function ukuran(int $byte): string
    {
        return $byte >= 1048576 ? number_format($byte / 1048576, 1, ',', '.').' MB' : number_format($byte / 1024, 0, ',', '.').' KB';
    }
}
