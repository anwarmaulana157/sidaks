<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_kategori'];
    $nama = $_POST['nama_kategori'];
    $ket = $_POST['keterangan'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO tb_kategori (kode_kategori, nama_kategori, keterangan, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$kode, $nama, $ket, $status]);
    header("Location: index.php");
    exit;
}

include '../../includes/header.php';
?>
<h2 class="mb-4">Tambah Kategori</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Kode Kategori</label>
                <input type="text" name="kode_kategori" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>
