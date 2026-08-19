<?php
session_start();
require_once '../config/database.php';

$id_kegiatan = $_GET['id_kegiatan'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kegiatan = $_POST['id_kegiatan'];
    $sumber_dana = $_POST['sumber_dana'];
    $total_anggaran = str_replace(['.',','], '', $_POST['total_anggaran']);
    $keterangan = $_POST['keterangan'];

    $stmt = $pdo->prepare("INSERT INTO tb_anggaran (id_kegiatan, sumber_dana, total_anggaran, keterangan) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_kegiatan, $sumber_dana, $total_anggaran, $keterangan]);
    header("Location: view.php?id=" . $id_kegiatan);
    exit;
}

include '../includes/header.php';
?>
<h2 class="mb-4">Tambah Rencana Anggaran</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan ?>">
            <div class="mb-3">
                <label>Sumber Dana</label>
                <input type="text" name="sumber_dana" class="form-control" placeholder="Contoh: BOS, Komite, Donatur" required>
            </div>
            <div class="mb-3">
                <label>Total Anggaran (Rp)</label>
                <input type="number" name="total_anggaran" class="form-control" required min="0">
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Anggaran</button>
            <a href="view.php?id=<?= $id_kegiatan ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>