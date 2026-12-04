<?php
include 'includes/db.php';

// Ambil antrean terakhir atau antrean aktif untuk ditampilkan detailnya
try {
    $stmtQueue = $pdo->query("SELECT * FROM hospital_queues ORDER BY id_queue DESC LIMIT 1");
    $activeQueue = $stmtQueue->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $activeQueue = null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail & Persiapan Berobat - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .card-custom { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .step-icon { width: 44px; height: 44px; background: #e0f2fe; color: #0284c7; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
    </style>
</head>
<body>

    <div class="container my-5" style="max-width: 800px;">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

        <!-- Header Kartu Informasi Antrean Aktif -->
        <div class="card-custom mb-4 text-center">
            <span class="text-uppercase text-primary fw-bold small tracking-wider">Status Antrean Digital Aktif</span>
            <?php if ($activeQueue): ?>
                <h2 class="fw-bold text-dark my-2"><?= htmlspecialchars($activeQueue['nomor_antrean']) ?></h2>
                <p class="text-muted mb-2"><?= htmlspecialchars($activeQueue['nama_rs']) ?> • <strong><?= htmlspecialchars($activeQueue['poli_tujuan']) ?></strong></p>
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                    <i class="bi bi-clock-history me-1"></i> Estimasi Waktu Tunggu: ~<?= $activeQueue['estimasi_tunggu_menit'] ?> Menit
                </span>
            <?php else: ?>
                <h4 class="text-muted my-3">Belum ada nomor antrean aktif terdaftar.</h4>
                <a href="antrean.php" class="btn btn-primary rounded-pill btn-sm px-4">Daftar Antrean Sekarang</a>
            <?php endif; ?>
        </div>

        <!-- Panduan Persiapan Dokumen & Kunjungan -->
        <div class="card-custom mb-4">
            <h4 class="fw-bold text-dark mb-3"><i class="bi bi-clipboard2-check-fill text-primary me-2"></i>Persiapan Wajib Menuju Poliklinik</h4>
            <p class="text-muted small mb-4">Pastikan dokumen berikut dibawa lengkap untuk memperlancar proses verifikasi pendaftaran di rumah sakit mitra.</p>

            <div class="d-flex align-items-start gap-3 mb-3 p-3 bg-light rounded-4">
                <div class="step-icon"><i class="bi bi-person-badge"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">1. Kartu Identitas Resmi (KTP / KIA)</h6>
                    <p class="text-muted small mb-0">Digunakan untuk validasi data kependudukan pasien di loket pendaftaran mandiri RS.</p>
                </div>
            </div>

            <div class="d-flex align-items-start gap-3 mb-3 p-3 bg-light rounded-4">
                <div class="step-icon"><i class="bi bi-card-checklist"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">2. Kartu JKN / BPJS Kesehatan / Asuransi</h6>
                    <p class="text-muted small mb-0">Wajib dibawa bagi pasien yang menggunakan penjaminan pembiayaan kesehatan.</p>
                </div>
            </div>

            <div class="d-flex align-items-start gap-3 mb-3 p-3 bg-light rounded-4">
                <div class="step-icon"><i class="bi bi-file-earmark-medical"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">3. Surat Rujukan Faskes Tingkat 1 (Jika Ada)</h6>
                    <p class="text-muted small mb-0">Diperlukan khusus untuk pasien poli spesialis yang dirujuk dari Puskesmas atau Klinik Pratama.</p>
                </div>
            </div>

            <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-4">
                <div class="step-icon"><i class="bi bi-alarm"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">4. Waktu Kedatangan</h6>
                    <p class="text-muted small mb-0">Disarankan tiba di rumah sakit 30 menit lebih awal sebelum estimasi waktu panggilan nomor antrean.</p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="antrean.php" class="btn btn-primary rounded-pill px-5 py-3 fw-semibold shadow-sm">
                <i class="bi bi-arrow-right-circle me-2"></i> Kelola / Ambil Antrean Baru
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>