<?php
$foto = $pdo->prepare("SELECT * FROM tb_dokumentasi WHERE id_kegiatan = ? ORDER BY urutan ASC, id_dokumentasi DESC");
$foto->execute([$id]);
$list_foto = $foto->fetchAll();
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Galeri Dokumentasi</h5>
        <a href="dokumentasi.php?id_kegiatan=<?= $id ?>" class="btn btn-sm btn-primary"><i class="bi bi-upload"></i> Upload Foto</a>
    </div>
    <div class="card-body">
        <div class="row">
            <?php foreach($list_foto as $f): ?>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <img src="<?= base_url($f['file_path']) ?>" class="card-img-top" alt="<?= htmlspecialchars($f['judul_foto']) ?>" style="height: 150px; object-fit: cover;">
                    <div class="card-body p-2">
                        <p class="card-text small mb-0 fw-bold"><?= htmlspecialchars($f['judul_foto']) ?></p>
                        <p class="card-text text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($f['deskripsi']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($list_foto)): ?>
            <div class="col-12"><p class="text-center">Belum ada foto dokumentasi.</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>