<?php
session_start();
include 'includes/db.php';

// Cek apakah user sudah login, jika belum arahkan ke halaman login
if (!isset($_SESSION['user_name']) || !isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user_login = intval($_SESSION['id_user']);

// Ambil data lengkap user terbaru dari database Railway
try {
    $stmtUser = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmtUser->execute([$id_user_login]);
    $userData = $stmtUser->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $userData = [];
}

$nama_user = $userData['nama_lengkap'] ?? $_SESSION['user_name'];
$email_user = $userData['email'] ?? 'email@belumtersimpan.com';
$no_telp = $userData['no_telepon'] ?? '-'; // Menampilkan nomor telepon asli dari database atau tanda - jika kosong

// Ambil riwayat antrean HANYA milik user yang sedang login
try {
    $stmtQueue = $pdo->prepare("SELECT * FROM hospital_queues WHERE id_user = ? ORDER BY id_queue DESC LIMIT 3");
    $stmtQueue->execute([$id_user_login]);
    $userQueues = $stmtQueue->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $userQueues = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .navbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .navbar-brand { font-weight: 700; color: #0284c7 !important; letter-spacing: -0.5px; }
        .profile-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .avatar-circle { width: 80px; height: 80px; background: #e0f2fe; color: #0284c7; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <span class="bg-primary text-white rounded-3 px-2 py-1 me-2 fw-bold">+</span>
                RuangMedika
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5" style="max-width: 800px;">
        <div class="profile-card mb-4">
            <div class="d-flex align-items-center gap-4 mb-4 pb-4 border-bottom">
                <div class="avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($nama_user) ?></h3>
                    <p class="text-muted mb-2"><i class="bi bi-envelope me-1"></i> <?= htmlspecialchars($email_user) ?></p>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Akun Terverifikasi • Pasien RuangMedika</span>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Informasi Akun</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-4">
                        <span class="text-muted small d-block">Nomor Telepon</span>
                        <strong class="text-dark"><?= htmlspecialchars($no_telp) ?></strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-4">
                        <span class="text-muted small d-block">Status Keanggotaan</span>
                        <strong class="text-primary">Regular Member / Umum</strong>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="antrean.php" class="btn btn-primary rounded-pill px-4 fw-semibold">Lihat Antrean Saya</a>
                <a href="logout.php" class="btn btn-outline-danger rounded-pill px-4 fw-semibold">Keluar Akun</a>
            </div>
        </div>

        <!-- Riwayat / Aktivitas Terakhir -->
        <div class="profile-card">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Aktivitas & Riwayat Pendaftaran RS</h5>
            <?php if (!empty($userQueues)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($userQueues as $q): ?>
                        <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($q['nama_rs']) ?> - <?= htmlspecialchars($q['poli_tujuan']) ?></h6>
                                <span class="text-muted small">Nomor Antrean: <strong><?= htmlspecialchars($q['nomor_antrean']) ?></strong></span>
                            </div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Aktif</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">Belum ada riwayat pendaftaran poliklinik rumah sakit yang tercatat untuk akun Anda.</p>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>