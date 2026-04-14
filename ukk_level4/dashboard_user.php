<?php
session_start();
include 'koneksi.php';

// Proteksi: Pastikan yang masuk adalah user
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard — Member Area</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary-blue: #4338ca; /* Indigo Blue */
            --secondary-blue: #6366f1;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
        }

        /* Navbar Style */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.8rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-blue) ! softened;
            letter-spacing: -0.5px;
        }

        /* Hero / Welcome Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            border-radius: 24px;
            padding: 3rem;
            color: white;
            margin-top: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(67, 56, 202, 0.15);
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        /* Table Card */
        .content-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table thead th {
            background-color: #f8fafc;
            padding: 1.25rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 1px solid #f1f5f9;
        }

        .table td {
            padding: 1.25rem;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }

        /* Profile & Buttons */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .btn-action {
            background-color: #ffffff;
            color: var(--primary-blue);
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-action:hover {
            background-color: #f5f3ff;
            transform: translateY(-2px);
        }

        .badge-number {
            background: #eef2ff;
            color: var(--primary-blue);
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="bg-primary rounded-2 p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i data-lucide="layout" class="text-white" style="width: 18px;"></i>
            </div>
            <span>DashboardUser</span>
        </a>
        
        <div class="ms-auto dropdown">
            <div class="d-flex align-items-center gap-3 cursor-pointer" data-bs-toggle="dropdown" style="cursor: pointer;">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 small fw-bold text-dark"><?= $_SESSION['username']; ?></p>
                    <p class="mb-0 text-muted" style="font-size: 11px;">Aktif</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=4338ca&color=fff&bold=true" class="user-avatar shadow-sm">
            </div>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 15px; min-width: 180px;">
                <li><a class="dropdown-item rounded-3 py-2 small" href="#"><i data-lucide="user" class="me-2 size-16"></i> Profil</a></li>
                <li><hr class="dropdown-divider opacity-50"></li>
                <li><a class="dropdown-item rounded-3 py-2 small text-danger fw-medium" href="logout.php"><i data-lucide="log-out" class="me-2 size-16"></i> Keluar</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="hero-section d-md-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold mb-1">Halo, <?= $_SESSION['username']; ?>! 👋</h2>
            <p class="mb-0 opacity-75">Ini adalah halaman dashboard untuk memantau data Anda.</p>
        </div>
        <div class="mt-4 mt-md-0">
            <a href="tambah.php" class="btn btn-action shadow-sm">
                <i data-lucide="plus-circle" class="me-2" style="width: 18px;"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="content-card">
        <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between bg-white">
            <h6 class="mb-0 fw-bold">Data Tersedia</h6>
            <i data-lucide="more-horizontal" class="text-muted"></i>
        </div>
        <div class="table-responsive">
            <table class="table hover mb-0">
                <thead>
                    <tr>
                        <th width="100">No</th>
                        <th>Nama Lengkap</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "SELECT * FROM data");
                    while ($d = mysqli_fetch_assoc($data)) {
                    ?>
                    <tr>
                        <td><span class="badge-number"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></span></td>
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($d['nama']) ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="mt-5 text-center text-muted small">
        &copy; <?= date('Y') ?> <b>Arjun</b>Hafizd
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>