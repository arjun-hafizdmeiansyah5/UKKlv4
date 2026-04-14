<?php
session_start();
include 'koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM user 
         WHERE username='$username' AND password='$password'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: dashboard_admin.php");
        } else {
            header("Location: dashboard_user.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Ke Sistem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
        }

        .login-header {
            background: #4e73df;
            padding: 40px 20px;
            text-align: center;
            color: white;
        }

        .login-header h4 {
            font-weight: 600;
            margin: 0;
            letter-spacing: 1px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #d1d3e2;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25 margin-left: rgba(78, 115, 223, 0.25);
            border-color: #4e73df;
        }

        .btn-login {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: #2e59d9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            
            <div class="card login-card shadow-lg">
                <div class="login-header">
                    <h4>SELAMAT DATANG</h4>
                    <p class="small mb-0 opacity-75">Silakan masuk ke akun Anda</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <div class="text-center w-100">
                                <b>Oops!</b> <?= $error ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">USERNAME</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required autocomplete="off">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary btn-login w-100 text-uppercase">
                            Login Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">&copy; <?= date('Y') ?>ArjunHafizdMeiansyah</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>