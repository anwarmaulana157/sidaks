<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['id_user'])) {
    header("Location: " . base_url('dashboard/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM tb_user WHERE username = ? AND status = 'aktif'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['foto'] = $user['foto'];
        
        header("Location: " . base_url('dashboard/index.php'));
        exit;
    } else {
        $error = "Username atau password salah, atau akun tidak aktif.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIDAKS</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #fff;
        }
        .login-container {
            min-height: 100vh;
        }
        .left-side {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .left-side h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }
        .left-side p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.8);
            max-width: 600px;
        }
        .right-side {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
        }
        .login-form-wrapper {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }
        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .brand-logo img {
            width: 80px;
            height: auto;
            margin-bottom: 1rem;
        }
        .brand-logo h4 {
            font-weight: 700;
            color: #1e293b;
            font-size: 1.25rem;
            margin: 0;
        }
        .brand-logo p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
        }
        .login-heading {
            margin-bottom: 2rem;
        }
        .login-heading h2 {
            font-weight: 700;
            color: #0f172a;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }
        .login-heading p {
            color: #64748b;
            font-size: 0.95rem;
        }
        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            margin-bottom: 0.5rem;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
            outline: none;
        }
        .btn-login {
            background-color: #0f172a;
            color: white;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 8px;
            border: none;
            width: 100%;
            margin-top: 1rem;
            transition: background-color 0.2s;
        }
        .btn-login:hover {
            background-color: #1e293b;
            color: white;
        }
        .login-footer {
            text-align: center;
            margin-top: 3rem;
            color: #94a3b8;
            font-size: 0.85rem;
        }
        
        @media (max-width: 991.98px) {
            .left-side {
                display: none;
            }
            .right-side {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 login-container">
            <?php
            $s = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1");
            $setting = $s->fetch();
            $app_name = $setting ? $setting['nama_app'] : 'SIDAKS';
            $school_name = $setting ? $setting['nama_sekolah'] : 'Sistem Informasi Sekolah';
            $logo = ($setting && !empty($setting['logo'])) ? $setting['logo'] : '';
            ?>
            <!-- Left Side (Hidden on Mobile) -->
            <div class="col-lg-7 left-side">
                <h1><?= htmlspecialchars($app_name) ?></h1>
                <p>Kelola dokumentasi, arsip, dan administrasi kegiatan <?= htmlspecialchars($school_name) ?> Anda dengan lebih cepat, akurat, dan profesional. Dirancang khusus untuk efisiensi sekolah.</p>
            </div>
            
            <!-- Right Side (Login Form) -->
            <div class="col-lg-5 right-side">
                <div class="login-form-wrapper">
                    <div class="brand-logo">
                        <?php if($logo): ?>
                            <img src="<?= htmlspecialchars($logo) ?>" alt="Logo" style="width: 80px; height: auto; margin: 0 auto 1rem; display: block;">
                        <?php else: ?>
                            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #0ea5e9, #2563eb); border-radius: 12px; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: bold;"><?= substr($app_name,0,1) ?></div>
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($app_name) ?></h4>
                        <p><?= htmlspecialchars($school_name) ?></p>
                    </div>
                    
                    <div class="login-heading">
                        <h2>Selamat Datang!</h2>
                        <p>Silakan masukkan kredensial Anda.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2 px-3" style="font-size: 0.9rem; border-radius: 8px;">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label">USERNAME</label>
                            <input type="text" name="username" class="form-control" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">PASSWORD</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn-login">Masuk ke Sistem</button>
                    </form>

                    <div class="login-footer">
                        &copy; <?= date('Y') ?> <?= htmlspecialchars($school_name) ?>.
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>