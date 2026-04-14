<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya admin yang bisa edit
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard_admin.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM data WHERE id='$id'");
$d = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$d) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='dashboard_admin.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    mysqli_query($conn, "UPDATE data SET nama='$nama' WHERE id='$id'");
    
    header("Location: dashboard_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data — Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary-indigo: #4338ca;
            --bg-body: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .edit-card {
            background: #ffffff;
            border-radius: 28px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .card-header-edit {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 2.5rem 2rem;
            color: white;
            text-align: center;
        }

        .card-body-edit {
            padding: 2.5rem 2rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.8rem;
        }

        .form-control {
            border-radius: 14px;
            padding: 0.8rem 1.2rem;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.2s;
            font-weight: 500;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary-indigo);
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.1);
        }

        .btn-update {
            background-color: var(--primary-indigo);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 0.9rem;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-update:hover {
            background-color: #3730a3;
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(67, 56, 202, 0.3);
        }

        .btn-back {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }

        .btn-back:hover {
            color: #64748b;
        }

        .icon-circle {
            background: rgba(255, 255, 255, 0.15);
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
        }
    </style>
</head>
<body>

<div class="edit-card shadow-lg">
    <div class="card-header-edit">
        <div class="icon-circle">
            <i data-lucide="edit-3" class="text-white"></i>
        </div>
        <h4 class="fw-bold mb-1">Perbarui Data</h4>
        <p class="mb-0 small opacity-75">ID Referensi: #<?= htmlspecialchars($id) ?></p>
    </div>

    <div class="card-body-edit">
        <form method="post" autocomplete="off">
            <div class="mb-4">
                <label class="form-label">Nama Lengkap Saat Ini</label>
                <input type="text" name="nama" class="form-control" 
                       value="<?= htmlspecialchars($d['nama']); ?>" required autofocus>
            </div>

            <div class="d-grid gap-3">
                <button type="submit" name="update" class="btn btn-update">
                    <i data-lucide="save" style="width: 18px;"></i>
                    Simpan Perubahan
                </button>
                
                <div class="text-center mt-2">
                    <a href="dashboard_admin.php" class="btn btn-back">
                        <i data-lucide="arrow-left" style="width: 16px;"></i>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>