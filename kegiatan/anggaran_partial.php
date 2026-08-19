<?php
$anggaran = $pdo->prepare("SELECT * FROM tb_anggaran WHERE id_kegiatan = ?");
$anggaran->execute([$id]);
$list_anggaran = $anggaran->fetchAll();
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rencana Anggaran</h5>
        <a href="anggaran.php?id_kegiatan=<?= $id ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> Tambah Rencana</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Sumber Dana</th>
                        <th>Total Anggaran</th>
                        <th>Keterangan</th>
                        <th>Realisasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $na=1; $total_all = 0; foreach($list_anggaran as $a): $total_all += $a['total_anggaran']; ?>
                    <tr>
                        <td><?= $na++ ?></td>
                        <td><?= htmlspecialchars($a['sumber_dana']) ?></td>
                        <td>Rp <?= number_format($a['total_anggaran'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($a['keterangan']) ?></td>
                        <td>
                            <a href="realisasi.php?id_anggaran=<?= $a['id_anggaran'] ?>&id_kegiatan=<?= $id ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-wallet2"></i> Kelola Realisasi</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($list_anggaran)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada data anggaran.</td></tr>
                    <?php else: ?>
                    <tr class="table-light">
                        <th colspan="2" class="text-end">Total Rencana Anggaran:</th>
                        <th colspan="3">Rp <?= number_format($total_all, 0, ',', '.') ?></th>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>