<?php
require_once '../config/database.php';
include '../includes/header.php';

$search = $_GET['q'] ?? '';
$filter_kat = $_GET['kategori'] ?? '';
$filter_ta = $_GET['tahun'] ?? '';

$where = ["1=1"];
$params = [];

if ($search !== '') {
    $where[] = "(k.nama_kegiatan LIKE ? OR k.kode_kegiatan LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter_kat !== '') {
    $where[] = "k.id_kategori = ?";
    $params[] = $filter_kat;
}
if ($filter_ta !== '') {
    $where[] = "k.id_tahun_ajaran = ?";
    $params[] = $filter_ta;
}
if ($_SESSION['role'] === 'guru') {
    $where[] = "k.id_user = ?";
    $params[] = $_SESSION['id_user'];
}

$where_sql = implode(' AND ', $where);

$query = "SELECT k.*, kat.nama_kategori, ta.tahun_ajaran, u.nama as penanggung_jawab_user
          FROM tb_kegiatan k 
          LEFT JOIN tb_kategori kat ON k.id_kategori = kat.id_kategori
          LEFT JOIN tb_tahun_ajaran ta ON k.id_tahun_ajaran = ta.id_tahun_ajaran
          LEFT JOIN tb_user u ON k.id_user = u.id_user
          WHERE $where_sql
          ORDER BY k.tanggal_mulai DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$kegiatan = $stmt->fetchAll();

$kategori_list = $pdo->query("SELECT * FROM tb_kategori")->fetchAll();
$tahun_list = $pdo->query("SELECT * FROM tb_tahun_ajaran")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Kegiatan Sekolah</h2>
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Buat Kegiatan</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Cari Kegiatan / Kode</label>
                <input type="text" name="q" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Kata kunci...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach($kategori_list as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= $filter_kat == $kat['id_kategori'] ? 'selected' : '' ?>><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun Ajaran</label>
                <select name="tahun" class="form-select">
                    <option value="">Semua Tahun</option>
                    <?php foreach($tahun_list as $ta): ?>
                        <option value="<?= $ta['id_tahun_ajaran'] ?>" <?= $filter_ta == $ta['id_tahun_ajaran'] ? 'selected' : '' ?>><?= htmlspecialchars($ta['tahun_ajaran']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kegiatan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($kegiatan as $k): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($k['kode_kegiatan']) ?></span></td>
                        <td><strong><?= htmlspecialchars($k['nama_kegiatan']) ?></strong></td>
                        <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                        <td><?= date('d/m/Y', strtotime($k['tanggal_mulai'])) ?></td>
                        <td>
                            <?php
                            $st = $k['status_kegiatan'];
                            $color = $st == 'rencana' ? 'info' : ($st == 'berlangsung' ? 'success' : ($st == 'selesai' ? 'primary' : 'danger'));
                            ?>
                            <span class="badge bg-<?= $color ?>"><?= ucfirst($st) ?></span>
                        </td>
                        <td class="text-nowrap">
                            <a href="view.php?id=<?= $k['id_kegiatan'] ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i> Detail & Arsip</a>
                            <a href="edit.php?id=<?= $k['id_kegiatan'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <a href="delete.php?id=<?= $k['id_kegiatan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini beserta seluruh arsip, foto, dan pesertanya?');"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($kegiatan)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data kegiatan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>