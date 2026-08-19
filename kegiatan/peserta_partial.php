<?php
$peserta = $pdo->prepare("SELECT * FROM tb_peserta WHERE id_kegiatan = ? ORDER BY id_peserta DESC");
$peserta->execute([$id]);
$list_peserta = $peserta->fetchAll();
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Peserta</h5>
        <a href="peserta.php?id_kegiatan=<?= $id ?>" class="btn btn-sm btn-primary"><i class="bi bi-person-plus"></i> Tambah Peserta</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Jenis/Kategori</th>
                        <th>Asal Instansi/Kelas</th>
                        <th>Jabatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $np=1; foreach($list_peserta as $p): ?>
                    <tr>
                        <td><?= $np++ ?></td>
                        <td><?= htmlspecialchars($p['nama_peserta']) ?></td>
                        <td><?= htmlspecialchars($p['jenis_peserta']) ?></td>
                        <td><?= htmlspecialchars($p['asal']) ?></td>
                        <td><?= htmlspecialchars($p['jabatan']) ?></td>
                        <td><?= htmlspecialchars($p['keterangan']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($list_peserta)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data peserta.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>