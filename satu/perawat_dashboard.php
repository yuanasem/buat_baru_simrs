<?php include 'koneksi.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Perawat Dashboard</title>
</head>
<body>
  <h2>Perawat Dashboard</h2>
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
  <button id="call_next">Panggil Next</button>
  <div id="message"></div>
  <div id="list"></div>

<script>
async function fetchList(){
  const p = document.getElementById('poli').value;
  const res = await fetch('get_list_antrian.php?poli='+p);
  const data = await res.json();
  const el = document.getElementById('list'); el.innerHTML='';
  data.forEach(r => {
    const d = document.createElement('div');
    d.innerHTML = `<strong>${r.display}</strong> - ${r.nama_pasien||''} - ${r.status} <button onclick="updateStatus(${r.id}, 'done')">Done</button> <button onclick="updateStatus(${r.id}, 'cancelled')">Cancel</button>`;
    el.appendChild(d);
  });
}
async function updateStatus(id, status){
  const res = await fetch('update_status.php', {method:'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({id, status})});
  const j = await res.json();
  document.getElementById('message').innerText = j.success ? 'Updated' : ('Error: '+(j.error||''));
  fetchList();
}
async function callNext(){
  const p = document.getElementById('poli').value;
  const res = await fetch('call_next.php', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'poli='+p});
  const j = await res.json();
  if (j.success) document.getElementById('message').innerText = 'Panggil: '+j.display; else document.getElementById('message').innerText = (j.message||j.error||'No next');
  fetchList();
}

document.getElementById('refresh').addEventListener('click', fetchList);
document.getElementById('poli').addEventListener('change', fetchList);
document.getElementById('call_next').addEventListener('click', callNext);
fetchList();
setInterval(fetchList, 5000);
</script>
</body>
</html>