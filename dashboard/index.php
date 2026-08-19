<?php
require_once '../config/database.php';
include '../includes/header.php';

// Get some stats
$where_kegiatan = "1=1";
$where_dokumen = "1=1";
if ($_SESSION['role'] === 'guru') {
    $where_kegiatan = "id_user = " . (int)$_SESSION['id_user'];
    $where_dokumen = "id_kegiatan IN (SELECT id_kegiatan FROM tb_kegiatan WHERE id_user = " . (int)$_SESSION['id_user'] . ")";
}

$total_kegiatan = $pdo->query("SELECT COUNT(*) FROM tb_kegiatan WHERE $where_kegiatan")->fetchColumn();
$kegiatan_berlangsung = $pdo->query("SELECT COUNT(*) FROM tb_kegiatan WHERE status_kegiatan = 'berlangsung' AND $where_kegiatan")->fetchColumn();
$total_dokumen = $pdo->query("SELECT COUNT(*) FROM tb_dokumen WHERE $where_dokumen")->fetchColumn();
$total_foto = $pdo->query("SELECT COUNT(*) FROM tb_dokumentasi WHERE $where_dokumen")->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0 text-dark">Dashboard Ringkasan</h3>
        <p class="text-muted mb-0 small">Overview data sistem Anda hari ini.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #0ea5e9, #2563eb); color: white;">
            <div class="card-body position-relative overflow-hidden p-4">
                <i class="bi bi-calendar-event position-absolute" style="font-size: 5rem; right: -10px; bottom: -20px; opacity: 0.2;"></i>
                <h6 class="card-title fw-semibold opacity-75 mb-1">Total Kegiatan</h6>
                <h2 class="display-5 fw-bold mb-0"><?= $total_kegiatan ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
            <div class="card-body position-relative overflow-hidden p-4">
                <i class="bi bi-play-circle position-absolute" style="font-size: 5rem; right: -10px; bottom: -20px; opacity: 0.2;"></i>
                <h6 class="card-title fw-semibold opacity-75 mb-1">Berlangsung</h6>
                <h2 class="display-5 fw-bold mb-0"><?= $kegiatan_berlangsung ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9); color: white;">
            <div class="card-body position-relative overflow-hidden p-4">
                <i class="bi bi-file-earmark-text position-absolute" style="font-size: 5rem; right: -10px; bottom: -20px; opacity: 0.2;"></i>
                <h6 class="card-title fw-semibold opacity-75 mb-1">Dokumen Arsip</h6>
                <h2 class="display-5 fw-bold mb-0"><?= $total_dokumen ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card h-100 border-0" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
            <div class="card-body position-relative overflow-hidden p-4">
                <i class="bi bi-images position-absolute" style="font-size: 5rem; right: -10px; bottom: -20px; opacity: 0.2;"></i>
                <h6 class="card-title fw-semibold opacity-75 mb-1">Foto Dokumentasi</h6>
                <h2 class="display-5 fw-bold mb-0"><?= $total_foto ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Selamat Datang di SIDAKS</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-info-circle fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Pusat Informasi Administrasi</h6>
                        <p class="text-muted mb-0 small">Sistem Informasi Dokumentasi dan Arsip Kegiatan Sekolah membantu Anda mengelola seluruh siklus kegiatan.</p>
                    </div>
                </div>
                <hr>
                <p class="text-muted mb-0">Silakan gunakan menu di sebelah kiri untuk menavigasi aplikasi, atau lihat <a href="../kegiatan/laporan.php" class="text-decoration-none fw-semibold">Laporan Ringkas</a>.</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>