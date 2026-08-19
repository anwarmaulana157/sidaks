<?php
session_start();
require_once '../config/database.php';
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT k.*, kat.nama_kategori, ta.tahun_ajaran, u.nama as pic FROM tb_kegiatan k 
                       LEFT JOIN tb_kategori kat ON k.id_kategori = kat.id_kategori
                       LEFT JOIN tb_tahun_ajaran ta ON k.id_tahun_ajaran = ta.id_tahun_ajaran
                       LEFT JOIN tb_user u ON k.id_user = u.id_user WHERE k.id_kegiatan = ?");
$stmt->execute([$id]);
$kegiatan = $stmt->fetch();
if(!$kegiatan) { die("Data tidak ditemukan"); }

// Fetch related data
$dokumen = $pdo->prepare("SELECT * FROM tb_dokumen WHERE id_kegiatan = ?"); $dokumen->execute([$id]); $list_dok = $dokumen->fetchAll();
$foto = $pdo->prepare("SELECT * FROM tb_dokumentasi WHERE id_kegiatan = ?"); $foto->execute([$id]); $list_foto = $foto->fetchAll();
$anggaran = $pdo->prepare("SELECT * FROM tb_anggaran WHERE id_kegiatan = ?"); $anggaran->execute([$id]); $list_ang = $anggaran->fetchAll();
$peserta = $pdo->prepare("SELECT * FROM tb_peserta WHERE id_kegiatan = ?"); $peserta->execute([$id]); $list_pes = $peserta->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Detail Kegiatan - <?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; color: #000; background: #fff; padding: 20px; }
        .kop-surat { text-align: center; border-bottom: 4px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2, .kop-surat h4 { margin: 0; font-weight: bold; }
        .section-title { font-weight: bold; background-color: #e9ecef !important; -webkit-print-color-adjust: exact; padding: 6px 10px; margin-top: 20px; border: 1px solid #000; border-bottom: none; }
        .table-print { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .table-print th, .table-print td { border: 1px solid #000 !important; padding: 6px 10px; }
        .table-print th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; text-align: center;}
        .table-borderless th, .table-borderless td { border: none !important; padding: 4px 8px; }
        @media print {
            .btn-print { display: none !important; }
            body { padding: 0; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body>
    <div class="mb-3 btn-print text-end">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Dokumen</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <div class="kop-surat">
        <h2>SIDAKS SEKOLAH</h2>
        <h4>LAPORAN DETAIL PELAKSANAAN KEGIATAN</h4>
    </div>

    <table class="table table-borderless" style="width: 100%;">
        <tr><td width="150"><strong>Nama Kegiatan</strong></td><td width="10">:</td><td><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></td></tr>
        <tr><td><strong>Kode Kegiatan</strong></td><td>:</td><td><?= htmlspecialchars($kegiatan['kode_kegiatan']) ?></td></tr>
        <tr><td><strong>Kategori</strong></td><td>:</td><td><?= htmlspecialchars($kegiatan['nama_kategori']) ?></td></tr>
        <tr><td><strong>Tahun Ajaran</strong></td><td>:</td><td><?= htmlspecialchars($kegiatan['tahun_ajaran']) ?></td></tr>
        <tr><td><strong>Tanggal Mulai</strong></td><td>:</td><td><?= date('d F Y', strtotime($kegiatan['tanggal_mulai'])) ?></td></tr>
        <tr><td><strong>Penanggung Jawab</strong></td><td>:</td><td><?= htmlspecialchars($kegiatan['pic']) ?></td></tr>
        <tr><td><strong>Status</strong></td><td>:</td><td><?= ucfirst($kegiatan['status_kegiatan']) ?></td></tr>
    </table>

    <div class="section-title">A. RINCIAN ANGGARAN</div>
    <table class="table-print">
        <thead><tr><th>No</th><th>Sumber Dana</th><th>Keterangan</th><th>Total Anggaran</th></tr></thead>
        <tbody>
            <?php $no=1; $tot_ang=0; foreach($list_ang as $a): $tot_ang += $a['total_anggaran']; ?>
            <tr><td class="text-center"><?= $no++ ?></td><td><?= htmlspecialchars($a['sumber_dana']) ?></td><td><?= htmlspecialchars($a['keterangan']) ?></td><td class="text-end">Rp <?= number_format($a['total_anggaran'],0,',','.') ?></td></tr>
            <?php endforeach; if(empty($list_ang)): ?><tr><td colspan="4" class="text-center">Belum ada data anggaran</td></tr><?php endif; ?>
        </tbody>
        <?php if(!empty($list_ang)): ?>
        <tfoot><tr><th colspan="3" class="text-end">TOTAL</th><th class="text-end">Rp <?= number_format($tot_ang,0,',','.') ?></th></tr></tfoot>
        <?php endif; ?>
    </table>

    <div class="section-title">B. DAFTAR PESERTA</div>
    <table class="table-print">
        <thead><tr><th>No</th><th>Nama Peserta</th><th>Jenis</th><th>Asal/Instansi</th><th>Jabatan</th></tr></thead>
        <tbody>
            <?php $no=1; foreach($list_pes as $p): ?>
            <tr><td class="text-center"><?= $no++ ?></td><td><?= htmlspecialchars($p['nama_peserta']) ?></td><td><?= htmlspecialchars($p['jenis_peserta']) ?></td><td><?= htmlspecialchars($p['asal']) ?></td><td><?= htmlspecialchars($p['jabatan']) ?></td></tr>
            <?php endforeach; if(empty($list_pes)): ?><tr><td colspan="5" class="text-center">Belum ada data peserta</td></tr><?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">C. DAFTAR DOKUMEN ARSIP</div>
    <table class="table-print">
        <thead><tr><th>No</th><th>Nama Dokumen</th><th>Jenis</th><th>Waktu Diunggah</th></tr></thead>
        <tbody>
            <?php $no=1; foreach($list_dok as $d): ?>
            <tr><td class="text-center"><?= $no++ ?></td><td><?= htmlspecialchars($d['nama_dokumen']) ?></td><td><?= htmlspecialchars($d['jenis_dokumen']) ?></td><td class="text-center"><?= date('d/m/Y', strtotime($d['created_at'])) ?></td></tr>
            <?php endforeach; if(empty($list_dok)): ?><tr><td colspan="4" class="text-center">Belum ada dokumen yang diunggah</td></tr><?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">D. DOKUMENTASI KEGIATAN</div>
    <table class="table-print">
        <?php if(empty($list_foto)): ?>
            <tr><td class="text-center" style="padding: 15px;">Belum ada foto dokumentasi</td></tr>
        <?php else: ?>
            <tr>
            <?php $col=0; foreach($list_foto as $f): ?>
                <td style="width: 25%; padding: 10px; text-align: center; vertical-align: top;">
                    <img src="../<?= htmlspecialchars($f['file_path']) ?>" style="max-width: 100%; max-height: 150px; border: 1px solid #ddd; padding: 3px;" alt="Foto">
                    <div style="font-size: 9pt; margin-top: 5px;"><strong><?= htmlspecialchars($f['judul_foto']) ?></strong></div>
                </td>
                <?php 
                $col++;
                if($col % 4 == 0) { echo '</tr><tr>'; }
                ?>
            <?php endforeach; ?>
            </tr>
        <?php endif; ?>
    </table>

    <div class="mt-5" style="width: 100%; text-align: right;">
        <p style="margin-right: 50px;">Mengetahui,<br>Penanggung Jawab Kegiatan,</p>
        <br><br><br>
        <p style="margin-right: 50px;"><strong><u><?= htmlspecialchars($kegiatan['pic']) ?></u></strong></p>
    </div>

</body>
</html>