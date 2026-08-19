<?php
session_start();
require_once '../config/database.php';

$filter_kat = $_GET['kategori'] ?? '';
$filter_ta = $_GET['tahun'] ?? '';

$where = ["1=1"];
$params = [];

if ($filter_kat !== '') {
    $where[] = "k.id_kategori = ?";
    $params[] = $filter_kat;
}
if ($filter_ta !== '') {
    $where[] = "k.id_tahun_ajaran = ?";
    $params[] = $filter_ta;
}
if ($_SESSION['role'] === 'guru') {
    $where[] = "k.id_user = ?";
    $params[] = $_SESSION['id_user'];
}

$where_sql = implode(' AND ', $where);

// Get Report Data
$query = "SELECT k.*, kat.nama_kategori, ta.tahun_ajaran,
          (SELECT COALESCE(SUM(total_anggaran), 0) FROM tb_anggaran WHERE id_kegiatan = k.id_kegiatan) as total_dana,
          (SELECT COUNT(*) FROM tb_dokumen WHERE id_kegiatan = k.id_kegiatan) as jml_dok,
          (SELECT COUNT(*) FROM tb_dokumentasi WHERE id_kegiatan = k.id_kegiatan) as jml_foto
          FROM tb_kegiatan k 
          LEFT JOIN tb_kategori kat ON k.id_kategori = kat.id_kategori
          LEFT JOIN tb_tahun_ajaran ta ON k.id_tahun_ajaran = ta.id_tahun_ajaran
          WHERE $where_sql
          ORDER BY k.tanggal_mulai DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$laporan = $stmt->fetchAll();

$kategori_list = $pdo->query("SELECT * FROM tb_kategori")->fetchAll();
$tahun_list = $pdo->query("SELECT * FROM tb_tahun_ajaran")->fetchAll();

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Ringkas Kegiatan</h2>
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak Laporan</button>
</div>

<div class="card shadow-sm mb-3 d-print-none">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach($kategori_list as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= $filter_kat == $kat['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tahun Ajaran</label>
                <select name="tahun" class="form-select">
                    <option value="">Semua Tahun</option>
                    <?php foreach($tahun_list as $ta): ?>
                        <option value="<?= $ta['id_tahun_ajaran'] ?>" <?= $filter_ta == $ta['id_tahun_ajaran'] ? 'selected' : '' ?>><?= htmlspecialchars($ta['tahun_ajaran']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kegiatan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Jml. Peserta</th>
                        <th>Tot. Anggaran</th>
                        <th>Berkas (Dok/Foto)</th>
                        <th class="d-print-none">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($laporan as $l): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($l['kode_kegiatan']) ?></td>
                        <td><?= htmlspecialchars($l['nama_kegiatan']) ?></td>
                        <td><?= htmlspecialchars($l['nama_kategori']) ?></td>
                        <td><?= ucfirst($l['status_kegiatan']) ?></td>
                        <td><?= $l['jumlah_peserta'] ?></td>
                        <td>Rp <?= number_format($l['total_dana'], 0, ',', '.') ?></td>
                        <td><?= $l['jml_dok'] ?> Dok / <?= $l['jml_foto'] ?> Foto</td>
                        <td class="d-print-none text-center">
                            <a href="cetak.php?id=<?= $l['id_kegiatan'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Cetak Detail"><i class="bi bi-printer"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($laporan)): ?>
                    <tr><td colspan="9" class="text-center">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>
@media print {
    .d-print-none, .sidebar, .navbar { display: none !important; }
    .main-content { padding: 0 !important; margin: 0 !important; }
    .card { border: none !important; box-shadow: none !important; }
}
</style>
<?php include '../includes/footer.php'; ?>