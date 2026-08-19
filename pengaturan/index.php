<?php
session_start();
require_once '../config/database.php';
if(!isset($_SESSION['id_user']) || $_SESSION['role'] == 'guru') { 
    header("Location: ../dashboard/index.php"); 
    exit; 
}

$msg = '';
$msg_type = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_app = $_POST['nama_app'];
    $nama_sekolah = $_POST['nama_sekolah'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    
    $logo_query = "";
    $params = [$nama_app, $nama_sekolah, $alamat, $telepon];
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png'];
        if (in_array(strtolower($ext), $allowed)) {
            if (!file_exists('../uploads/pengaturan/')) {
                mkdir('../uploads/pengaturan/', 0777, true);
            }
            $new_name = 'logo_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], '../uploads/pengaturan/' . $new_name)) {
                $logo_query = ", logo = ?";
                $params[] = 'uploads/pengaturan/' . $new_name;
            }
        }
    }
    
    $params[] = 1; // id = 1
    $stmt = $pdo->prepare("UPDATE tb_pengaturan SET nama_app = ?, nama_sekolah = ?, alamat = ?, telepon = ? $logo_query WHERE id = ?");
    $stmt->execute($params);
    
    $msg = "Pengaturan berhasil diperbarui!";
    $msg_type = "success";
}

$s = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1");
$setting = $s->fetch();
if(!$setting) {
    // Failsafe insert if not exists
    $pdo->query("INSERT INTO tb_pengaturan VALUES (1, 'SIDAKS', 'Sekolah', '', '', '')");
    $setting = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1")->fetch();
}

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pengaturan Website</h2>
</div>

<?php if($msg): ?>
<div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
    <?= htmlspecialchars($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Aplikasi / Singkatan</label>
                        <input type="text" name="nama_app" class="form-control" value="<?= htmlspecialchars($setting['nama_app']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Instansi / Sekolah</label>
                        <input type="text" name="nama_sekolah" class="form-control" value="<?= htmlspecialchars($setting['nama_sekolah']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($setting['alamat']) ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">No. Telepon / Kontak</label>
                        <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($setting['telepon']) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 text-center">
                        <label class="form-label text-muted small fw-bold text-uppercase w-100">Logo Instansi</label>
                        <div class="p-3 border rounded bg-light mb-3">
                            <?php if(!empty($setting['logo'])): ?>
                                <img src="<?= base_url($setting['logo']) ?>" alt="Logo" class="img-fluid" style="max-height: 150px;">
                            <?php else: ?>
                                <div class="text-muted py-4"><i class="bi bi-image fs-1 d-block mb-2"></i> Belum ada logo</div>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="logo" class="form-control form-control-sm" accept="image/png, image/jpeg">
                        <small class="text-muted mt-2 d-block">Abaikan jika tidak ingin mengubah logo. Format: JPG/PNG.</small>
                    </div>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan Pengaturan</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>