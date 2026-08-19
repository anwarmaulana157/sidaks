<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    header("Location: " . base_url('login.php'));
    exit;
}

$s = $pdo->query("SELECT * FROM tb_pengaturan WHERE id = 1");
$set = $s->fetch();
$app_name = $set ? $set['nama_app'] : 'SIDAKS';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($app_name) ?> Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; 
            color: #334155; 
        }
        .sidebar { 
            width: 320px; 
            background-color: #0f172a; 
            color: #cbd5e1; 
            transition: all 0.3s;
            z-index: 1040;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }
        .sidebar-brand { font-weight: 700; font-size: 1.25rem; letter-spacing: 0.5px; color: #fff !important; }
        .sidebar a.nav-link { 
            color: #94a3b8; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: flex; 
            align-items: center; 
            border-radius: 6px; 
            margin: 0 16px 6px 16px; 
            transition: all 0.2s ease-in-out; 
            font-weight: 500;
            font-size: 0.95rem;
        }
        .sidebar a.nav-link i { font-size: 1.1rem; margin-right: 12px; opacity: 0.8; transition: all 0.2s;}
        .sidebar a.nav-link:hover { 
            background-color: #1e293b; 
            color: #f8fafc; 
        }
        .sidebar a.nav-link:hover i { opacity: 1; }
        .sidebar a.nav-link.active { 
            background-color: #ec4899; 
            color: #ffffff; 
            box-shadow: 0 4px 6px -1px rgba(236, 72, 153, 0.3);
        }
        .sidebar a.nav-link.active i { color: #ffffff; opacity: 1; }
        
        .main-content { height: 100vh; overflow: hidden; display: flex; flex-direction: column; }
        .navbar { background: transparent !important; padding: 10px 30px; border-bottom: 1px solid #e2e8f0; margin-bottom: 0 !important;}
        
        .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1); margin-bottom: 24px;}
        .card-header { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 15px 20px; font-weight: 600; color:#0f172a; border-radius: 10px 10px 0 0 !important;}
        
        .btn-primary { background-color: #0f172a; border-color: #0f172a; border-radius: 6px; font-weight: 500;}
        .btn-primary:hover, .btn-primary:focus { background-color: #1e293b; border-color: #1e293b; box-shadow: 0 0 0 0.25rem rgba(15, 23, 42, 0.25);}
        
        .table th { border-bottom: 2px solid #e2e8f0; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px;}
        .table td { vertical-align: middle; color: #334155; font-size: 0.9rem;}
        
        .form-control, .form-select { border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.9rem; padding: 0.6rem 0.75rem;}
        .form-control:focus, .form-select:focus { border-color: #ec4899; box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1); }
        .form-label { font-size: 0.8rem; font-weight: 600; color: #475569; }
        
        .badge { font-weight: 500; border-radius: 4px; padding: 0.35em 0.6em; }
        
        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -320px; height: 100vh; }
            .sidebar.show { left: 0; }
            .overlay { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(15, 23, 42, 0.4); z-index:1039; backdrop-filter: blur(2px);}
            .overlay.show { display: block; }
            .content-wrapper { padding: 15px !important; }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-grow-1 main-content w-100 d-flex flex-column">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid px-0">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-white border d-md-none me-3 rounded shadow-sm" type="button" onclick="toggleSidebar()">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <h5 class="mb-0 fw-bold text-dark d-none d-md-block"><?= htmlspecialchars($app_name) ?> Workspace</h5>
                    </div>
                    
                    <div class="d-flex align-items-center ms-auto">
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle bg-white border px-3 py-2 rounded shadow-sm text-dark fw-medium d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" style="font-size: 0.9rem;">
                                <?php if(!empty($_SESSION['foto'])): ?>
                                    <img src="<?= base_url($_SESSION['foto']) ?>" class="rounded-circle me-2 object-fit-cover shadow-sm" style="width: 24px; height: 24px; border: 1px solid #e2e8f0;" alt="Foto">
                                <?php else: ?>
                                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 0.75rem;">
                                        <?= substr($_SESSION['nama'] ?? 'U', 0, 1); ?>
                                    </div>
                                <?php endif; ?>
                                <?= htmlspecialchars($_SESSION['nama'] ?? 'User'); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border shadow-sm mt-2" style="border-radius:8px; font-size:0.9rem;">
                                <li><a class="dropdown-item py-2" href="<?= base_url('profil/index.php'); ?>"><i class="bi bi-person-circle text-primary me-2"></i> Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('logout.php'); ?>"><i class="bi bi-box-arrow-right text-danger me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            <div class="content-wrapper flex-grow-1" style="overflow-y: auto; padding: 25px 30px;">
                <div class="container-fluid px-0">