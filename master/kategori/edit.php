<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_kategori'];
    $nama = $_POST['nama_kategori'];
    $ket = $_POST['keterangan'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE tb_kategori SET kode_kategori=?, nama_kategori=?, keterangan=?, status=? WHERE id_kategori=?");
    $stmt->execute([$kode, $nama, $ket, $status, $id]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tb_kategori WHERE id_kategori = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if(!$data) { header("Location: index.php"); exit; }

include '../../includes/header.php';
?>
<h2 class="mb-4">Edit Kategori</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Kode Kategori</label>
                <input type="text" name="kode_kategori" class="form-control" value="<?= htmlspecialchars($data['kode_kategori']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"><?= htmlspecialchars($data['keterangan']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
                    <option value="nonaktif" <?= $data['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>
