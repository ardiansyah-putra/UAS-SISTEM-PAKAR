const form = document.getElementById('formDiagnosa');
const daftarGejalaEl = document.getElementById('daftarGejala');
const hasilEl = document.getElementById('hasilDiagnosa');
const btnReset = document.getElementById('btnReset');

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

async function loadGejala() {
  try {
    const res = await fetch('api/gejala.php');
    const data = await res.json();

    if (!res.ok || !Array.isArray(data.gejala)) {
      daftarGejalaEl.innerHTML = '<div class="alert">Gagal memuat daftar gejala.</div>';
      return;
    }

    if (data.gejala.length === 0) {
      daftarGejalaEl.innerHTML = '<p>Belum ada data gejala. Tambahkan lewat Menu Admin.</p>';
      return;
    }

    daftarGejalaEl.innerHTML = data.gejala.map((g) => `
      <label class="gejala-item">
        <input type="checkbox" name="gejala[]" value="${Number(g.id)}">
        <span><strong>${escapeHtml(g.kode)}</strong> — ${escapeHtml(g.nama)}</span>
      </label>
    `).join('');
  } catch {
    daftarGejalaEl.innerHTML = '<div class="alert">Tidak dapat terhubung ke server.</div>';
  }
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const checked = [...document.querySelectorAll('input[name="gejala[]"]:checked')]
    .map((el) => Number(el.value));

  if (checked.length === 0) {
    hasilEl.innerHTML = '<div class="alert" style="margin-top:1rem;">Pilih minimal satu gejala terlebih dahulu.</div>';
    return;
  }

  hasilEl.innerHTML = '<p style="margin-top:1rem;">Memproses aturan Forward Chaining...</p>';

  try {
    const res = await fetch('api/diagnosa.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ gejala_ids: checked }),
    });
    const data = await res.json();

    if (!res.ok) {
      hasilEl.innerHTML = `<div class="alert" style="margin-top:1rem;">${escapeHtml(data.error || 'Terjadi kesalahan')}</div>`;
      return;
    }

    let html = '';
    if (data.matches_exact.length > 0) {
      html += '<h3>Hasil Cocok Penuh (Rule Terpenuhi)</h3>';
      for (const p of data.matches_exact) {
        html += `
          <div class="result-box">
            <strong>${escapeHtml(p.kode)} — ${escapeHtml(p.nama)}</strong> (100% aturan terpenuhi)
            <p>${escapeHtml(p.deskripsi)}</p>
            <p><strong>Saran awal:</strong> ${escapeHtml(p.solusi)}</p>
          </div>
        `;
      }
    } else {
      html += '<div class="alert" style="margin-top:1rem;">Belum ada aturan yang terpenuhi 100%. Berikut kandidat terdekat:</div>';
    }

    if (data.candidates.length > 0) {
      html += '<h4>Kandidat / Kemiripan Aturan</h4><table><thead><tr><th>Penyakit</th><th>Cocok</th><th>Persentase</th></tr></thead><tbody>';
      for (const c of data.candidates) {
        html += `<tr><td>${escapeHtml(c.kode)} - ${escapeHtml(c.nama)}</td><td>${c.matched}/${c.total}</td><td>${c.persen}%</td></tr>`;
      }
      html += '</tbody></table>';
    }

    hasilEl.innerHTML = html;
  } catch {
    hasilEl.innerHTML = '<div class="alert" style="margin-top:1rem;">Gagal menghubungi server.</div>';
  }
});

btnReset.addEventListener('click', () => {
  form.reset();
  hasilEl.innerHTML = '';
});

loadGejala();