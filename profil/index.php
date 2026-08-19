<?php
session_start();
require_once '../config/database.php';
if(!isset($_SESSION['id_user'])) { header("Location: ../login.php"); exit; }

$id = $_SESSION['id_user'];
$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profil'])) {
        $nama = $_POST['nama'];
        
        // Handle photo upload
        $foto_query = "";
        $params = [$nama];
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png'];
            if (in_array(strtolower($ext), $allowed)) {
                if (!file_exists('../uploads/profil/')) {
                    mkdir('../uploads/profil/', 0777, true);
                }
                $new_name = 'profil_' . $id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/profil/' . $new_name)) {
                    $foto_query = ", foto = ?";
                    $params[] = 'uploads/profil/' . $new_name;
                    $_SESSION['foto'] = 'uploads/profil/' . $new_name;
                }
            }
        }
        
        $params[] = $id;
        $stmt = $pdo->prepare("UPDATE tb_user SET nama = ? $foto_query WHERE id_user = ?");
        $stmt->execute($params);
        
        $_SESSION['nama'] = $nama;
        $msg = "Profil berhasil diperbarui!";
        $msg_type = "success";
    } elseif (isset($_POST['update_password'])) {
        $old = $_POST['password_lama'];
        $new = $_POST['password_baru'];
        $conf = $_POST['konfirmasi_password'];
        
        $u = $pdo->prepare("SELECT password FROM tb_user WHERE id_user = ?");
        $u->execute([$id]);
        $user = $u->fetch();
        
        if (!password_verify($old, $user['password'])) {
            $msg = "Password lama salah!";
            $msg_type = "danger";
        } elseif ($new !== $conf) {
            $msg = "Konfirmasi password baru tidak cocok!";
            $msg_type = "danger";
        } elseif (strlen($new) < 6) {
            $msg = "Password baru minimal 6 karakter!";
            $msg_type = "danger";
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE tb_user SET password = ? WHERE id_user = ?");
            $stmt->execute([$hash, $id]);
            $msg = "Password berhasil diubah!";
            $msg_type = "success";
        }
    }
}

$u = $pdo->prepare("SELECT * FROM tb_user WHERE id_user = ?");
$u->execute([$id]);
$user = $u->fetch();

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Profil Saya</h2>
</div>

<?php if($msg): ?>
<div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
    <?= htmlspecialchars($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm text-center pt-4 pb-3 h-100">
            <div class="card-body">
                <?php if(!empty($user['foto'])): ?>
                    <img src="<?= base_url($user['foto']) ?>" class="rounded-circle mx-auto mb-3 shadow object-fit-cover" style="width: 100px; height: 100px; border: 3px solid #fff;" alt="Foto Profil">
                <?php else: ?>
                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center mx-auto mb-3 shadow" style="width: 100px; height: 100px; font-size: 3rem;">
                        <?= substr($user['nama'], 0, 1) ?>
                    </div>
                <?php endif; ?>
                <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user['nama']) ?></h4>
                <p class="text-muted mb-3">@<?= htmlspecialchars($user['username']) ?></p>
                <span class="badge bg-dark px-3 py-2 text-uppercase rounded-pill fw-semibold" style="letter-spacing: 1px; font-size: 0.75rem;"><?= htmlspecialchars($user['role']) ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="mb-0 fw-bold">Informasi Profil</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_profil" value="1">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Foto Profil</label>
                        <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/jpg">
                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG/PNG.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Username</label>
                        <input type="text" class="form-control bg-light text-muted" value="<?= htmlspecialchars($user['username']) ?>" readonly>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Username adalah identitas utama sistem dan tidak dapat diubah. Hubungi Administrator jika perlu perubahan mendasar.</div>
                    </div>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Simpan Nama</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="mb-0 fw-bold">Ganti Password</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="update_password" value="1">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password saat ini" required>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label text-muted small fw-bold text-uppercase">Password Baru</label>
                            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold text-uppercase">Konfirmasi Password</label>
                            <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary px-4"><i class="bi bi-key-fill me-2"></i> Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>