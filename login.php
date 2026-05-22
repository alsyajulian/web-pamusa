<?php
// Jika sudah login, langsung lempar ke admin
session_start();
if (isset($_SESSION['username'])) {
    header("Location: admin.php");
    exit();
}

// Ambil pesan error jika ada
 $pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMK Negeri 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 420px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #343a40 0%, #212529 100%);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .login-header i {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        .login-header h4 {
            font-weight: bold;
            margin: 0;
        }
        .login-body {
            padding: 30px;
            background: white;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
        }
        .btn-login:hover {
            opacity: 0.9;
            color: white;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #667eea;
        }
        .form-control.with-icon {
            border-left: none;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <i class="bi bi-building"></i>
            <h4>SMK Negeri 4 Bogor</h4>
            <small class="opacity-75">Sistem Manajemen Data Sekolah</small>
        </div>

        <!-- Body Form -->
        <div class="login-body">
            
            <!-- Pesan Error / Sukses -->
            <?php if ($pesan == 'gagal'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> Username atau password salah!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($pesan == 'belum_login'): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-shield-exclamation"></i> Anda harus login terlebih dahulu!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($pesan == 'logout'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> Anda berhasil logout.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control with-icon" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control with-icon" placeholder="Masukkan password" required>
                    </div>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> LOGIN
                </button>
            </form>

            <!-- Info Akun Demo -->
            <div class="mt-4 p-3 bg-light rounded-3" style="font-size: 0.85rem;">
                <strong class="d-block mb-2"><i class="bi bi-info-circle"></i> Akun Demo:</strong>
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td><span class="badge bg-danger">Admin</span></td>
                        <td>admin / admin123</td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-primary">Kelas</span></td>
                        <td>guru_pplg / guru123</td>
                    </tr>
                    <tr>
                        <td><span class="badge bg-info">Siswa</span></td>
                        <td>ahmad_fauzi / siswa123</td>
                    </tr>
                </table>
            </div>

            <div class="text-center mt-3">
                <a href="index.html" class="text-decoration-none text-muted" style="font-size: 0.9rem;">                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>