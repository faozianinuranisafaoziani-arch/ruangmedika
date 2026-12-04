<?php
session_start();
include 'includes/db.php';

// Pastikan user sudah login dan memiliki id_user di session
if (!isset($_SESSION['user_name']) || !isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$current_user = $_SESSION['user_name'];
$id_user_login = intval($_SESSION['id_user']);
$success_msg = '';

// Ambil nilai poli dari URL jika ada (contoh: antrean.php?poli=Poli+Anak)
$selected_poli = $_GET['poli'] ?? 'Poli Umum';

// 1. Proses Hapus Satu Antrean (Hanya milik user yang sedang login)
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    try {
        $stmtDel = $pdo->prepare("DELETE FROM hospital_queues WHERE id_queue = ? AND id_user = ?");
        $stmtDel->execute([$id_hapus, $id_user_login]);
        $success_msg = "Antrean berhasil dihapus dari sistem.";
    } catch (Exception $e) {
        $success_msg = "Gagal menghapus antrean: " . $e->getMessage();
    }
}

// 2. Proses Edit Nama Pasien (Hanya milik user yang sedang login)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_antrean'])) {
    $id_edit = intval($_POST['id_queue'] ?? 0);
    $nama_baru = trim($_POST['nama_pasien_baru'] ?? '');

    if ($id_edit > 0 && !empty($nama_baru)) {
        try {
            $stmtEdit = $pdo->prepare("UPDATE hospital_queues SET nama_pasien = ? WHERE id_queue = ? AND id_user = ?");
            $stmtEdit->execute([$nama_baru, $id_edit, $id_user_login]);
            $success_msg = "Nama pasien berhasil diperbarui menjadi <strong>" . htmlspecialchars($nama_baru) . "</strong>!";
        } catch (Exception $e) {
            $success_msg = "Gagal memperbarui nama: " . $e->getMessage();
        }
    }
}

// 3. Proses Simpan Antrean Baru (Menyertakan id_user)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_antrean'])) {
    $nama_pasien = trim($_POST['nama_pasien'] ?? '');
    $nama_rs = trim($_POST['nama_rs'] ?? '');
    $poli_tujuan = trim($_POST['poli_tujuan'] ?? '');
    $tanggal_kunjungan = date('Y-m-d');

    if (!empty($nama_pasien) && !empty($nama_rs) && !empty($poli_tujuan)) {
        try {
            // Generate nomor antrean acak
            $nomor_antrean = 'A-' . str_pad(rand(1, 99), 3, '0', STR_PAD_LEFT);
            $estimasi = rand(15, 45);

            // Menyimpan data lengkap beserta id_user ke database
            $stmt = $pdo->prepare("INSERT INTO hospital_queues (id_user, nama_pasien, nama_rs, poli_tujuan, nomor_antrean, estimasi_tunggu_menit, tanggal_kunjungan) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_user_login, $nama_pasien, $nama_rs, $poli_tujuan, $nomor_antrean, $estimasi, $tanggal_kunjungan]);

            $success_msg = "Berhasil mengambil nomor antrean: <strong>{$nomor_antrean}</strong> untuk pasien <strong>" . htmlspecialchars($nama_pasien) . "</strong>!";
        } catch (Exception $e) {
            $success_msg = "Gagal mengambil antrean: " . $e->getMessage();
        }
    } else {
        $success_msg = "Harap isi semua kolom dengan benar!";
    }
}

