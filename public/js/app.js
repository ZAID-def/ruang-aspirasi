// Ruang Aspirasi — interaksi kecil tanpa build tool.
(() => {
  const kat = document.getElementById('a-kat');
  const sub = document.getElementById('a-sub');
  const hint = document.getElementById('a-subhint');
  if (kat && sub) {
    const data = JSON.parse(document.getElementById('data-sub').textContent);
    const isi = (pilih) => {
      const list = data.filter(s => s.kategori === kat.value);
      sub.disabled = !kat.value;
      sub.innerHTML = kat.value ? '<option value="">Pilih subkategori</option>' : '<option value="">Pilih kategori dahulu</option>';
      for (const s of list) {
        const o = document.createElement('option');
        o.value = s.id; o.textContent = s.kode + ' · ' + s.nama; if (String(s.id) === String(pilih)) o.selected = true;
        sub.appendChild(o);
      }
      tampilHint();
    };
    const tampilHint = () => {
      const s = data.find(x => String(x.id) === sub.value);
      hint.textContent = s ? s.hint : '';
    };
    kat.addEventListener('change', () => isi(''));
    sub.addEventListener('change', tampilHint);
    // Setelah error validasi: pulihkan kategori dari subkategori yang tadi dipilih.
    const lama = sub.dataset.old || '';
    if (lama && !kat.value) {
      const s = data.find(x => String(x.id) === lama);
      if (s) kat.value = s.kategori;
    }
    if (kat.value) isi(lama);
  }
  const file = document.getElementById('a-file');
  if (file) {
    file.addEventListener('change', () => {
      const ul = document.getElementById('a-files');
      ul.innerHTML = '';
      const fs = [...file.files];
      let pesan = '';
      if (fs.length > 3) pesan = 'Maksimal 3 berkas.';
      const besar = fs.find(f => f.size > 5 * 1024 * 1024);
      if (besar) pesan = besar.name + ' melebihi 5 MB.';
      if (pesan) { file.value = ''; const li = document.createElement('li'); li.className = 'err'; li.textContent = pesan; ul.appendChild(li); return; }
      for (const f of fs) { const li = document.createElement('li'); li.textContent = f.name + ' · ' + (f.size / 1048576).toFixed(1).replace('.', ',') + ' MB'; ul.appendChild(li); }
    });
  }
  // Waktu pengisian formulir (KNF-05)
  const fa = document.getElementById('fa');
  if (fa) {
    let t0 = null;
    fa.addEventListener('input', () => { if (!t0) t0 = Date.now(); }, { once: false });
    fa.addEventListener('submit', () => { const d = document.getElementById('a-durasi'); if (d && t0) d.value = Math.round((Date.now() - t0) / 1000); });
  }
  document.querySelectorAll('[data-konfirmasi]').forEach(el => el.addEventListener('submit', e => {
    if (!window.confirm(el.dataset.konfirmasi)) e.preventDefault();
  }));
  document.querySelectorAll('tr[data-href]').forEach(tr => {
    tr.addEventListener('click', e => { if (!e.target.closest('a,button,input,select')) location.href = tr.dataset.href; });
    tr.addEventListener('keydown', e => { if (e.key === 'Enter') location.href = tr.dataset.href; });
  });
  const rs = document.getElementById('rolesel');
  if (rs) rs.addEventListener('change', () => rs.form.submit());
})();

// Lokasi: tampilkan isian manual bila memilih "Lainnya".
document.querySelectorAll('.lokasi-pilih').forEach(box => {
  const sel = box.querySelector('select');
  const lain = box.querySelector('.lokasi-lain');
  const input = lain.querySelector('input');
  const atur = () => {
    const manual = sel.value === box.dataset.lainnya;
    lain.hidden = !manual;
    input.required = manual;
    if (manual && document.activeElement === sel) input.focus();
  };
  sel.addEventListener('change', atur);
  atur();
});
