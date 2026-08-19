<?php
require_once '../config/database.php';

$id_kegiatan = $_GET['id_kegiatan'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kegiatan = $_POST['id_kegiatan'];
    $judul_foto = $_POST['judul_foto'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_foto = $_POST['tanggal_foto'];

    if(isset($_FILES['file_foto']) && $_FILES['file_foto']['error'] == 0) {
        $file_tmp = $_FILES['file_foto']['tmp_name'];
        $file_name = $_FILES['file_foto']['name'];
        
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = 'foto_' . time() . '_' . uniqid() . '.' . $ext;
        $upload_path = '../uploads/dokumentasi/' . $new_name;
        $db_path = 'uploads/dokumentasi/' . $new_name;

        // Validasi tipe file gambar
        $allowed = array('jpg','jpeg','png','gif');
        if (in_array(strtolower($ext), $allowed)) {
            if (move_uploaded_file($file_tmp, $upload_path)) {
                $stmt = $pdo->prepare("INSERT INTO tb_dokumentasi (id_kegiatan, nama_file, file_path, judul_foto, deskripsi, tanggal_foto) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id_kegiatan, $new_name, $db_path, $judul_foto, $deskripsi, $tanggal_foto]);
                header("Location: view.php?id=" . $id_kegiatan);
                exit;
            }
        }
    }
}

include '../includes/header.php';
?>
<h2 class="mb-4">Upload Foto Dokumentasi</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan ?>">
            <div class="mb-3">
                <label>Judul Foto</label>
                <input type="text" name="judul_foto" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>File Foto (JPG, PNG)</label>
                <input type="file" name="file_foto" class="form-control" accept="image/*" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Foto</label>
                <input type="date" name="tanggal_foto" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
            <a href="view.php?id=<?= $id_kegiatan ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>