<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_kegiatan'];
    $id_kategori = $_POST['id_kategori'];
    $id_tahun = $_POST['id_tahun_ajaran'];
    $id_user = $_SESSION['id_user'];
    $nama = $_POST['nama_kegiatan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $status = $_POST['status_kegiatan'];
    $jumlah_peserta = $_POST['jumlah_peserta'] ?? 0;
    $jumlah_panitia = $_POST['jumlah_panitia'] ?? 0;

    $stmt = $pdo->prepare("INSERT INTO tb_kegiatan (kode_kegiatan, id_kategori, id_tahun_ajaran, id_user, nama_kegiatan, tanggal_mulai, status_kegiatan, jumlah_peserta, jumlah_panitia) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$kode, $id_kategori, $id_tahun, $id_user, $nama, $tanggal_mulai, $status, $jumlah_peserta, $jumlah_panitia]);
    $id_kegiatan = $pdo->lastInsertId();
    
    header("Location: view.php?id=" . $id_kegiatan);
    exit;
}

$kategori = $pdo->query("SELECT * FROM tb_kategori WHERE status='aktif'")->fetchAll();
$tahun = $pdo->query("SELECT * FROM tb_tahun_ajaran WHERE status='aktif'")->fetchAll();

include '../includes/header.php';
?>
<h2 class="mb-4">Buat Kegiatan Baru</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Kegiatan</label>
                    <input type="text" name="kode_kegiatan" class="form-control" value="<?= 'KEG-'.time() ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tahun Ajaran</label>
                    <select name="id_tahun_ajaran" class="form-select" required>
                        <?php foreach($tahun as $t): ?>
                            <option value="<?= $t['id_tahun_ajaran'] ?>"><?= htmlspecialchars($t['tahun_ajaran']) ?> - <?= $t['semester'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status Kegiatan</label>
                    <select name="status_kegiatan" class="form-select">
                        <option value="rencana">Rencana</option>
                        <option value="berlangsung">Berlangsung</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah Peserta</label>
                    <input type="number" name="jumlah_peserta" class="form-control" value="0" min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah Panitia</label>
                    <input type="number" name="jumlah_panitia" class="form-control" value="0" min="0">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan & Lanjutkan ke Detail</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>