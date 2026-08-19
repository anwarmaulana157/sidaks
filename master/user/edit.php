<?php
require_once '../../config/database.php';
session_start();
if($_SESSION['role'] != 'admin') { header("Location: ../../dashboard/"); exit; }

$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE tb_user SET nama=?, username=?, password=?, role=?, status=? WHERE id_user=?");
        $stmt->execute([$nama, $username, $password, $role, $status, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE tb_user SET nama=?, username=?, role=?, status=? WHERE id_user=?");
        $stmt->execute([$nama, $username, $role, $status, $id]);
    }
    header("Location: index.php");
    exit;
}

$u = $pdo->prepare("SELECT * FROM tb_user WHERE id_user=?");
$u->execute([$id]);
$data = $u->fetch();
if(!$data) { header("Location: index.php"); exit; }

include '../../includes/header.php';
?>
<h2 class="mb-4">Edit Pengguna</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah password)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select">
                    <option value="guru" <?= $data['role']=='guru'?'selected':'' ?>>Guru</option>
                    <option value="petugas" <?= $data['role']=='petugas'?'selected':'' ?>>Petugas</option>
                    <option value="admin" <?= $data['role']=='admin'?'selected':'' ?>>Admin</option>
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