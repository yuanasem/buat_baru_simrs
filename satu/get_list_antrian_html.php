<?php
include 'koneksi.php';

// Ambil pasien status 'called' (Dipanggil) atau 'ongoing'
$query = $conn->query("SELECT id, kode_poli, nomor, CONCAT(kode_poli, LPAD(nomor,3,'0')) AS no, nama_pasien, status FROM antrian WHERE status IN ('called','ongoing') ORDER BY updated_at DESC");

if($query->num_rows == 0){
    echo '<div class="p-4 text-center text-muted small"><em>Tidak ada pasien antri di poli ini.</em></div>';
    exit;
}

while($row = $query->fetch_assoc()){
    $p = $conn->query("SELECT name FROM poli WHERE code='".$conn->real_escape_string($row['kode_poli'])."'");
    $pn = ($p && $p->num_rows>0) ? $p->fetch_assoc()['name'] : $row['kode_poli'];
    ?>
    <div class="list-group-item list-group-item-action p-3 pasien-item">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h6 class="mb-1 fw-bold text-primary"><?= htmlspecialchars($row['nama_pasien']) ?></h6>
            <small class="badge bg-warning text-dark"><?= $row['no'] ?></small>
        </div>
        <p class="mb-1 small text-muted">Poli: <?= htmlspecialchars($pn) ?></p>
        <button class="btn btn-sm btn-outline-primary w-100 mt-2 btn-periksa" data-id="<?= $row['id'] ?>">
            <i class="bi bi-arrow-right me-1"></i> Periksa Pasien
        </button>
    </div>
<?php } ?>