// Ambil daftar antrean HANYA milik user yang sedang login
try {
    $stmt = $pdo->prepare("SELECT * FROM hospital_queues WHERE id_user = ? ORDER BY id_queue DESC");
    $stmt->execute([$id_user_login]);
    $allQueues = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $allQueues = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Saya - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .navbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; }
        .navbar-brand { font-weight: 700; color: #0284c7 !important; letter-spacing: -0.5px; }
        .figma-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 35px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .form-control, .form-select { border-radius: 12px; padding: 12px 16px; border: 1px solid #cbd5e1; }
        .form-control:focus, .form-select:focus { border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
        .queue-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; transition: all 0.2s ease; }
        .queue-item:hover { border-color: #0284c7; box-shadow: 0 6px 16px rgba(2, 132, 199, 0.06); }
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

    <!-- Main Container -->
    <main class="container my-5" style="max-width: 750px;">
        
        <div class="text-center mb-4">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">Pusat Antrean RS Mitra</span>
            <h3 class="fw-bold text-dark">Status & Pendaftaran Antrean Berobat</h3>
            <p class="text-muted small">Kelola dan pantau nomor antrean poliklinik rumah sakit secara real-time.</p>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success rounded-4 p-3 mb-4 small shadow-sm d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check-circle-fill me-2"></i> <?= $success_msg ?></span>
                <a href="antrean.php" class="btn-close btn-sm"></a>
            </div>
        <?php endif; ?>

        <!-- Form Pendaftaran Antrean Baru -->
        <div class="figma-card mb-5">
            <h5 class="fw-bold mb-3"><i class="bi bi-hospital text-primary me-2"></i>Daftar Antrean Poliklinik Baru</h5>
            <form method="POST" action="">
                <input type="hidden" name="tambah_antrean" value="1">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap Pasien</label>
                    <input type="text" name="nama_pasien" class="form-control" placeholder="Masukkan nama pasien (contoh: Ega / Ririn)" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih Rumah Sakit Mitra</label>
                    <select name="nama_rs" class="form-select" required>
                        <option value="RSUD Tigaraksa">RSUD Tigaraksa</option>
                        <option value="RS Hermina Tangerang">RS Hermina Tangerang</option>
                        <option value="RS Siloam Lippo Village">RS Siloam Lippo Village</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Pilih Poli Tujuan</label>
                    <select name="poli_tujuan" class="form-select" required>
                        <option value="Poli Umum" <?= ($selected_poli == 'Poli Umum') ? 'selected' : '' ?>>Poli Umum</option>
                        <option value="Poli Anak" <?= ($selected_poli == 'Poli Anak') ? 'selected' : '' ?>>Poli Anak</option>
                        <option value="Poli Gigi" <?= ($selected_poli == 'Poli Gigi') ? 'selected' : '' ?>>Poli Gigi</option>
                        <option value="Poli Penyakit Dalam" <?= ($selected_poli == 'Poli Penyakit Dalam') ? 'selected' : '' ?>>Poli Penyakit Dalam</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-semibold shadow-sm">
                    Ambil Nomor Antrean Sekarang
                </button>
            </form>
        </div>

        <!-- Daftar Riwayat Antrean Milik User -->
        <div class="figma-card">
            <div class="mb-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-ticket-perforated text-primary me-2"></i>Daftar Antrean Terdaftar</h5>
            </div>

            <?php if (!empty($allQueues)): ?>
                <div class="row g-3">
                    <?php foreach ($allQueues as $q): ?>
                        <div class="col-12">
                            <div class="queue-item p-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary mb-1"><?= htmlspecialchars($q['nama_rs']) ?> • <?= htmlspecialchars($q['poli_tujuan']) ?></span>
                                    <h4 class="fw-bold text-dark mb-1">Pasien: <?= htmlspecialchars($q['nama_pasien'] ?? 'Umum') ?></h4>
                                    <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i> Tanggal: <?= htmlspecialchars($q['tanggal_kunjungan'] ?? 'Hari Ini') ?></span>
                                </div>
                                <div class="text-end d-flex flex-column align-items-end gap-2">
                                    <div>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 mb-1">No: <strong><?= htmlspecialchars($q['nomor_antrean']) ?></strong></span>
                                        <span class="text-muted d-block" style="font-size: 11px;">Estimasi ~<?= $q['estimasi_tunggu_menit'] ?? 20 ?> Menit</span>
                                    </div>
                                    
                                    <!-- Tombol Edit & Hapus -->
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $q['id_queue'] ?>">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                        <a href="antrean.php?hapus=<?= $q['id_queue'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1" onclick="return confirm('Yakin ingin menghapus antrean atas nama <?= htmlspecialchars($q['nama_pasien']) ?> ini?')">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Pop-up Edit Nama Pasien -->
                        <div class="modal fade" id="editModal<?= $q['id_queue'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title fw-bold">Edit Nama Pasien</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="">
                                        <div class="modal-body">
                                            <input type="hidden" name="edit_antrean" value="1">
                                            <input type="hidden" name="id_queue" value="<?= $q['id_queue'] ?>">
                                            <div class="mb-3">
                                                <label class="form-label small text-muted">Nomor Antrean: <strong><?= htmlspecialchars($q['nomor_antrean']) ?></strong> (<?= htmlspecialchars($q['poli_tujuan']) ?>)</label>
                                                <input type="text" name="nama_pasien_baru" class="form-control" value="<?= htmlspecialchars($q['nama_pasien'] ?? '') ?>" required autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <p class="small mb-0">Belum ada antrean yang terdaftar untuk akun Anda.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>