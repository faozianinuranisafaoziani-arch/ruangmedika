<?php
session_start();
include 'includes/db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['id_user'] ?? 1;
$updateMessage = "";

// Proses jika form update dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_phone'])) {
    $newPhone = trim($_POST['no_telepon']);
    try {
        $updateStmt = $pdo->prepare("UPDATE users SET no_telepon = ? WHERE id_user = ?");
        $updateStmt->execute([$newPhone, $userId]);
        $updateMessage = "Nomor telepon berhasil diperbarui!";
    } catch (Exception $e) {
        $updateMessage = "Gagal memperbarui nomor telepon.";
    }
}

// Ambil data user terbaru dari database
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id_user = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $user = null;
}

$nama = $user['nama_lengkap'] ?? $_SESSION['user_name'];
$email = $user['email'] ?? 'email@domain.com';
$telepon = !empty($user['no_telepon']) ? $user['no_telepon'] : '-';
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
        .profile-container { max-width: 800px; margin: 40px auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .avatar-box { width: 70px; height: 70px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 1.8rem; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <div class="profile-container">
            <!-- Navigasi Atas -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar Akun
                </a>
            </div>

            <?php if (!empty($updateMessage)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($updateMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Informasi Utama Profil -->
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-box me-3">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1"><?= htmlspecialchars($nama) ?></h3>
                    <p class="text-muted mb-1"><i class="bi bi-envelope me-1"></i> <?= htmlspecialchars($email) ?></p>
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill"><i class="bi bi-shield-check me-1"></i> Akun Terverifikasi • Pasien RuangMedika</span>
                </div>
            </div>

            <hr class="mb-4">

            <!-- Informasi Akun & Nomor Telepon -->
            <h5 class="fw-bold text-primary mb-3">Informasi Kontak & Akun</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <small class="text-muted d-block mb-1">Nomor Telepon / WhatsApp</small>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($telepon) ?></span>
                            <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editPhoneModal">
                                <i class="bi bi-pencil-square me-1"></i> Ubah
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <small class="text-muted d-block mb-1">Status Keanggotaan</small>
                        <span class="fw-semibold text-dark">Regular Member / Umum</span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="antrean.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-ticket-perforated me-1"></i> Lihat Antrean Saya
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Edit Nomor Telepon -->
    <div class="modal fade" id="editPhoneModal" tabindex="-1" aria-labelledby="editPhoneModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <form method="POST" action="">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-primary" id="editPhoneModalLabel">Perbarui Nomor Telepon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Masukkan nomor WhatsApp atau telepon yang aktif untuk keperluan konfirmasi layanan medis.</p>
                        <div class="mb-3">
                            <label for="no_telepon" class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control rounded-pill px-3 py-2" id="no_telepon" name="no_telepon" value="<?= htmlspecialchars($user['no_telepon'] ?? '') ?>" placeholder="Contoh: 081234567890" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_phone" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>