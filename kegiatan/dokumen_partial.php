<?php
$dokumen = $pdo->prepare("SELECT * FROM tb_dokumen WHERE id_kegiatan = ? ORDER BY id_dokumen DESC");
$dokumen->execute([$id]);
$list_dokumen = $dokumen->fetchAll();
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Dokumen/Arsip</h5>
        <a href="dokumen.php?id_kegiatan=<?= $id ?>" class="btn btn-sm btn-primary"><i class="bi bi-upload"></i> Upload Dokumen</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dokumen</th>
                        <th>Jenis</th>
                        <th>File</th>
                        <th>Waktu Upload</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nd=1; foreach($list_dokumen as $dok): ?>
                    <tr>
                        <td><?= $nd++ ?></td>
                        <td><?= htmlspecialchars($dok['nama_dokumen']) ?></td>
                        <td><?= ucfirst(str_replace('_', ' ', $dok['jenis_dokumen'])) ?></td>
                        <td>
                            <a href="<?= base_url($dok['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-download"></i> Unduh</a>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($dok['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($list_dokumen)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada dokumen.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>