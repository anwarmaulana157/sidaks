<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }
include '../../includes/header.php';

$kategori = $pdo->query('SELECT * FROM tb_kategori ORDER BY id_kategori DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Master Kategori</h2>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Kategori</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($kategori as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($k['kode_kategori']) ?></td>
                        <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                        <td><?= htmlspecialchars($k['keterangan']) ?></td>
                        <td>
                            <?php 
                            $color = $k['status'] == 'aktif' ? 'success' : 'secondary';
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= ucfirst($k['status']) ?></span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $k['id_kategori'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>
