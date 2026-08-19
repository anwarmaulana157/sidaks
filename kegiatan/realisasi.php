<?php
session_start();
require_once '../config/database.php';

$id_anggaran = $_GET['id_anggaran'] ?? 0;
$id_kegiatan = $_GET['id_kegiatan'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $uraian = $_POST['uraian'];
    $volume = $_POST['volume'];
    $satuan = $_POST['satuan'];
    $harga_satuan = str_replace(['.',','], '', $_POST['harga_satuan']);
    $total = $volume * $harga_satuan;
    $keterangan = $_POST['keterangan'];

    $stmt = $pdo->prepare("INSERT INTO tb_realisasi_anggaran (id_anggaran, tanggal, uraian, volume, satuan, harga_satuan, total, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$id_anggaran, $tanggal, $uraian, $volume, $satuan, $harga_satuan, $total, $keterangan]);
    
    // Refresh page
    header("Location: realisasi.php?id_anggaran=$id_anggaran&id_kegiatan=$id_kegiatan");
    exit;
}

$ang = $pdo->prepare("SELECT * FROM tb_anggaran WHERE id_anggaran = ?");
$ang->execute([$id_anggaran]);
$anggaran = $ang->fetch();

$rel = $pdo->prepare("SELECT * FROM tb_realisasi_anggaran WHERE id_anggaran = ? ORDER BY tanggal DESC");
$rel->execute([$id_anggaran]);
$realisasi = $rel->fetchAll();

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Realisasi: <?= htmlspecialchars($anggaran['sumber_dana']) ?></h2>
    <a href="view.php?id=<?= $id_kegiatan ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Kegiatan</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">Tambah Realisasi</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Uraian Pengeluaran</label>
                        <input type="text" name="uraian" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Volume</label>
                            <input type="number" step="0.01" name="volume" class="form-control" value="1" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Satuan</label>
                            <input type="text" name="satuan" class="form-control" placeholder="Contoh: rim, pax">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Realisasi</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="alert alert-info">
                    Total Anggaran Direncanakan: <strong>Rp <?= number_format($anggaran['total_anggaran'], 0, ',', '.') ?></strong>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tgl</th>
                            <th>Uraian</th>
                            <th>Vol</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $tot=0; foreach($realisasi as $r): $tot+=$r['total']; ?>
                        <tr>
                            <td><?= date('d/m/y', strtotime($r['tanggal'])) ?></td>
                            <td><?= htmlspecialchars($r['uraian']) ?></td>
                            <td><?= $r['volume'] ?> <?= htmlspecialchars($r['satuan']) ?></td>
                            <td>Rp <?= number_format($r['harga_satuan'], 0, ',', '.') ?></td>
                            <td class="text-end">Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th colspan="4" class="text-end">Total Realisasi:</th>
                            <th class="text-end text-danger">Rp <?= number_format($tot, 0, ',', '.') ?></th>
                        </tr>
                        <tr class="table-warning">
                            <th colspan="4" class="text-end">Sisa Anggaran:</th>
                            <th class="text-end">Rp <?= number_format($anggaran['total_anggaran'] - $tot, 0, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>