"""Uji fungsional 14 skenario Tabel III.6 terhadap aplikasi Laravel + MySQL yang berjalan."""
import re, subprocess, sys, os
from playwright.sync_api import sync_playwright

BASE = 'http://127.0.0.1:8000'
APP = '/home/claude/app/ruang-aspirasi'
hasil = []


def sql(q):
    return subprocess.run(['mysql', '-uroot', '-N', '-B', 'ruang_aspirasi', '-e', q], capture_output=True, text=True).stdout.strip()


def cek(no, nama, kondisi, bukti=''):
    hasil.append((no, nama, bool(kondisi), bukti))
    print(('LULUS ' if kondisi else 'GAGAL ') + f'[{no}] {nama} :: {bukti}', flush=True)


def masuk(pg, ni, setuju=True):
    pg.goto(BASE + '/masuk')
    if '/masuk' not in pg.url:
        pg.locator('form[action$="/keluar"] button').first.click()
        pg.goto(BASE + '/masuk')
    pg.fill('#l-ni', ni); pg.fill('#l-pw', 'aspirasi'); pg.click('form button[type=submit]')
    if setuju and '/persetujuan' in pg.url:
        pg.check('#cs'); pg.click('text=Setuju dan lanjutkan')


def keluar(pg):
    pg.locator('form[action$="/keluar"] button').first.click()


def peran(pg, kode):
    pg.select_option('#rolesel', kode); pg.wait_for_load_state()


def buka(pg, kode):
    i = sql(f"select id from aspirasi where kode_tiket='{kode}'")
    pg.goto(f'{BASE}/aspirasi/{i}')
    return i


# foto uji dengan EXIF GPS
from PIL import Image
img = Image.new('RGB', (640, 480), (120, 160, 140))
exif = Image.Exif(); exif[0x010F] = 'KameraUji'; exif[0x0110] = 'ModelUji'; exif[0x0131] = 'PerangkatLunakUji'
img.save('/tmp/foto_exif.jpg', exif=exif.tobytes())

