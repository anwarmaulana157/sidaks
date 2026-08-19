<?php
require_once '../config/database.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT k.*, kat.nama_kategori, ta.tahun_ajaran, u.nama as pic FROM tb_kegiatan k 
                       LEFT JOIN tb_kategori kat ON k.id_kategori = kat.id_kategori
                       LEFT JOIN tb_tahun_ajaran ta ON k.id_tahun_ajaran = ta.id_tahun_ajaran
                       LEFT JOIN tb_user u ON k.id_user = u.id_user WHERE k.id_kegiatan = ?");
$stmt->execute([$id]);
$kegiatan = $stmt->fetch();

if(!$kegiatan) { header("Location: index.php"); exit; }

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></h2>
    <div>
        <a href="cetak.php?id=<?= $id ?>" target="_blank" class="btn btn-outline-primary me-2"><i class="bi bi-printer"></i> Cetak Detail</a>
        <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<ul class="nav nav-tabs mb-4" id="kegiatanTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button" role="tab">Detail Kegiatan</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab">Arsip Dokumen</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="foto-tab" data-bs-toggle="tab" data-bs-target="#foto" type="button" role="tab">Foto Dokumentasi</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="anggaran-tab" data-bs-toggle="tab" data-bs-target="#anggaran" type="button" role="tab">Anggaran</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="peserta-tab" data-bs-toggle="tab" data-bs-target="#peserta" type="button" role="tab">Data Peserta</button>
  </li>
</ul>

<div class="tab-content" id="kegiatanTabsContent">
  <!-- Detail Tab -->
  <div class="tab-pane fade show active" id="detail" role="tabpanel">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><th width="150">Kode</th><td>: <?= htmlspecialchars($kegiatan['kode_kegiatan']) ?></td></tr>
                        <tr><th>Kategori</th><td>: <?= htmlspecialchars($kegiatan['nama_kategori']) ?></td></tr>
                        <tr><th>Tahun Ajaran</th><td>: <?= htmlspecialchars($kegiatan['tahun_ajaran']) ?></td></tr>
                        <tr><th>Status</th><td>: <span class="badge bg-primary"><?= ucfirst($kegiatan['status_kegiatan']) ?></span></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr><th width="150">Tanggal Mulai</th><td>: <?= date('d M Y', strtotime($kegiatan['tanggal_mulai'])) ?></td></tr>
                        <tr><th>Penanggung Jawab</th><td>: <?= htmlspecialchars($kegiatan['pic']) ?></td></tr>
                        <tr><th>Peserta</th><td>: <?= htmlspecialchars($kegiatan['jumlah_peserta']) ?> Orang</td></tr>
                        <tr><th>Panitia</th><td>: <?= htmlspecialchars($kegiatan['jumlah_panitia']) ?> Orang</td></tr>
                    </table>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <?php if($_SESSION['role'] !== 'guru' || $kegiatan['id_user'] == $_SESSION['id_user']): ?>
                <a href="edit.php?id=<?= $id ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Lengkap</a>
                <a href="delete.php?id=<?= $id ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini beserta seluruh arsip, foto, dan pesertanya?');"><i class="bi bi-trash"></i> Hapus Kegiatan</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
  </div>

  <!-- Dokumen Tab -->
  <div class="tab-pane fade" id="dokumen" role="tabpanel">
     <?php include 'dokumen_partial.php'; ?>
  </div>

  <!-- Foto Tab -->
  <div class="tab-pane fade" id="foto" role="tabpanel">
     <?php include 'dokumentasi_partial.php'; ?>
  </div>

  <!-- Anggaran Tab -->
  <div class="tab-pane fade" id="anggaran" role="tabpanel">
     <?php include 'anggaran_partial.php'; ?>
  </div>

  <!-- Peserta Tab -->
  <div class="tab-pane fade" id="peserta" role="tabpanel">
     <?php include 'peserta_partial.php'; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>