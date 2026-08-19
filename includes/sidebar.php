<?php
$s = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1");
$set = $s->fetch();
$app_name = $set ? $set['nama_app'] : 'SIDAKS';
$logo = ($set && !empty($set['logo'])) ? $set['logo'] : '';
?>
<div class="sidebar py-4 d-flex flex-column" id="sidebar">
    <div class="text-center mb-4 px-3">
        <a href="<?= base_url('dashboard/index.php') ?>" class="text-decoration-none sidebar-brand d-flex align-items-center justify-content-center">
            <?php if($logo): ?>
                <img src="<?= base_url($logo) ?>" alt="Logo" style="height: 36px; width: auto; margin-right: 10px; border-radius: 4px;">
            <?php else: ?>
                <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #ec4899, #be185d); border-radius: 8px; margin-right: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; font-weight: bold; box-shadow: 0 4px 6px rgba(236,72,153,0.3);"><?= substr($app_name,0,1) ?></div>
            <?php endif; ?>
            <?= htmlspecialchars($app_name) ?>
        </a>
    </div>
    
    <div class="px-4 mb-3">
        <div class="text-xs text-uppercase fw-bold" style="color: #64748b; font-size: 0.65rem; letter-spacing: 1px;">Menu Utama</div>
    </div>
    
    <ul class="nav flex-column mb-auto">
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('dashboard/index.php') ?>"><i class="bi bi-grid-fill"></i> Dashboard</a>
        </li>
        <li class="nav-item mt-3 mb-1">
            <div class="px-4 text-uppercase fw-bold" style="color: #64748b; font-size: 0.65rem; letter-spacing: 1px;">Manajemen</div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('kegiatan/index.php') ?>"><i class="bi bi-folder-fill"></i> Kegiatan & Arsip</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('kegiatan/laporan.php') ?>"><i class="bi bi-pie-chart-fill"></i> Laporan Kegiatan</a>
        </li>
        
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] !== 'guru'): ?>
        <li class="nav-item mt-3 mb-1">
            <div class="px-4 text-uppercase fw-bold" style="color: #64748b; font-size: 0.65rem; letter-spacing: 1px;">Master Data</div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('master/kategori/index.php') ?>"><i class="bi bi-tags-fill"></i> Kategori</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('master/tahun_ajaran/index.php') ?>"><i class="bi bi-calendar-check-fill"></i> Tahun Ajaran</a>
        </li>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas')): ?>
        <li class="nav-item mt-3 mb-1">
            <div class="px-4 text-uppercase fw-bold" style="color: #64748b; font-size: 0.65rem; letter-spacing: 1px;">Pengaturan</div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('pengaturan/index.php') ?>"><i class="bi bi-gear-fill"></i> Pengaturan Web</a>
        </li>
        <?php if($_SESSION['role'] == 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('master/user/index.php') ?>"><i class="bi bi-people-fill"></i> Pengguna Sistem</a>
        </li>
        <?php endif; ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'guru'): ?>
        <li class="nav-item mt-3 mb-1">
            <div class="px-4 text-uppercase fw-bold" style="color: #64748b; font-size: 0.65rem; letter-spacing: 1px;">Akun</div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('profil/index.php') ?>"><i class="bi bi-person-fill"></i> Profil Saya</a>
        </li>
        <?php endif; ?>
    </ul>
</div>