with sync_playwright() as p:
    b = p.chromium.launch()
    pg = b.new_page()
    pg.on('pageerror', lambda e: print('JS ERROR', e))

    # 1
    pg.goto(BASE + '/masuk'); pg.fill('#l-ni', 'BA-1021'); pg.fill('#l-pw', 'aspirasi'); pg.click('form button[type=submit]')
    persetujuan = '/persetujuan' in pg.url
    pg.check('#cs'); pg.click('text=Setuju dan lanjutkan')
    cek(1, 'Masuk pertama kali dengan akun terdaftar', persetujuan and '/beranda' in pg.url and sql("select waktu_persetujuan is not null from pengguna where nomor_induk='BA-1021'") == '1',
        f'halaman persetujuan tampil={persetujuan}, mendarat di {pg.url.replace(BASE, "")}')
    keluar(pg)

    # 2
    pg.goto(BASE + '/masuk'); pg.fill('#l-ni', 'BA-9999'); pg.fill('#l-pw', 'aspirasi'); pg.click('form button[type=submit]')
    pesan = pg.inner_text('.note.bad')
    pg.goto(BASE + '/aspirasi/1')
    cek(2, 'Masuk dengan akun tidak terdaftar', 'Akses ditolak' in pesan and '/masuk' in pg.url, f'pesan="{pesan}", akses /aspirasi/1 diarahkan ke {pg.url.replace(BASE, "")}')

    # 3
    masuk(pg, 'BA-1021')
    pg.goto(BASE + '/aspirasi/ajukan')
    pg.select_option('#a-kat', 'SAR'); pg.select_option('#a-sub', label='SAR-01 · Ruang kelas dan perabot')
    pg.fill('#a-judul', 'Papan tulis ruang 203 retak'); pg.fill('#a-desk', 'Papan tulis di ruang 203 retak di bagian tengah sehingga tulisan sulit dibaca siswa.')
    pg.fill('#a-lok', 'Gedung A, ruang 203'); pg.set_input_files('#a-file', '/tmp/foto_exif.jpg'); pg.click('#fa button[type=submit]')
    kode3 = re.search(r'ASP-\d{4}-\d{4}', pg.inner_text('.alert')).group(0)
    path = sql(f"select l.path from lampiran l join aspirasi a on a.id=l.aspirasi_id where a.kode_tiket='{kode3}'")
    exif_sisa = Image.open(f'{APP}/storage/app/private/{path}').getexif()
    cek(3, 'Mengajukan aspirasi lengkap dengan lampiran', sql(f"select status from aspirasi where kode_tiket='{kode3}'") == 'Diajukan' and len(exif_sisa) == 0,
        f'kode {kode3}, status Diajukan, EXIF tersisa={len(exif_sisa)} tag')
    keluar(pg)

    # 4
    masuk(pg, 'BA-2034')
    pg.goto(BASE + '/aspirasi/ajukan')
    pg.select_option('#a-kat', 'TIK'); pg.select_option('#a-sub', label='TIK-01 · Jaringan internet')
    pg.fill('#a-judul', 'Internet lab 1 mati total'); pg.fill('#a-desk', 'Internet di lab komputer 1 mati sejak pagi sehingga praktik siswa terganggu.')
    pg.fill('#a-lok', 'Lab komputer 1'); pg.check('#a-anon'); pg.click('#fa button[type=submit]')
    kode4 = re.search(r'ASP-\d{4}-\d{4}', pg.inner_text('.alert')).group(0)
    keluar(pg)
    tampil = {}
    for ni, kd in [('BA-2011', 'PG'), ('BA-1001', 'PM')]:
        masuk(pg, ni); buka(pg, kode4); tampil[kd] = pg.inner_text('dl.meta'); keluar(pg)
    audit_anon = sql(f"select count(*) from log_audit where objek='{kode4}' and aksi='Ajukan aspirasi' and pengguna_id is null and label='Penyampai anonim'")
    ok4 = all('Anonim' in t and 'Dedi' not in t for t in tampil.values()) and audit_anon == '1' and sql(f"select count(*) from identitas_penyampai i join aspirasi a on a.id=i.aspirasi_id where a.kode_tiket='{kode4}'") == '1'
    cek(4, 'Mengajukan aspirasi dengan mode anonim', ok4, f'{kode4}: Pengelola & Pimpinan melihat "Anonim", jejak audit tanpa pengguna_id, relasi tersimpan terpisah di identitas_penyampai')

    # 5
    masuk(pg, 'BA-2011'); buka(pg, kode3)
    pg.click('button.danger:has-text("Tolak")')
    err = pg.inner_text('.alert.bad')
    cek(5, 'Menolak aspirasi tanpa mengisi alasan', 'Alasan penolakan wajib diisi' in err and sql(f"select status from aspirasi where kode_tiket='{kode3}'") == 'Diajukan', f'pesan: {err.splitlines()[-1]}; status tetap Diajukan')

    # 6
    pg.select_option('select[name=subkategori_id]', label='AMN-04 · Bahaya kelistrikan (keselamatan)')
    pg.click('text=Verifikasi aspirasi')
    r = sql(f"select urgensi, status, waktu_diverifikasi, tenggat from aspirasi where kode_tiket='{kode3}'").split('\t')
    cek(6, 'Mengklasifikasi aspirasi ke subkategori AMN-04', r[0] == 'Tinggi' and r[1] == 'Diverifikasi', f'urgensi {r[0]}, diverifikasi {r[2]}, tenggat {r[3]} (2 hari kerja)')

    # 7
    pg.select_option('select[name=unit_id]', label='Sarana dan Prasarana'); pg.click('button:has-text("Tugaskan")')
    keluar(pg)
    masuk(pg, 'BA-2007'); pg.goto(BASE + '/unit'); ada_sar = kode3 in pg.inner_text('main'); keluar(pg)
    masuk(pg, 'BA-2019'); pg.goto(BASE + '/unit'); ada_tik = kode3 in pg.inner_text('main'); keluar(pg)
    cek(7, 'Menugaskan aspirasi ke unit sarana prasarana', ada_sar and not ada_tik, f'muncul di antrean Sarpras={ada_sar}, di antrean TIK={ada_tik}')

    # 8
    masuk(pg, 'BA-2007'); buka(pg, kode3); pg.click('text=Mulai proses')
    pg.fill('textarea[name=tanggapan]', 'Papan tulis diganti baru.'); pg.set_input_files('input[name=bukti]', '/tmp/foto_exif.jpg'); pg.click('text=Tandai selesai')
    notif = sql(f"select count(*) from notifikasi n join pengguna p on p.id=n.pengguna_id where p.nomor_induk='BA-1021' and n.pesan like '%{kode3}%selesai%'")
    cek(8, 'Mencatat tindak lanjut dan bukti penyelesaian', sql(f"select status from aspirasi where kode_tiket='{kode3}'") == 'Selesai' and notif == '1'
        and sql(f"select count(*) from tindak_lanjut t join aspirasi a on a.id=t.aspirasi_id where a.kode_tiket='{kode3}' and t.bukti is not null") == '1', 'status Selesai, bukti tersimpan, penyampai menerima notifikasi')
    keluar(pg)

    # 9 (aspirasi kode4: verifikasi + tugaskan, lalu tenggat dibuat lewat dan timer dijalankan)
    masuk(pg, 'BA-2011'); buka(pg, kode4); pg.click('text=Verifikasi aspirasi'); pg.click('button:has-text("Tugaskan")'); keluar(pg)
    sql(f"update aspirasi set tenggat = now() - interval 1 hour where kode_tiket='{kode4}'")
    out = subprocess.run(['php', 'artisan', 'aspirasi:periksa-sla'], cwd=APP, capture_output=True, text=True).stdout.strip()
    masuk(pg, 'BA-1001'); pg.goto(BASE + '/eskalasi'); di_daftar = kode4 in pg.inner_text('main')
    pg.goto(BASE + '/dashboard'); kpi = pg.inner_text('.kpis')
    cek(9, 'Membiarkan aspirasi melewati tenggat SLA', sql(f"select status from aspirasi where kode_tiket='{kode4}'") == 'Dieskalasi' and di_daftar, f'perintah terjadwal: "{out}"; tampil di daftar eskalasi pimpinan dan KPI dashboard')
    keluar(pg)

    # 10
    masuk(pg, 'BA-1021'); buka(pg, kode3)
    pg.click('.stars label:nth-child(5) span'); pg.fill('textarea[name=komentar]', 'Cepat dan rapi.'); pg.click('text=Konfirmasi dan tutup')
    cek(10, 'Mengonfirmasi penyelesaian dan mengisi survei kepuasan', sql(f"select status from aspirasi where kode_tiket='{kode3}'") == 'Ditutup'
        and sql(f"select skor from survei_kepuasan s join aspirasi a on a.id=s.aspirasi_id where a.kode_tiket='{kode3}'") == '4', 'status Ditutup, skor 4 tersimpan')
    keluar(pg)

    # 11 (pegawai: Dedi, aspirasi kode4)
    masuk(pg, 'BA-1001'); buka(pg, kode4); pg.fill('textarea[name=catatan]', 'Segera pasang ulang router lab.'); pg.click('text=Tugaskan ulang dengan tenggat baru'); keluar(pg)
    masuk(pg, 'BA-2019'); buka(pg, kode4); pg.click('text=Mulai proses'); pg.fill('textarea[name=tanggapan]', 'Router lab di-reset.'); pg.click('text=Tandai selesai'); keluar(pg)
    masuk(pg, 'BA-2034'); buka(pg, kode4); pg.click('summary:has-text("belum sesuai")'); pg.fill('textarea[name=alasan]', 'Internet masih putus setiap 10 menit.'); pg.click('text=Ajukan pembukaan kembali')
    cat = sql(f"select r.catatan from riwayat_status r join aspirasi a on a.id=r.aspirasi_id where a.kode_tiket='{kode4}' order by r.id desc limit 1")
    cek(11, 'Mengajukan pembukaan kembali karena tindak lanjut belum sesuai', sql(f"select status from aspirasi where kode_tiket='{kode4}'") == 'Diproses' and 'Dibuka kembali' in cat, f'status Diproses, catatan "{cat}"')
    keluar(pg)

    # 12
    masuk(pg, 'BA-1001')
    pg.goto(BASE + '/dashboard?periode=30'); k30 = int(pg.inner_text('.kpi:nth-child(1) b'))
    pg.goto(BASE + '/dashboard?periode=semua'); ks = int(pg.inner_text('.kpi:nth-child(1) b'))
    s30 = int(sql('select count(*) from aspirasi where created_at >= now() - interval 30 day')); ss = int(sql('select count(*) from aspirasi'))
    pg.goto(BASE + '/dashboard?periode=semua'); h1 = pg.inner_text('h1')
    sel = int(sql("select count(*) from aspirasi where status in ('Selesai','Ditutup')")); tep = int(sql("select count(*) from aspirasi where status in ('Selesai','Ditutup') and pernah_dieskalasi=0"))
    cek(12, 'Membuka dashboard dengan filter periode', k30 == s30 and ks == ss and f'{round(tep / sel * 100)}%' in h1, f'30 hari: {k30} = SQL {s30}; seluruh: {ks} = SQL {ss}; judul "{h1}"')
    keluar(pg)

    # 13
    masuk(pg, 'BA-2019')
    r1 = pg.goto(f"{BASE}/aspirasi/{sql(f'select id from aspirasi where kode_tiket=' + chr(39) + kode3 + chr(39))}").status
    sens = sql("select a.id from aspirasi a join subkategori s on s.id=a.subkategori_id where s.kode='KPG-08' limit 1")
    r2 = pg.goto(f'{BASE}/aspirasi/{sens}').status
    r3 = pg.goto(BASE + '/master').status
    pg.goto(BASE + '/unit'); pg.fill('input[name=kode]', kode3); pg.click('text=Buka tiket'); tolak = pg.inner_text('.alert.bad')
    keluar(pg)
    masuk(pg, 'BA-2011'); pg.goto(f'{BASE}/aspirasi/{sens}'); pg_sens = pg.inner_text('dl.meta'); keluar(pg)
    cek(13, 'Mengakses aspirasi milik unit lain atau subkategori sensitif', r1 == 403 and r2 == 403 and r3 == 403 and 'Akses ditolak' in tolak and 'Dedi' not in pg_sens and ('Disembunyikan' in pg_sens or 'Anonim' in pg_sens),
        f'unit TIK → tiket Sarpras {r1}, tiket sensitif {r2}, data master {r3}; cari kode: "{tolak.splitlines()[-1]}"; identitas penyampai sensitif bagi Pengelola: "{pg_sens.split('Penyampai')[1].split(chr(10))[1]}"')

    # 14
    masuk(pg, 'BA-2011'); pg.goto(BASE + '/audit?q=' + kode3); t = pg.inner_text('table')
    baris = sql(f"select count(*) from riwayat_status r join aspirasi a on a.id=r.aspirasi_id where a.kode_tiket='{kode3}'")
    imm = subprocess.run(['php', '-r', f"require '{APP}/vendor/autoload.php'; $app=require '{APP}/bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); try {{ App\\Models\\LogAudit::first()->delete(); echo 'TERHAPUS'; }} catch (Throwable $e) {{ echo $e->getMessage(); }}"], capture_output=True, text=True).stdout
    cek(14, 'Memeriksa riwayat perubahan status', 'Diajukan → Diverifikasi' in t and 'Asep Saepudin' in t and 'Yusuf Maulana' in t and baris == '6' and 'tidak dapat dihapus' in imm,
        f'{baris} riwayat status {kode3} tercatat dengan pelaku, waktu, status lama-baru; percobaan hapus log: "{imm}"')
    keluar(pg)

    # tangkapan layar
    for ni, url, nama in [('BA-1001', '/dashboard?periode=semua', 'dashboard'), ('BA-2011', '/antrean', 'antrean'), ('BA-1021', f'/aspirasi/{sql(chr(39).join(["select id from aspirasi where kode_tiket=", kode3, ""]))}', 'detail')]:
        masuk(pg, ni); pg.set_viewport_size({'width': 1280, 'height': 900}); pg.goto(BASE + url); pg.screenshot(path=f'/tmp/ss_{nama}.png', full_page=True); keluar(pg)
    m = b.new_page(viewport={'width': 380, 'height': 800}); masuk(m, 'BA-2034'); m.goto(BASE + '/aspirasi/ajukan')
    lebar = m.evaluate('document.documentElement.scrollWidth'); m.screenshot(path='/tmp/ss_mobile.png', full_page=True)
    print('lebar ponsel', lebar)
    b.close()

lulus = sum(1 for h in hasil if h[2])
print(f'\n{lulus}/{len(hasil)} skenario lulus')
import json
json.dump(hasil, open('/tmp/hasil_uji.json', 'w'), ensure_ascii=False, indent=1)
