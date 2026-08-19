<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    // Check access
    $k = $pdo->prepare("SELECT id_user FROM tb_kegiatan WHERE id_kegiatan = ?");
    $k->execute([$id]);
    $keg = $k->fetch();
    if ($keg && ($_SESSION['role'] !== 'guru' || $keg['id_user'] == $_SESSION['id_user'])) {
        $pdo->query("DELETE FROM tb_dokumen WHERE id_kegiatan = $id");
        $pdo->query("DELETE FROM tb_dokumentasi WHERE id_kegiatan = $id");
        $pdo->query("DELETE FROM tb_peserta WHERE id_kegiatan = $id");
        $pdo->query("DELETE FROM tb_realisasi_anggaran WHERE id_anggaran IN (SELECT id_anggaran FROM tb_anggaran WHERE id_kegiatan = $id)");
        $pdo->query("DELETE FROM tb_anggaran WHERE id_kegiatan = $id");
        
        $stmt = $pdo->prepare("DELETE FROM tb_kegiatan WHERE id_kegiatan = ?");
        $stmt->execute([$id]);
    }
}

header("Location: index.php");
exit;
?>