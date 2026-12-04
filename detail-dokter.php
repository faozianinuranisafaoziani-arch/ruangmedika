<?php
include 'includes/db.php';

// Ambil ID dokter dari URL (contoh: detail-dokter.php?id=1)
$id = $_GET['id'] ?? 1;
try {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id_doctor = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $doc = null;
}

if (!$doc) {
    die("Dokter tidak ditemukan.");
}

// Avatar vektor dokter bawaan (aman 100% offline jika file foto belum ada di folder assets/img/)
$default_avatar = "data:image/svg+xml;utf8," . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120">
  <rect width="120" height="120" rx="60" fill="#e0f2fe"/>
  <circle cx="60" cy="44" r="22" fill="#0284c7"/>
  <path d="M24 108c0-20 16-34 36-34s36 14 36 34" fill="#0284c7"/>
  <path d="M55 74h10v16H55z" fill="#ffffff"/>
  <path d="M52 79h16v6H52z" fill="#ffffff"/>
</svg>');

// Cek keberadaan file foto lokal berdasarkan id_doctor
$foto_path = $default_avatar;
if (file_exists("assets/img/dokter-{$id}.jpg")) {
    $foto_path = "assets/img/dokter-{$id}.jpg";
} elseif (file_exists("assets/img/dokter-{$id}.png")) {
    $foto_path = "assets/img/dokter-{$id}.png";
} elseif (!empty($doc['foto']) && file_exists("assets/img/" . $doc['foto'])) {
    $foto_path = "assets/img/" . $doc['foto'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil <?= htmlspecialchars($doc['nama_dokter']) ?> - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .profile-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .btn-rm { background-color: #0284c7; border-color: #0284c7; color: white; border-radius: 50px; padding: 12px; font-weight: 600; }
        .btn-rm:hover { background-color: #0369a1; color: white; }
        .profile-doctor-img {
            width: 84px;
            height: 84px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e0f2fe;
            background-color: #f8fafc;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

    <div class="container my-5" style="max-width: 700px;">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>

        <div class="profile-card">
            <div class="d-flex align-items-center gap-4 mb-4">
                <img src="<?= $foto_path ?>" alt="<?= htmlspecialchars($doc['nama_dokter']) ?>" class="profile-doctor-img">
                <div>
                    <h3 class="fw-bold text-dark mb-1"><?= htmlspecialchars($doc['nama_dokter']) ?></h3>
                    <p class="text-muted mb-2"><?= htmlspecialchars($doc['spesialisasi']) ?> • Pengalaman <?= $doc['pengalaman_tahun'] ?> Tahun</p>
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">
                        <i class="bi bi-star-fill text-warning me-1"></i> <?= $doc['rating'] ?> (<?= $doc['jumlah_ulasan'] ?> ulasan pasien)
                    </span>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Tentang Dokter</h5>
            <p class="text-secondary small lh-lg">
                <?= htmlspecialchars($doc['nama_dokter']) ?> merupakan dokter spesialis terverifikasi yang aktif melayani pasien di jejaring fasilitas kesehatan mitra RuangMedika. Memiliki pengalaman klinis mendalam dalam penanganan medis dan konsultasi kesehatan menyeluruh.
            </p>

            <div class="row g-3 my-4">
                <div class="col-6">
                    <div class="p-3 bg-light rounded-3">
                        <span class="text-muted small d-block">Nomor STR / SIP</span>
                        <strong class="text-dark small">Terverifikasi Resmi</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-light rounded-3">
                        <span class="text-muted small d-block">Tarif Konsultasi Sesi</span>
                        <strong class="text-primary">Rp <?= number_format($doc['tarif_konsultasi'], 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>

            <!-- Tombol Pilihan Konsultasi (Chat atau Video Call) -->
            <div class="row g-2">
                <div class="col-md-6">
                    <a href="konsultasi.php?id=<?= $doc['id_doctor'] ?>" class="btn btn-outline-primary w-100 rounded-pill py-2 fw-semibold">
                        <i class="bi bi-chat-dots-fill me-1"></i> Chat Daring
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="video-call.php?id=<?= $doc['id_doctor'] ?>" class="btn btn-rm w-100 shadow-sm text-center text-decoration-none py-2">
                        <i class="bi bi-camera-video-fill me-1"></i> Video Call
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>