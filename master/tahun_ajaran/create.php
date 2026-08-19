<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ta = $_POST['tahun_ajaran'];
    $smt = $_POST['semester'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("INSERT INTO tb_tahun_ajaran (tahun_ajaran, semester, status) VALUES (?, ?, ?)");
    $stmt->execute([$ta, $smt, $status]);
    header("Location: index.php");
    exit;
}

include '../../includes/header.php';
?>
<h2 class="mb-4">Tambah Tahun Ajaran</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2026/2027" required>
            </div>
            <div class="mb-3">
                <label>Semester</label>
                <select name="semester" class="form-select">
                    <option value="ganjil">Ganjil</option>
                    <option value="genap">Genap</option>
                </select>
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
