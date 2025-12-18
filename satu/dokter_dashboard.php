<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
  header("location:index.php?pesan=belum_login");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Dokter | SIMRS (Satu)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .pasien-item { cursor: pointer; transition: 0.2s; border-left: 4px solid transparent; }
        .pasien-item:hover { background-color: #e9ecef; border-left: 4px solid #0d6efd; }
        .pasien-item.active { background-color: #cfe2ff; border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">
            <i class="bi bi-person-badge me-2"></i>DASHBOARD DOKTER
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Keluar</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">

        <!-- ===== LIST ANTRIAN ===== -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold text-primary">
                    <i class="bi bi-list-ul me-2"></i> Antrian Masuk
                </div>
                <div class="card-body p-0">
                    <div id="list-antrian" class="list-group list-group-flush">
                        <div class="text-center py-4 text-muted">Memuat antrian...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== FORM PEMERIKSAAN ===== -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold text-success d-flex justify-content-between">
                    <span>
                        <i class="bi bi-stethoscope me-2"></i> Pemeriksaan Pasien
                    </span>
                    <span class="fw-bold text-danger" id="timer">00:00:00</span>
                </div>

                <div class="card-body" id="area-form">
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-person-lines-fill fs-1 mb-3 opacity-50"></i>
                        <h5>Belum ada pasien dipilih</h5>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
let timerInterval;
let seconds = 0;

function loadListAntrian(){
    $('#list-antrian').load('get_list_antrian_html.php');
}
setInterval(loadListAntrian, 3000);
loadListAntrian();

$(document).on('click', '.btn-periksa', function(){
    const idPasien = $(this).data('id');

    $('.pasien-item').removeClass('active');
    $(this).closest('.pasien-item').addClass('active');

    resetTimer();
    startTimer();

    $('#area-form').html(`
        <input type="hidden" id="durasi_pemeriksaan" value="0">

        <div id="formContent" class="mb-3 text-muted">
            Memuat data medis...
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Penjelasan Pemeriksaan</label>
            <textarea class="form-control" id="penjelasan" rows="4" placeholder="Tuliskan penjelasan hasil pemeriksaan..."></textarea>
        </div>

        <button class="btn btn-success w-100" id="btnSimpan">
            <i class="bi bi-save me-1"></i>
            Simpan Pemeriksaan
        </button>
    `);

    $('#formContent').load('get_form_pemeriksaan.php?id=' + idPasien);

    $(document).off('click', '#btnSimpan').on('click', '#btnSimpan', function(e){
        e.preventDefault();
        stopTimer();
        $('#durasi_pemeriksaan').val(seconds);

        // If the get_form_pemeriksaan has a form, submit it programmatically
        const form = $('#formContent').find('form');
        if(form.length){
            // append durasi as hidden
            if(!form.find('input[name="durasi"]').length) form.append('<input type="hidden" name="durasi" value="'+seconds+'">');
            form.submit();
        } else {
            alert('Form tidak ditemukan.');
        }
    });
});

function startTimer(){
    timerInterval = setInterval(() => { seconds++; $('#timer').text(formatTime(seconds)); }, 1000);
}
function stopTimer(){ clearInterval(timerInterval); }
function resetTimer(){ clearInterval(timerInterval); seconds = 0; $('#timer').text('00:00:00'); }
function formatTime(sec){ const h = String(Math.floor(sec / 3600)).padStart(2,'0'); const m = String(Math.floor((sec % 3600) / 60)).padStart(2,'0'); const s = String(sec % 60).padStart(2,'0'); return `${h}:${m}:${s}`; }
</script>

</body>
</html>