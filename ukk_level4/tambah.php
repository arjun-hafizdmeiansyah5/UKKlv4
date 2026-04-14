<?php
session_start();
include 'koneksi.php';

// Proteksi: Harus login dulu
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    // Menggunakan kolom spesifik agar tidak error jika struktur tabel berbeda
    mysqli_query($conn, "INSERT INTO data (nama) VALUES('$nama')");
    
    // Redirect otomatis sesuai role yang sedang login
    header("Location: dashboard_" . $_SESSION['role'] . ".php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Baru — CoreApp</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary-blue: #4338ca;
            --bg-soft: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-soft);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .form-card {
            background: #ffffff;
            border-radius: 24px;
            border: none;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #6366f1 100%);
            padding: 2.5rem 2rem;
            color: white;
            text-align: center;
        }

        .card-body-custom {
            padding: 2.5rem 2rem;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 2px solid #f1f5f9;
            transition: all 0.3s;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.1);
            outline: none;
        }

        .btn-save {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.8rem;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-save:hover {
            background-color: #3730a3;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(67, 56, 202, 0.2);
        }

        .btn-cancel {
            background-color: transparent;
            color: #94a3b8;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            color: #ef4444;
        }

        .icon-box {
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="form-card shadow-lg">
        <div class="card-header-custom">
            <div class="icon-box">
                <i data-lucide="plus" class="text-white"></i>
            </div>
            <h4 class="fw-bold mb-1">Tambah Data</h4>
            <p class="mb-0 small opacity-75">Masukkan informasi nama dengan benar</p>
        </div>

        <div class="card-body-custom">
            <form method="post" autocomplete="off">
                <div class="mb-4">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" required autofocus>
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" name="simpan" class="btn btn-save shadow-sm">
                        <i data-lucide="check-circle-2" style="width: 20px;"></i>
                        Simpan Data
                    </button>
                    
                    <div class="text-center mt-2">
                        <a href="dashboard_<?= $_SESSION['role']; ?>.php" class="btn btn-cancel">
                             Batal & Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>