<?php
include 'koneksi.php';
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { http_response_code(400); echo json_encode(['error'=>'Invalid json']); exit; }
$id = isset($input['id']) ? (int)$input['id'] : 0;
$status = isset($input['status']) ? $input['status'] : '';
$allowed = ['waiting','called','ongoing','done','cancelled'];
if (!$id || !in_array($status, $allowed)) { http_response_code(400); echo json_encode(['error'=>'Invalid input']); exit; }
$stmt = $conn->prepare("UPDATE antrian SET status = ?, updated_at = NOW() WHERE id = ?");
$stmt->bind_param('si', $status, $id);
if ($stmt->execute()) echo json_encode(['success'=>true]); else { http_response_code(500); echo json_encode(['success'=>false,'error'=>$stmt->error]); }
?>