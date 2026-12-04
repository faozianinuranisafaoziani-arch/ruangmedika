<?php
session_start();
include 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        try {
            // Cari data user berdasarkan email atau nama_lengkap di database
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR nama_lengkap = ?");
            $stmt->execute([$email, $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Cek apakah user ditemukan dan password-nya cocok
            // (Catatan: jika di register.php password menggunakan password_hash, gunakan password_verify. 
            // Jika masih plain text seperti '123456', bisa langsung dicek dengan ==)
            if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
                
                // Simpan sesi penting dengan aman ke dalam Session
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['user_name'] = $user['nama_lengkap'];
                
                header("Location: index.php");
                exit;
            } else {
                $error = "Email/Nama atau Kata Sandi salah!";
            }
        } catch (Exception $e) {
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    } else {
        $error = "Harap isi email dan kata sandi terlebih dahulu.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .login-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 40px; width: 100%; max-width: 440px; box-shadow: 0 12px 30px rgba(2, 132, 199, 0.06); }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1px solid #cbd5e1; }
        .form-control:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
        .btn-rm { background-color: #0284c7; border-color: #0284c7; color: white; border-radius: 50px; padding: 12px; font-weight: 600; }
        .btn-rm:hover { background-color: #0369a1; color: white; }
    </style>
</head>
<body>

    <div class="login-card">
        <a href="index.php" class="text-decoration-none text-muted small d-inline-block mb-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

        <div class="d-flex align-items-center mb-3">
            <span class="bg-primary text-white rounded-3 px-2 py-1 me-2 fw-bold">+</span>
            <span class="fw-bold text-primary fs-5">RuangMedika</span>
        </div>

        <h3 class="fw-bold text-dark mb-1">Selamat datang kembali.</h3>
        <p class="text-muted small mb-4">Masuk untuk melanjutkan konsultasi dokter atau pendaftaran poliklinik rumah sakit.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small rounded-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Email atau Nama Lengkap</label>
                <input type="text" name="email" class="form-control" placeholder="Masukkan email atau nama Anda" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-rm w-100 mt-2 mb-3 shadow-sm">Masuk & Lanjutkan</button>
        </form>

        <div class="text-center">
            <span>Belum punya akun? <a href="register.php" class="text-primary text-decoration-none fw-semibold">Daftar Sekarang</a></span>
        </div>
    </div>

</body>
</html>