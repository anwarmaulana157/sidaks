<?php
require_once 'config/database.php';

$username = 'admin';
$password = 'admin123';
$nama = 'Administrator';
$role = 'admin';
$status = 'aktif';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_user WHERE username = ?");
$stmt->execute([$username]);
$count = $stmt->fetchColumn();

if ($count == 0) {
    $stmt = $pdo->prepare("INSERT INTO tb_user (nama, username, password, role, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $username, $hashed_password, $role, $status]);
    echo "Akun admin berhasil dibuat. Username: admin, Password: admin123\n";
} else {
    echo "Akun admin sudah ada.\n";
}
?>