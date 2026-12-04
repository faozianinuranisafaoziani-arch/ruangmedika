<?php
include 'includes/db.php';
$stmt = $pdo->query("SELECT * FROM doctors ORDER BY id_doctor ASC");
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Avatar vektor dokter bawaan (aman 100% offline jika file foto belum ada di folder assets/img/)
$default_avatar = "data:image/svg+xml;utf8," . rawurlencode('
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120">
  <rect width="120" height="120" rx="60" fill="#e0f2fe"/>
  <circle cx="60" cy="44" r="22" fill="#0284c7"/>
  <path d="M24 108c0-20 16-34 36-34s36 14 36 34" fill="#0284c7"/>
  <path d="M55 74h10v16H55z" fill="#ffffff"/>
  <path d="M52 79h16v6H52z" fill="#ffffff"/>
</svg>');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Dokter - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .doctor-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            transition: all 0.2s ease;
        }
        .doctor-card:hover {
            border-color: #0284c7;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.08);
            transform: translateY(-2px);
        }
        .doctor-photo {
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
    <div class="container my-5" style="max-width: 960px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">Konsultasi Online</span>
        </div>

        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">Daftar Dokter Spesialis Mitra</h3>
            <p class="text-muted small">Pilih dokter spesialis sesuai keluhan kesehatan Anda untuk mulai berkonsultasi.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($doctors as $doc): ?>
                <?php
                // Cek apakah ada file foto lokal di assets/img/dokter-{id}.jpg atau .png
                $id = $doc['id_doctor'];
                $foto_path = $default_avatar;
                if (file_exists("assets/img/dokter-{$id}.jpg")) {
                    $foto_path = "assets/img/dokter-{$id}.jpg";
                } elseif (file_exists("assets/img/dokter-{$id}.png")) {
                    $foto_path = "assets/img/dokter-{$id}.png";
                } elseif (!empty($doc['foto']) && file_exists("assets/img/" . $doc['foto'])) {
                    $foto_path = "assets/img/" . $doc['foto'];
                }
                ?>
                <div class="col-md-6">
                    <div class="doctor-card p-4 h-100 d-flex align-items-center gap-3">
                        <img src="<?= $foto_path ?>" alt="<?= htmlspecialchars($doc['nama_dokter']) ?>" class="doctor-photo">
                        
                        <div class="flex-grow-1">
                            <span class="badge bg-primary-subtle text-primary rounded-pill mb-1" style="font-size: 11px;">
                                <?= htmlspecialchars($doc['spesialisasi']) ?>
                            </span>
                            <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($doc['nama_dokter']) ?></h5>
                            <p class="text-muted small mb-3">
                                Tarif Konsultasi: <strong class="text-dark">Rp <?= number_format($doc['tarif_konsultasi'], 0, ',', '.') ?></strong>
                            </p>
                            <a href="konsultasi.php?id=<?= $doc['id_doctor'] ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold">
                                Mulai Konsultasi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>