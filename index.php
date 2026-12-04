<?php
session_start();
include 'includes/db.php';

// Mengambil data dokter & antrean TERBARU dari database PostgreSQL
try {
    $stmtDoc = $pdo->query("SELECT * FROM doctors ORDER BY id_doctor ASC");
    $doctors = $stmtDoc->fetchAll(PDO::FETCH_ASSOC);

    // Mengambil antrean paling akhir (terbaru) yang didaftarkan
    $stmtQueue = $pdo->query("SELECT * FROM hospital_queues ORDER BY id_queue DESC LIMIT 1");
    $activeQueue = $stmtQueue->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $doctors = [];
    $activeQueue = null;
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangMedika - Teman Sehat, Setiap Saat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .navbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .navbar-brand { font-weight: 700; color: #0284c7 !important; letter-spacing: -0.5px; }
        
        /* Hero Banner */
        .hero-figma {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            border-radius: 24px;
            color: #ffffff;
            padding: 40px;
            box-shadow: 0 12px 24px rgba(2, 132, 199, 0.12);
        }
        
        /* Search Bar */
        .search-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            padding: 10px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.95rem;
        }

        /* Kartu Layanan & Fitur */
        .figma-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            transition: all 0.2s ease;
        }
        .figma-card:hover {
            border-color: #0284c7;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(2, 132, 199, 0.08);
        }
        .icon-circle {
            width: 52px;
            height: 52px;
            background: #e0f2fe;
            color: #0284c7;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }
        .queue-badge {
            background: #eff6ff;
            border: 1px dashed #3b82f6;
            border-radius: 16px;
        }
        .home-doctor-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e0f2fe;
            background-color: #f8fafc;
            flex-shrink: 0;
        }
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
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link fw-semibold text-primary" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link text-muted" href="dokter.php">Cari Dokter</a></li>
                    <li class="nav-item"><a class="nav-link text-muted" href="antrean.php">Antrean Saya</a></li>
                    <li class="nav-item"><a class="nav-link text-muted" href="#artikel">Artikel Kesehatan</a></li>
                    
                    <li class="nav-item ms-lg-2">
                        <?php if (isset($_SESSION['user_name'])): ?>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle fs-5"></i>
                                    <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                                    <li><a class="dropdown-item py-2 small fw-semibold text-dark" href="profil.php"><i class="bi bi-person-badge me-2 text-primary"></i>Profil Saya</a></li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li><a class="dropdown-item py-2 small text-danger fw-semibold" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary rounded-pill px-4 fw-semibold">Masuk / Daftar</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container my-4">
        
        <!-- Header Sapaan & Search Bar -->
        <div class="row align-items-center mb-4 g-3">
            <div class="col-md-6">
                <span class="text-muted small">Teman Sehat, Setiap Saat</span>
                <h4 class="fw-bold mb-0">Halo, <?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'Teman Sehat' ?> 👋</h4>
            </div>
            <div class="col-md-6">
                <div class="search-box d-flex align-items-center gap-2">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" id="liveSearchInput" placeholder="Cari dokter umum, spesialis, poli RS, atau artikel kesehatan...">
                </div>
            </div>
        </div>

        <!-- Hero Banner & Kartu Antrean Saya -->
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="hero-figma h-100 d-flex flex-column justify-content-center">
                    <span class="badge bg-white text-primary align-self-start px-3 py-2 rounded-pill fw-bold mb-3">
                        Layanan Kesehatan Hybrid Terpadu
                    </span>
                    <h1 class="fw-bold display-6 mb-3">Kesehatanmu, lebih mudah dijangkau.</h1>
                    <p class="text-white-50 mb-4">
                        Mulai dari edukasi kesehatan, konsultasi Chat & Video Call dokter ber-STR/SIP, hingga pendaftaran poliklinik rumah sakit dalam satu alur terarah.
                    </p>
                    <div>
                        <a href="konsultasi.php" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2 me-2 shadow-sm">
                            Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="#perjalanan" class="btn btn-outline-light rounded-pill px-4 py-2">
                            Lihat Alur Layanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kartu Status Antrean Saya (Otomatis Menampilkan Nomor Terbaru) -->
            <div class="col-lg-4">
                <div class="figma-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-dark"><i class="bi bi-ticket-perforated text-primary me-2"></i>Antrean Saya</span>
                            <span class="badge bg-primary-subtle text-primary rounded-pill">Live</span>
                        </div>
                        
                        <?php if ($activeQueue): ?>
                            <div class="queue-badge p-3 text-center mb-3">
                                <span class="text-muted small d-block"><?= htmlspecialchars($activeQueue['nama_rs']) ?> • <?= htmlspecialchars($activeQueue['poli_tujuan']) ?></span>
                                <h1 class="fw-bold text-primary my-1 display-5"><?= htmlspecialchars($activeQueue['nomor_antrean']) ?></h1>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3">
                                    Estimasi Tunggu: ~<?= $activeQueue['estimasi_tunggu_menit'] ?> Menit
                                </span>
                            </div>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-info-circle me-1"></i> Siapkan KTP & kartu JKN/asuransi sebelum menuju poliklinik.
                            </p>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <p class="text-muted small mb-2">Belum ada antrean aktif terdaftar.</p>
                                <a href="antrean.php" class="btn btn-outline-primary btn-sm rounded-pill">Daftar Berobat RS</a>
                            </div>
                        <?php endif; ?>
                    </div>
                   <a href="detail-antrean.php" class="btn btn-primary w-100 rounded-pill mt-3 fw-semibold">Lihat Detail & Persiapan</a>
                </div>
            </div>
        </div>

        <!-- Menu Kebutuhan Hari Ini -->
        <section class="mb-5">
            <h5 class="fw-bold mb-3">Apa yang kamu butuhkan hari ini?</h5>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="dokter.php" class="text-decoration-none text-dark">
                        <div class="figma-card p-4 text-center h-100">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-chat-dots-fill"></i></div>
                            <h6 class="fw-bold mb-1">Chat Dokter</h6>
                            <p class="text-muted small mb-0">Tanya jawab cepat dengan dokter siaga</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="video-call.php" class="text-decoration-none text-dark">
                        <div class="figma-card p-4 text-center h-100">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-camera-video-fill"></i></div>
                            <h6 class="fw-bold mb-1">Video Call</h6>
                            <p class="text-muted small mb-0">Tatap muka daring lebih nyaman</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="antrean.php" class="text-decoration-none text-dark">
                        <div class="figma-card p-4 text-center h-100">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-hospital-fill"></i></div>
                            <h6 class="fw-bold mb-1">Pendaftaran RS</h6>
                            <p class="text-muted small mb-0">Booking poli RSUD Tigaraksa & mitra</p>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#artikel" class="text-decoration-none text-dark">
                        <div class="figma-card p-4 text-center h-100">
                            <div class="icon-circle mx-auto mb-3"><i class="bi bi-journal-text"></i></div>
                            <h6 class="fw-bold mb-1">Artikel Sehat</h6>
                            <p class="text-muted small mb-0">Baca hari ini, lebih sehat esok</p>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Pilihan Poli Tujuan RS (Interaktif & Bisa Diklik) -->
        <section class="mb-5">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Pilih Poli Tujuanmu</h5>
                <span class="text-muted small">Layanan Poliklinik Mitra • RSUD Tigaraksa</span>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-3 poli-item">
                    <a href="antrean.php?poli=Poli+Umum" class="text-decoration-none d-block h-100">
                        <div class="figma-card p-3 d-flex align-items-center gap-3 h-100">
                            <div class="icon-circle flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.1rem;">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small text-dark">Poli Umum</h6>
                                <span class="text-muted" style="font-size: 11px;">Pemeriksaan dasar</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3 poli-item">
                    <a href="antrean.php?poli=Poli+Anak" class="text-decoration-none d-block h-100">
                        <div class="figma-card p-3 d-flex align-items-center gap-3 h-100">
                            <div class="icon-circle flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.1rem;">
                                <i class="bi bi-emoji-smile"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small text-dark">Poli Anak</h6>
                                <span class="text-muted" style="font-size: 11px;">Kesehatan anak</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3 poli-item">
                    <a href="antrean.php?poli=Poli+Gigi" class="text-decoration-none d-block h-100">
                        <div class="figma-card p-3 d-flex align-items-center gap-3 h-100">
                            <div class="icon-circle flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.1rem;">
                                <i class="bi bi-shield-plus"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small text-dark">Poli Gigi</h6>
                                <span class="text-muted" style="font-size: 11px;">Perawatan gigi & mulut</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3 poli-item">
                    <a href="antrean.php?poli=Poli+Penyakit+Dalam" class="text-decoration-none d-block h-100">
                        <div class="figma-card p-3 d-flex align-items-center gap-3 h-100">
                            <div class="icon-circle flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.1rem;">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 small text-dark">Poli Penyakit Dalam</h6>
                                <span class="text-muted" style="font-size: 11px;">Konsultasi spesialis</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Alur Perjalanan Kesehatan -->
        <section id="perjalanan" class="figma-card p-4 p-md-5 mb-5">
            <div class="row align-items-center mb-4">
                <div class="col-md-8">
                    <span class="text-primary fw-semibold small text-uppercase">Alur Layanan Terpadu</span>
                    <h4 class="fw-bold mb-1">Sehat, selangkah lebih terarah.</h4>
                    <p class="text-muted small mb-0">Rangkaian langkah yang saling terhubung dalam satu ekosistem RuangMedika.</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="#artikel" class="text-decoration-none d-block h-100 p-3 rounded-4 bg-light border figma-card">
                        <span class="badge bg-primary rounded-pill mb-2">Langkah 01</span>
                        <h6 class="fw-bold text-dark">Cari Informasi</h6>
                        <p class="text-muted small mb-0">Pahami kondisi kesehatan lewat artikel terverifikasi.</p>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="dokter.php" class="text-decoration-none d-block h-100 p-3 rounded-4 bg-light border figma-card">
                        <span class="badge bg-primary rounded-pill mb-2">Langkah 02</span>
                        <h6 class="fw-bold text-dark">Konsultasi Dokter</h6>
                        <p class="text-muted small mb-0">Diskusi via Chat atau Video Call sesuai kebutuhanmu.</p>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="antrean.php" class="text-decoration-none d-block h-100 p-3 rounded-4 bg-light border figma-card">
                        <span class="badge bg-primary rounded-pill mb-2">Langkah 03</span>
                        <h6 class="fw-bold text-dark">Rujukan & Daftar RS</h6>
                        <p class="text-muted small mb-0">Butuh pemeriksaan langsung? Lanjut daftar poli RS mitra.</p>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="detail-antrean.php" class="text-decoration-none d-block h-100 p-3 rounded-4 bg-light border figma-card">
                        <span class="badge bg-primary rounded-pill mb-2">Langkah 04</span>
                        <h6 class="fw-bold text-dark">Pantau Antrean</h6>
                        <p class="text-muted small mb-0">Datang tepat waktu sesuai estimasi nomor antrean.</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- Daftar Dokter dari Database PostgreSQL -->
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Dokter yang tepat, untuk ceritamu</h5>
                    <span class="text-muted small">Terverifikasi STR & SIP resmi</span>
                </div>
                <a href="dokter.php" class="text-primary text-decoration-none fw-semibold small">Lihat Semua <i class="bi bi-chevron-right"></i></a>
            </div>

            <div class="row g-3">
                <?php if (!empty($doctors)): ?>
                    <?php foreach ($doctors as $doc): ?>
                        <?php
                        // Deteksi foto lokal dokter berdasarkan id_doctor
                        $id_doc = $doc['id_doctor'];
                        $foto_path = $default_avatar;
                        if (file_exists("assets/img/dokter-{$id_doc}.jpg")) {
                            $foto_path = "assets/img/dokter-{$id_doc}.jpg";
                        } elseif (file_exists("assets/img/dokter-{$id_doc}.png")) {
                            $foto_path = "assets/img/dokter-{$id_doc}.png";
                        } elseif (!empty($doc['foto']) && file_exists("assets/img/" . $doc['foto'])) {
                            $foto_path = "assets/img/" . $doc['foto'];
                        }
                        ?>
                        <div class="col-md-6 doctor-item">
                            <div class="figma-card p-4 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= $foto_path ?>" alt="<?= htmlspecialchars($doc['nama_dokter']) ?>" class="home-doctor-img">
                                    <div>
                                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($doc['nama_dokter']) ?></h6>
                                        <p class="text-muted small mb-1"><?= htmlspecialchars($doc['spesialisasi']) ?> • <?= $doc['pengalaman_tahun'] ?> Tahun</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning-subtle text-dark rounded-pill">★ <?= $doc['rating'] ?> (<?= $doc['jumlah_ulasan'] ?>)</span>
                                            <span class="badge bg-success-subtle text-success rounded-pill">Online</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted small d-block">Biaya Sesi</span>
                                    <span class="fw-bold text-primary fs-6 d-block mb-2">Rp <?= number_format($doc['tarif_konsultasi'], 0, ',', '.') ?></span>
                                    <a href="detail-dokter.php?id=<?= $doc['id_doctor'] ?>" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Profil</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="figma-card p-4 text-center text-muted">Data dokter belum tersedia di database.</div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Artikel Kesehatan -->
        <section id="artikel" class="mb-5">
            <h5 class="fw-bold mb-3">Baca hari ini, lebih sehat esok</h5>
            <div class="row g-3">
                <!-- Artikel 1 -->
                <div class="col-md-4 article-item">
                    <div class="figma-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary-subtle text-primary mb-2">Pencegahan</span>
                            <h6 class="fw-bold">Pentingnya Pemeriksaan Kesehatan Berkala</h6>
                            <p class="text-muted small mb-3">Deteksi dini membantu menjaga kualitas hidup dan mencegah risiko penyakit kronis sejak awal.</p>
                        </div>
                        <a href="artikel.php?id=1" class="btn btn-outline-primary btn-sm rounded-pill w-100 mt-2">Baca Artikel</a>
                    </div>
                </div>
                <!-- Artikel 2 -->
                <div class="col-md-4 article-item">
                    <div class="figma-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary-subtle text-primary mb-2">Gaya Hidup</span>
                            <h6 class="fw-bold">Tips Menjaga Pola Tidur yang Berkualitas</h6>
                            <p class="text-muted small mb-3">Tidur cukup membantu tubuh memulihkan energi dan menjaga daya tahan tubuh tetap optimal.</p>
                        </div>
                        <a href="artikel.php?id=2" class="btn btn-outline-primary btn-sm rounded-pill w-100 mt-2">Baca Artikel</a>
                    </div>
                </div>
                <!-- Artikel 3 -->
                <div class="col-md-4 article-item">
                    <div class="figma-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-primary-subtle text-primary mb-2">Keluarga</span>
                            <h6 class="fw-bold">Kebiasaan Sehat Bersama Keluarga di Rumah</h6>
                            <p class="text-muted small mb-3">Langkah sederhana mulai dari aktivitas fisik ringan hingga asupan gizi seimbang setiap hari.</p>
                        </div>
                        <a href="artikel.php?id=3" class="btn btn-outline-primary btn-sm rounded-pill w-100 mt-2">Baca Artikel</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top text-center">
        <p class="text-muted small mb-0">&copy; 2026 RuangMedika • Kelompok 5 Sistem Informasi Universitas Pamulang</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Live Search untuk Poli, Dokter, dan Artikel -->
    <script>
        const liveSearchInput = document.getElementById('liveSearchInput');
        if (liveSearchInput) {
            liveSearchInput.addEventListener('input', function(e) {
                const keyword = e.target.value.toLowerCase().trim();
                
                // Filter Poli Tujuan
                const polis = document.querySelectorAll('.poli-item');
                polis.forEach(poli => {
                    const text = poli.innerText.toLowerCase();
                    poli.style.display = (keyword === '' || text.includes(keyword)) ? '' : 'none';
                });

                // Filter Daftar Dokter
                const doctors = document.querySelectorAll('.doctor-item');
                doctors.forEach(doc => {
                    const text = doc.innerText.toLowerCase();
                    doc.style.display = (keyword === '' || text.includes(keyword)) ? '' : 'none';
                });

                // Filter Artikel Kesehatan
                const articles = document.querySelectorAll('.article-item');
                articles.forEach(art => {
                    const text = art.innerText.toLowerCase();
                    art.style.display = (keyword === '' || text.includes(keyword)) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>