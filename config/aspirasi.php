<?php

return [
    // Hari kerja (1 = Senin ... 7 = Minggu) dan jam kerja sekolah untuk menghitung tenggat SLA.
    'hari_kerja' => array_map('intval', explode(',', env('ASPIRASI_HARI_KERJA', '1,2,3,4,5'))),
    'jam_mulai' => env('ASPIRASI_JAM_MULAI', '07:00'),
    'jam_selesai' => env('ASPIRASI_JAM_SELESAI', '15:00'),

    // Batas konfirmasi/pembukaan kembali setelah status Selesai (hari kalender, KF-11).
    'hari_konfirmasi' => (int) env('ASPIRASI_HARI_KONFIRMASI', 7),

    // Lampiran (KF-02).
    'maks_lampiran' => 3,
    'maks_ukuran_kb' => 5120,
];
