<?php include 'koneksi.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Layar Antrian</title>
  <style>body{font-family:Arial} .box{padding:10px;border:1px solid #ddd;margin:8px;width:200px}</style>
</head>
<body>
  <h2>Layar Antrian</h2>
  <label>Pilih Poli: 
    <select id="poli">
      <option value="A">Anak</option>
      <option value="J">Jantung</option>
      <option value="S">Syaraf</option>
      <option value="P">Penyakit Dalam</option>
      <option value="G">Gigi</option>
    </select>
  </label>
  <button id="refresh">Refresh</button>
  <div id="list"></div>

  <script>
    async function fetchList(){
      const p = document.getElementById('poli').value;
      const res = await fetch('get_antrian.php?poli='+p);
      const data = await res.json();
      const el = document.getElementById('list');
      el.innerHTML = '';
      data.forEach(r => {
        const d = document.createElement('div'); d.className='box';
        d.innerHTML = `<strong>${r.display}</strong><br>${r.nama_pasien||''}<br>Status: ${r.status}`;
        el.appendChild(d);
      });
    }
    document.getElementById('refresh').addEventListener('click', fetchList);
    document.getElementById('poli').addEventListener('change', fetchList);
    fetchList();
    setInterval(fetchList, 5000);
  </script>
</body>
</html>