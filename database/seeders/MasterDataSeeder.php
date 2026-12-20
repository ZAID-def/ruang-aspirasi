<?php

namespace Database\Seeders;

use App\Models\AturanSla;
use App\Models\Kategori;
use App\Models\Peran;
use App\Models\Subkategori;
use App\Models\Unit;
use Illuminate\Database\Seeder;

/** Data master awal: peran (Tabel III.7), unit, taksonomi (Tabel III.14), SLA (Tabel III.12). */
class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['P' => 'Penyampai', 'PG' => 'Pengelola Aspirasi', 'UN' => 'Unit Penanggung Jawab', 'PM' => 'Pimpinan'] as $k => $n) {
            Peran::updateOrCreate(['kode' => $k], ['nama_peran' => $n]);
        }
        $unit = [];
        foreach (['SAR' => 'Sarana dan Prasarana', 'TU' => 'Tata Usaha', 'TIK' => 'Teknologi Informasi', 'PIM' => 'Pimpinan'] as $k => $n) {
            $unit[$k] = Unit::updateOrCreate(['kode' => $k], ['nama' => $n])->id;
        }
        $kat = ['SAR' => 'Sarana dan Prasarana', 'KBR' => 'Kebersihan dan Lingkungan', 'AMN' => 'Keamanan dan Keselamatan',
            'ADM' => 'Layanan Administrasi', 'TIK' => 'Layanan Teknologi Informasi', 'KPG' => 'Kepegawaian dan Kesejahteraan', 'TKB' => 'Tata Kelola dan Kebijakan'];
        $katId = [];
        foreach ($kat as $k => $n) {
            $katId[$k] = Kategori::updateOrCreate(['kode' => $k], ['nama' => $n])->id;
        }
        // kode, nama, unit default, urgensi default, sensitif, keselamatan
        $sub = [
            ['SAR-01', 'Ruang kelas dan perabot', 'SAR', 'Sedang'], ['SAR-02', 'Laboratorium dan peralatan praktik', 'SAR', 'Sedang'],
            ['SAR-03', 'Toilet dan air bersih', 'SAR', 'Sedang'], ['SAR-04', 'Ruang guru dan ruang kerja', 'SAR', 'Rendah'],
            ['KBR-01', 'Kebersihan area', 'SAR', 'Rendah'], ['KBR-02', 'Pengelolaan sampah', 'SAR', 'Rendah'], ['KBR-03', 'Taman dan area terbuka', 'SAR', 'Rendah'],
            ['AMN-01', 'Akses dan kunci ruang', 'SAR', 'Sedang'], ['AMN-02', 'Kehilangan barang', 'SAR', 'Sedang'], ['AMN-03', 'Parkir', 'SAR', 'Rendah'],
            ['AMN-04', 'Bahaya kelistrikan', 'SAR', 'Tinggi', false, true], ['AMN-05', 'Kerusakan struktur bangunan', 'SAR', 'Tinggi', false, true],
            ['AMN-06', 'Kondisi darurat dan kesehatan kerja', 'SAR', 'Tinggi', false, true],
            ['ADM-01', 'Persuratan', 'TU', 'Rendah'], ['ADM-02', 'Administrasi kepegawaian', 'TU', 'Rendah'], ['ADM-03', 'Layanan keuangan internal', 'TU', 'Sedang'],
            ['TIK-01', 'Jaringan internet', 'TIK', 'Sedang'], ['TIK-02', 'Komputer dan proyektor', 'TIK', 'Sedang'], ['TIK-03', 'Akun aplikasi sekolah', 'TIK', 'Rendah'],
            ['KPG-01', 'Jadwal dan beban kerja', 'TU', 'Rendah'], ['KPG-02', 'Pengembangan kompetensi', 'TU', 'Rendah'], ['KPG-03', 'Fasilitas kesejahteraan', 'TU', 'Rendah'],
            ['KPG-04', 'Hak dan kesejahteraan kepegawaian', 'PIM', 'Sedang', true], ['KPG-08', 'Hubungan kerja dan perlakuan', 'PIM', 'Sedang', true],
            ['TKB-01', 'Usulan kebijakan atau prosedur', 'PIM', 'Rendah'], ['TKB-02', 'Komunikasi internal', 'PIM', 'Rendah'],
            ['TKB-03', 'Dugaan pelanggaran kebijakan internal', 'PIM', 'Sedang', true],
        ];
        foreach ($sub as $s) {
            Subkategori::updateOrCreate(['kode' => $s[0]], [
                'kategori_id' => $katId[substr($s[0], 0, 3)], 'nama' => $s[1], 'unit_default_id' => $unit[$s[2]],
                'urgensi_default' => $s[3], 'sensitif' => $s[4] ?? false, 'keselamatan' => $s[5] ?? false, 'aktif' => true,
            ]);
        }
        foreach ([['Tinggi', 4, 'jam', 2, 'hari'], ['Sedang', 1, 'hari', 7, 'hari'], ['Rendah', 1, 'hari', 14, 'hari']] as [$g, $v, $sv, $p, $sp]) {
            AturanSla::firstOrCreate(['urgensi' => $g], ['batas_verifikasi' => $v, 'satuan_verifikasi' => $sv, 'batas_penyelesaian' => $p, 'satuan_penyelesaian' => $sp]);
        }
    }
}
