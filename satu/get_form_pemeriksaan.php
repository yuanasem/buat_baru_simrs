<?php
include 'koneksi.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT id, kode_poli, nomor, CONCAT(kode_poli, LPAD(nomor,3,'0')) AS display, nama_pasien, dokter_tujuan, status FROM antrian WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
if (!$data) { echo "Data tidak ditemukan."; exit; }

// poli name
$p = $conn->prepare("SELECT name FROM poli WHERE code = ?");
$p->bind_param('s', $data['kode_poli']);
$p->execute();
$pnRes = $p->get_result();
$pn = ($pnRes && $pnRes->num_rows) ? $pnRes->fetch_assoc()['name'] : $data['kode_poli'];
?>

<div class="alert alert-primary d-flex align-items-center">
    <i class="bi bi-person-circle fs-2 me-3"></i>
    <div>
        <h5 class="mb-0 fw-bold"><?= htmlspecialchars($data['nama_pasien']) ?></h5>
        <small>Nomor: <?= htmlspecialchars($data['display']) ?> | Poli: <?= htmlspecialchars($pn) ?></small>
    </div>
</div>

<form action="proses_dokter.php" method="post">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <div class="mb-3">
        <label class="form-label fw-bold">Dokter Tujuan</label>
        <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($data['dokter_tujuan']) ?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold text-primary">Diagnosa Dokter</label>
        <textarea name="diagnosa" class="form-control" rows="4" required placeholder="Tulis diagnosa lengkap..."></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold text-primary">Resep Obat</label>
        <textarea name="resep" class="form-control" rows="4" required placeholder="Tulis resep obat..."></textarea>
    </div>

    <hr>
    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success btn-lg fw-bold" onclick="return confirm('Selesaikan pemeriksaan pasien ini?')">
            <i class="bi bi-check-circle me-2"></i> SIMPAN & SELESAI
        </button>
    </div>
</form>