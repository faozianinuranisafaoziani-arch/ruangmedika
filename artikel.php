<?php
// Daftar artikel kesehatan lengkap (sesuai prototipe Figma RuangMedika)
$articles = [
    1 => [
        'title' => 'Pentingnya Pemeriksaan Kesehatan Berkala',
        'category' => 'Pencegahan',
        'date' => '3 Desember 2026',
        'read_time' => '4 menit baca',
        'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80',
        'content' => 'Pemeriksaan kesehatan berkala (medical check-up) bukan hanya dilakukan saat tubuh merasa sakit. Deteksi dini membantu menjaga kualitas hidup, mengenali potensi risiko penyakit kronis sejak awal, serta memastikan langkah penanganan yang cepat dan tepat. Langkah sederhana ini merupakan investasi jangka panjang untuk kesehatan Anda dan keluarga.'
    ],
    2 => [
        'title' => 'Tips Menjaga Pola Tidur yang Berkualitas',
        'category' => 'Gaya Hidup',
        'date' => '2 Desember 2026',
        'read_time' => '3 menit baca',
        'image' => 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=800&q=80',
        'content' => 'Tidur yang cukup dan berkualitas memainkan peran vital dalam memulihkan energi fisik maupun mental. Kurang tidur kronis dapat menurunkan sistem kekebalan tubuh, memicu stres, dan meningkatkan risiko berbagai penyakit. Usahakan tidur 7–8 jam sehari dengan jadwal yang konsisten serta kurangi penggunaan gawai sebelum tidur.'
    ],
    3 => [
        'title' => 'Kebiasaan Sehat Bersama Keluarga di Rumah',
        'category' => 'Keluarga',
        'date' => '1 Desember 2026',
        'read_time' => '5 menit baca',
        'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=800&q=80',
        'content' => 'Membangun gaya hidup sehat paling efektif dimulai dari lingkungan keluarga di rumah. Mulailah dari kebiasaan kecil seperti rutin berolahraga bersama di akhir pekan, menyiapkan menu makanan bergizi seimbang dengan banyak serat, serta saling mendukung kebiasaan positif setiap hari.'
    ]
];

// Ambil ID artikel dari URL (default ke artikel 1 jika tidak ada)
$id = $_GET['id'] ?? 1;
$current_article = $articles[$id] ?? $articles[1];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($current_article['title']) ?> - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .article-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .article-img { width: 100%; height: 320px; object-fit: cover; border-radius: 14px; margin-bottom: 24px; }
    </style>
</head>
<body>

    <div class="container my-5" style="max-width: 800px;">
        <a href="index.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 mb-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

        <div class="article-card">
            <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill fw-semibold"><?= htmlspecialchars($current_article['category']) ?></span>
            <h1 class="fw-bold mb-3 display-6 text-dark"><?= htmlspecialchars($current_article['title']) ?></h1>
            <div class="d-flex align-items-center text-muted small mb-4 gap-3">
                <span><i class="bi bi-calendar3 me-1"></i> <?= htmlspecialchars($current_article['date']) ?></span>
                <span><i class="bi bi-clock me-1"></i> <?= htmlspecialchars($current_article['read_time']) ?></span>
            </div>

            <img src="<?= htmlspecialchars($current_article['image']) ?>" alt="Ilustrasi Artikel" class="article-img">

            <div class="article-content lh-lg text-secondary">
                <p class="lead text-dark fw-semibold mb-4"><?= htmlspecialchars($current_article['content']) ?></p>
                <p>Melalui platform <strong>RuangMedika</strong>, kami berkomitmen untuk terus menyediakan edukasi kesehatan yang mudah diakses oleh siapa saja. Pencegahan dini selalu menjadi langkah terbaik sebelum penanganan medis lanjutan.</p>
                <p>Bagikan artikel ini kepada keluarga dan kerabat terdekat agar bersama-sama kita membangun kesadaran pentingnya menjaga kesehatan fisik dan mental setiap hari.</p>
            </div>

            <hr class="my-4">
            <div class="d-flex justify-content-between align-items-center">
                <span class="small text-muted">Tim Edukasi Kesehatan RuangMedika</span>
                <a href="index.php" class="btn btn-primary btn-sm rounded-pill px-4">Selesai Membaca</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>