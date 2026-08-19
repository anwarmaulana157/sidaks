<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_kegiatan'];
    $id_kategori = $_POST['id_kategori'];
    $id_tahun = $_POST['id_tahun_ajaran'];
    $nama = $_POST['nama_kegiatan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $status = $_POST['status_kegiatan'];
    $jumlah_peserta = $_POST['jumlah_peserta'] ?? 0;
    $jumlah_panitia = $_POST['jumlah_panitia'] ?? 0;

    $stmt = $pdo->prepare("UPDATE tb_kegiatan SET kode_kegiatan=?, id_kategori=?, id_tahun_ajaran=?, nama_kegiatan=?, tanggal_mulai=?, status_kegiatan=?, jumlah_peserta=?, jumlah_panitia=? WHERE id_kegiatan=?");
    $stmt->execute([$kode, $id_kategori, $id_tahun, $nama, $tanggal_mulai, $status, $jumlah_peserta, $jumlah_panitia, $id]);
    
    header("Location: view.php?id=" . $id);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tb_kegiatan WHERE id_kegiatan = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if(!$data) { header("Location: index.php"); exit; }

if ($_SESSION['role'] === 'guru' && $data['id_user'] != $_SESSION['id_user']) {
    header("Location: index.php");
    exit;
}

$kategori = $pdo->query("SELECT * FROM tb_kategori WHERE status='aktif'")->fetchAll();
$tahun = $pdo->query("SELECT * FROM tb_tahun_ajaran WHERE status='aktif'")->fetchAll();

include '../includes/header.php';
?>
<h2 class="mb-4">Edit Kegiatan</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Kegiatan</label>
                    <input type="text" name="kode_kegiatan" class="form-control" value="<?= htmlspecialchars($data['kode_kegiatan']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="<?= htmlspecialchars($data['nama_kegiatan']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= $data['id_kategori']==$k['id_kategori']?'selected':'' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tahun Ajaran</label>
                    <select name="id_tahun_ajaran" class="form-select" required>
                        <?php foreach($tahun as $t): ?>
                            <option value="<?= $t['id_tahun_ajaran'] ?>" <?= $data['id_tahun_ajaran']==$t['id_tahun_ajaran']?'selected':'' ?>><?= htmlspecialchars($t['tahun_ajaran']) ?> - <?= $t['semester'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="<?= $data['tanggal_mulai'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status Kegiatan</label>
                    <select name="status_kegiatan" class="form-select">
                        <option value="rencana" <?= $data['status_kegiatan']=='rencana'?'selected':'' ?>>Rencana</option>
                        <option value="berlangsung" <?= $data['status_kegiatan']=='berlangsung'?'selected':'' ?>>Berlangsung</option>
                        <option value="selesai" <?= $data['status_kegiatan']=='selesai'?'selected':'' ?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah Peserta</label>
                    <input type="number" name="jumlah_peserta" class="form-control" value="<?= $data['jumlah_peserta'] ?>" min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah Panitia</label>
                    <input type="number" name="jumlah_panitia" class="form-control" value="<?= $data['jumlah_panitia'] ?>" min="0">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Kegiatan</button>
            <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>