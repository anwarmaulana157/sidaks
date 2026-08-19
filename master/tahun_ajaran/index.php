<?php
session_start();
require_once '../../config/database.php';
if($_SESSION['role'] == 'guru') { header('Location: ../../dashboard/'); exit; }
include '../../includes/header.php';

$tahun = $pdo->query('SELECT * FROM tb_tahun_ajaran ORDER BY id_tahun_ajaran DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Master Tahun Ajaran</h2>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Tahun Ajaran</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($tahun as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($t['tahun_ajaran']) ?></td>
                        <td><?= ucfirst($t['semester']) ?></td>
                        <td>
                            <?php 
                            $color = $t['status'] == 'aktif' ? 'success' : 'secondary';
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= ucfirst($t['status']) ?></span>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $t['id_tahun_ajaran'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../../includes/footer.php'; ?>
