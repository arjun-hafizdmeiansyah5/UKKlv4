<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Analytics</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-body: #fdfdff;
            --primary-color: #4338ca; /* Indigo */
            --accent-color: #6366f1;
            --text-dark: #1e293b;
            --glass: rgba(255, 255, 255, 0.8);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: #ffffff;
            border-right: 1px solid #f1f5f9;
            min-height: 100vh;
            padding: 1.5rem;
        }

        .nav-link {
            color: #64748b;
            font-weight: 500;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover, .nav-link.active {
            background-color: #f5f3ff;
            color: var(--primary-color);
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
        }

        /* Top Header Styling */
        .top-header {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(241, 245, 249, 1);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0.75rem 1.5rem;
        }

        /* Profile Dropdown */
        .profile-img {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
        }

        /* Table & Card */
        .main-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem 1rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
        }

        .table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
        }

        /* Buttons */
        .btn-add {
            background-color: var(--primary-color);
            color: white;
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }

        .btn-add:hover {
            background-color: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(67, 56, 202, 0.2);
        }

        .action-link {
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0 5px;
            padding: 6px 12px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .link-edit { color: #0f172a; background: #f1f5f9; }
        .link-delete { color: #ef4444; background: #fee2e2; }
        .link-edit:hover { background: #e2e8f0; }
        .link-delete:hover { background: #fecaca; }

    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-lg-2 d-none d-lg-block sidebar shadow-sm">
            <div class="d-flex align-items-center mb-5 mt-2 px-2">
                <div class="bg-primary rounded-3 p-2 me-2">
                    <i data-lucide="layers" class="text-white"></i>
                </div>
                <h5 class="mb-0 fw-bold tracking-tight">CoreApp</h5>
            </div>

            <nav class="nav flex-column">
                <a class="nav-link active" href="#"><i data-lucide="layout-grid"></i> Dashboard</a>
            </nav>
        </div>

        <div class="col-lg-10">
            <header class="top-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-semibold text-muted d-none d-md-block">Dashboard<span class="text-dark">Admin</span></h6>

                <div class="dropdown">
                    <div class="d-flex align-items-center gap-3 cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        <div class="text-end d-none d-sm-block">
                            <p class="mb-0 small fw-bold"><?= $_SESSION['username']; ?></p>
                            <p class="mb-0 text-muted" style="font-size: 10px;">Section</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=4338ca&color=fff&bold=true" class="profile-img">
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 mt-2" style="border-radius: 12px; min-width: 200px;">
                        <li><a class="dropdown-item rounded-2 py-2 small" href="#"><i data-lucide="user" class="me-2 size-16"></i> Profil saya</a></li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li><a class="dropdown-item rounded-2 py-2 small text-danger" href="logout.php"><i data-lucide="log-out" class="me-2 size-16"></i> Keluar</a></li>
                    </ul>
                </div>
            </header>

            <div class="p-4 p-lg-5">
                <div class="d-md-flex align-items-center justify-content-between mb-5">
                    <div>
                        <h2 class="fw-bold mb-1">Data Konten</h2>
                        <p class="text-muted">Kelola informasi data Anda di sini.</p>
                    </div>
                    <a href="tambah.php" class="btn btn-add d-inline-flex align-items-center shadow-sm">
                        <i data-lucide="plus-circle" class="me-2"></i> Tambah Data
                    </a>
                </div>

                <div class="main-card">
                    <div class="table-responsive">
                        <table class="table hover">
                            <thead>
                                <tr>
                                    <th># ID</th>
                                    <th>Nama Lengkap</th>
                                    <th class="text-end">Opsi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM data");
                                while ($d = mysqli_fetch_assoc($data)) {
                                ?>
                                <tr>
                                    <td class="text-muted fw-medium">#<?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($d['nama']) ?></td>
                                    <td class="text-end">
                                        <a href="edit.php?id=<?= $d['id'] ?>" class="action-link link-edit">
                                            Edit
                                        </a>
                                        <a href="delete.php?id=<?= $d['id'] ?>" class="action-link link-delete" onclick="return confirm('Hapus data ini?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <footer class="mt-5 py-4 border-top text-center text-muted small">
                    © 2026 <b>Arjun</b>Hafizd.
                </footer>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Inisialisasi ikon Lucide
    lucide.createIcons();
</script>
</body>
</html>