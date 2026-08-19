<?php
require_once '../../config/database.php';
include '../../includes/header.php';

if($_SESSION['role'] != 'admin') {
    echo "Akses ditolak"; exit;
}

$users = $pdo->query("SELECT * FROM tb_user ORDER BY id_user DESC")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Pengguna</h2>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Pengguna</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($users as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= htmlspecialchars($u['username']) ?></td>
                    <td><?= ucfirst($u['role']) ?></td>
                    <td><span class="badge bg-<?= $u['status'] == 'aktif' ? 'success' : 'danger' ?>"><?= ucfirst($u['status']) ?></span></td>
                    <td>
                        <a href="edit.php?id=<?= $u['id_user'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>