<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ta = $_POST['tahun_ajaran'];
    $smt = $_POST['semester'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE tb_tahun_ajaran SET tahun_ajaran=?, semester=?, status=? WHERE id_tahun_ajaran=?");
    $stmt->execute([$ta, $smt, $status, $id]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tb_tahun_ajaran WHERE id_tahun_ajaran = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
if(!$data) { header("Location: index.php"); exit; }

include '../../includes/header.php';
?>
<h2 class="mb-4">Edit Tahun Ajaran</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" class="form-control" value="<?= htmlspecialchars($data['tahun_ajaran']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Semester</label>
                <select name="semester" class="form-select">
                    <option value="ganjil" <?= $data['semester']=='ganjil'?'selected':'' ?>>Ganjil</option>
                    <option value="genap" <?= $data['semester']=='genap'?'selected':'' ?>>Genap</option>
                </select>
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
