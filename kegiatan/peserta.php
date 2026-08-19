<?php
session_start();
require_once '../config/database.php';

$id_kegiatan = $_GET['id_kegiatan'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kegiatan = $_POST['id_kegiatan'];
    $nama_peserta = $_POST['nama_peserta'];
    $jenis_peserta = $_POST['jenis_peserta'];
    $asal = $_POST['asal'];
    $jabatan = $_POST['jabatan'];
    $keterangan = $_POST['keterangan'];

    $stmt = $pdo->prepare("INSERT INTO tb_peserta (id_kegiatan, nama_peserta, jenis_peserta, asal, jabatan, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$id_kegiatan, $nama_peserta, $jenis_peserta, $asal, $jabatan, $keterangan]);
    header("Location: view.php?id=" . $id_kegiatan);
    exit;
}

include '../includes/header.php';
?>
<h2 class="mb-4">Tambah Peserta</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan ?>">
            <div class="mb-3">
                <label>Nama Peserta</label>
                <input type="text" name="nama_peserta" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Jenis Peserta</label>
                    <input type="text" name="jenis_peserta" class="form-control" placeholder="Contoh: Siswa, Guru, Tamu">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Asal / Kelas</label>
                    <input type="text" name="asal" class="form-control">
                </div>
            </div>
            <div class="mb-3">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control">
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Peserta</button>
            <a href="view.php?id=<?= $id_kegiatan ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>