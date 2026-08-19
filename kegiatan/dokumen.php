<?php
require_once '../config/database.php';
session_start();

$id_kegiatan = $_GET['id_kegiatan'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kegiatan = $_POST['id_kegiatan'];
    $nama_dokumen = $_POST['nama_dokumen'];
    $jenis_dokumen = $_POST['jenis_dokumen'];
    $keterangan = $_POST['keterangan'];
    $id_user = $_SESSION['id_user'];

    if(isset($_FILES['file_dokumen']) && $_FILES['file_dokumen']['error'] == 0) {
        $file_tmp = $_FILES['file_dokumen']['tmp_name'];
        $file_name = $_FILES['file_dokumen']['name'];
        $file_size = $_FILES['file_dokumen']['size'];
        $file_type = $_FILES['file_dokumen']['type'];
        
        // Generate unique name
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = time() . '_' . uniqid() . '.' . $ext;
        $upload_path = '../uploads/dokumen/' . $new_name;
        $db_path = 'uploads/dokumen/' . $new_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            $stmt = $pdo->prepare("INSERT INTO tb_dokumen (id_kegiatan, id_user, nama_dokumen, jenis_dokumen, nama_file, file_path, ukuran_file, tipe_file, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_kegiatan, $id_user, $nama_dokumen, $jenis_dokumen, $new_name, $db_path, $file_size, $file_type, $keterangan]);
            header("Location: view.php?id=" . $id_kegiatan);
            exit;
        }
    }
}

include '../includes/header.php';
?>
<h2 class="mb-4">Upload Dokumen/Arsip</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan ?>">
            <div class="mb-3">
                <label>Nama Dokumen</label>
                <input type="text" name="nama_dokumen" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Jenis Dokumen</label>
                <select name="jenis_dokumen" class="form-select" required>
                    <option value="proposal">Proposal</option>
                    <option value="surat_undangan">Surat Undangan</option>
                    <option value="surat_tugas">Surat Tugas</option>
                    <option value="sk">SK</option>
                    <option value="daftar_hadir">Daftar Hadir</option>
                    <option value="rundown">Rundown</option>
                    <option value="notulen">Notulen</option>
                    <option value="laporan">Laporan</option>
                    <option value="lpj">LPJ</option>
                    <option value="sertifikat">Sertifikat</option>
                    <option value="surat_permohonan">Surat Permohonan</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3">
                <label>File Dokumen (PDF, Word, Excel, dll)</label>
                <input type="file" name="file_dokumen" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
            <a href="view.php?id=<?= $id_kegiatan ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>