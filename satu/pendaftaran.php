<?php include 'koneksi.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pendaftaran Antrian</title>
</head>
<body>
  <h2>Pendaftaran Antrian</h2>
  <form id="daftarForm">
    <label>Nama Pasien: <input type="text" name="nama" id="nama" required></label><br>
    <label>Poli:
      <select name="kode_poli" id="kode_poli" required>
        <option value="">-- Memuat poli --</option>
      </select>
    </label><br>
    <label>Dokter Tujuan:
      <select name="dokter" id="dokter">
        <option value="">-- Pilih poli terlebih dahulu --</option>
      </select>
    </label><br>
    <button type="submit">Daftar</button>
  </form>

  <div id="result" style="margin-top:10px;color:green;"></div>

  <script>
  async function loadPoli(){
    const res = await fetch('get_poli.php');
    const data = await res.json();
    const sel = document.getElementById('kode_poli');
    sel.innerHTML = '<option value="">-- Pilih Poli --</option>';
    data.forEach(p=>{ const o = document.createElement('option'); o.value = p.code; o.text = p.name; sel.appendChild(o); });
  }
  async function loadDokter(kode){
    const sel = document.getElementById('dokter');
    sel.innerHTML = '<option value="">-- Memuat dokter --</option>';
    const res = await fetch('get_doctors.php?kode=' + encodeURIComponent(kode));
    const data = await res.json();
    sel.innerHTML = '<option value="">-- Pilih Dokter (opsional) --</option>';
    data.forEach(d=>{ const o = document.createElement('option'); o.value = d.username ? d.username : d.dokter; o.text = d.dokter ? d.dokter : (d.username||''); sel.appendChild(o); });
  }
  document.getElementById('kode_poli').addEventListener('change', e=>{ loadDokter(e.target.value); });
  document.getElementById('daftarForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const nama = document.getElementById('nama').value;
    const kode = document.getElementById('kode_poli').value;
    const dokter = document.getElementById('dokter').value;
    const fd = new FormData(); fd.append('nama', nama); fd.append('kode_poli', kode); fd.append('dokter', dokter);
    const res = await fetch('proses_daftar.php', {method:'POST', body: fd});
    const j = await res.json();
    if (j.success) document.getElementById('result').innerText = 'Pendaftaran berhasil. Nomor: ' + j.display;
    else document.getElementById('result').innerText = 'Error: ' + (j.error || 'unknown');
  });

  loadPoli();
  </script>
</body>
</html>