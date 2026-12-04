<?php
session_start();
include 'includes/db.php';

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($nama_lengkap) && !empty($email) && !empty($password)) {
        try {
            // 1. Cek apakah email sudah terdaftar sebelumnya
            $stmtCek = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
            $stmtCek->execute([$email]);
            if ($stmtCek->rowCount() > 0) {
                $error_msg = "Email tersebut sudah terdaftar. Silakan gunakan email lain atau langsung Masuk.";
            } else {
                // 2. Simpan user baru ke database PostgreSQL Railway
                $stmtInsert = $pdo->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
                $stmtInsert->execute([$nama_lengkap, $email, $password]);

                // 3. Ambil id_user yang baru saja dibuat
                $new_id_user = $pdo->lastInsertId();

                // 4. Set Session agar langsung otomatis login
                $_SESSION['id_user'] = $new_id_user;
                $_SESSION['user_name'] = $nama_lengkap;
                
                // 5. Arahkan ke beranda
                header("Location: index.php");
                exit;
            }
        } catch (Exception $e) {
            $error_msg = "Gagal mendaftarkan akun: " . $e->getMessage();
        }
    } else {
        $error_msg = "Semua kolom wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .auth-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); max-width: 480px; margin: 60px auto; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1px solid #cbd5e1; }
        .form-control:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
    </style>
</head>
<body>

    <div class="container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <a href="index.php" class="text-decoration-none d-inline-flex align-items-center mb-3">
                    <span class="bg-primary text-white rounded-3 px-2 py-1 me-2 fw-bold">+</span>
                    <span class="fw-bold fs-4 text-primary">RuangMedika</span>
                </a>
                <h4 class="fw-bold text-dark">Buat Akun Baru</h4>
                <p class="text-muted small">Daftar untuk mulai konsultasi dan pendaftaran poliklinik.</p>
            </div>

            <?php if ($error_msg): ?>
                <div class="alert alert-danger rounded-4 p-3 mb-4 small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email atau Nomor Telepon</label>
                    <input type="text" name="email" class="form-control" placeholder="contoh@ruangmedika.id" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-semibold shadow-sm">
                    Daftar & Masuk
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <span class="text-muted small">Sudah punya akun? </span>
                <a href="login.php" class="fw-semibold text-primary text-decoration-none small">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>