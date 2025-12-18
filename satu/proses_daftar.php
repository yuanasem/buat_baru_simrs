<?php
include 'koneksi.php';
header('Content-Type: application/json');

$kode = isset($_POST['kode_poli']) ? strtoupper(trim($_POST['kode_poli'])) : '';
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$dokter = isset($_POST['dokter']) ? trim($_POST['dokter']) : null;
$valid = ['A','J','S','P','G'];
if (!$kode || !$nama || !in_array($kode, $valid)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Invalid input']);
    exit;
}
$hari = date('Y-m-d');

try {
    $conn->begin_transaction();
    $stmt = $conn->prepare("SELECT COALESCE(MAX(nomor),0) AS last FROM antrian WHERE kode_poli = ? AND hari = ? FOR UPDATE");
    $stmt->bind_param('ss', $kode, $hari);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $last = (int)$row['last'];
    $nomor = $last + 1;

    $ins = $conn->prepare("INSERT INTO antrian (nomor, kode_poli, nama_pasien, dokter_tujuan, status, hari, created_at) VALUES (?, ?, ?, ?, 'waiting', ?, NOW())");
    $ins->bind_param('issss', $nomor, $kode, $nama, $dokter, $hari);
    if (!$ins->execute()) {
        throw new Exception($ins->error);
    }
    $conn->commit();
    $display = $kode . str_pad($nomor, 3, '0', STR_PAD_LEFT);
    echo json_encode(['success'=>true,'display'=>$display,'nomor'=>$nomor]);
} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
}
?>