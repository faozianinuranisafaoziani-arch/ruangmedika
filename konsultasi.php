<?php
include 'includes/db.php';
$id = $_GET['id'] ?? 1;
try {
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id_doctor = ?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $doc = null;
}
$nama_dokter = $doc['nama_dokter'] ?? 'dr. Alya Putri';
$spesialisasi = $doc['spesialisasi'] ?? 'Dokter Umum';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Konsultasi - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f8fc; color: #1e293b; }
        .chat-container { max-width: 750px; margin: 40px auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .chat-box { height: 340px; overflow-y: auto; background: #f8fafc; border-radius: 12px; padding: 15px; border: 1px solid #e2e8f0; }
        .message-bubble { max-width: 75%; padding: 10px 14px; border-radius: 14px; margin-bottom: 10px; font-size: 0.9rem; }
        .user-msg { background: #0284c7; color: white; margin-left: auto; border-bottom-right-radius: 2px; }
        .doctor-msg { background: #e2e8f0; color: #1e293b; margin-right: auto; border-bottom-left-radius: 2px; }
    </style>
</head>
<body>

    <div class="container">
        <div class="chat-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="detail-dokter.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Keluar Konsultasi
                </a>
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill"><i class="bi bi-shield-check me-1"></i> Terhubung Aman (SSL)</span>
            </div>

            <h4 class="fw-bold text-primary mb-1">Simulasi Konsultasi Daring</h4>
            <p class="text-muted small mb-3">Sedang terhubung dengan: <strong class="text-dark"><?= htmlspecialchars($nama_dokter) ?></strong> (<?= htmlspecialchars($spesialisasi) ?>)</p>
            <hr>

            <!-- Ruang Pesan Chat -->
            <div class="chat-box mb-3 d-flex flex-column" id="chatBox">
                <div class="message-bubble doctor-msg">
                    Halo, saya <strong><?= htmlspecialchars($nama_dokter) ?></strong>. Ada keluhan kesehatan apa yang bisa saya bantu hari ini?
                </div>
            </div>

            <!-- Form Input Pesan -->
            <div class="input-group">
                <input type="text" id="messageInput" class="form-control rounded-pill-start py-2 px-3" placeholder="Ketik pesan keluhan kesehatan Anda..." autocomplete="off">
                <button class="btn btn-primary rounded-pill px-4" type="button" id="sendBtn">
                    <i class="bi bi-send-fill me-1"></i> Kirim Pesan
                </button>
            </div>
        </div>
    </div>

    <!-- Skrip Balasan Otomatis Beragam -->
    <script>
        const chatBox = document.getElementById('chatBox');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const doctorName = "<?= htmlspecialchars($nama_dokter) ?>";

        function appendMessage(text, sender) {
            const div = document.createElement('div');
            div.className = `message-bubble ${sender === 'user' ? 'user-msg' : 'doctor-msg'}`;
            div.innerHTML = text;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Variasi jawaban dokter berdasarkan kata kunci
        function getSmartDoctorReply(userText) {
            const lower = userText.toLowerCase();

            if (lower.includes('hallo') || lower.includes('halo') || lower.includes('pagi') || lower.includes('siang')) {
                return `Halo juga! Senang bisa terhubung dengan Anda. Silakan ceritakan detail keluhan atau pertanyaan kesehatan yang ingin dikonsultasikan.`;
            } else if (lower.includes('iya') || lower.includes('ya') || lower.includes('oke')) {
                return `Baiklah. Agar saya bisa memberikan saran medis yang lebih akurat, berapa lama gejala tersebut sudah Anda rasakan?`;
            } else if (lower.includes('gigi') || lower.includes('sakit gigi') || lower.includes('gusi')) {
                return `Untuk keluhan gigi atau gusi, hindari makanan yang terlalu panas atau dingin untuk sementara waktu. Apakah ada bagian gusi yang bengkak?`;
            } else if (lower.includes('pusing') || lower.includes('kepala')) {
                return `Keluhan pusing bisa disebabkan oleh kelelahan atau kurang cairan. Coba istirahat sejenak dan minum air putih hangat ya.`;
            } else if (lower.includes('terima kasih') || lower.includes('makasih')) {
                return `Sama-sama! Semoga lekas membaik. Jika butuh rujukan berobat ke RS, silakan gunakan menu Pendaftaran RS di halaman utama RuangMedika.`;
            } else {
                return `Keluhan "${userText}" sudah saya catat dengan baik. Apakah ada gejala lain yang menyertai kondisi ini?`;
            }
        }

        function handleSend() {
            const text = messageInput.value.trim();
            if (text === "") return;

            appendMessage(text, 'user');
            messageInput.value = "";

            setTimeout(() => {
                const reply = getSmartDoctorReply(text);
                appendMessage(reply, 'doctor');
            }, 1000);
        }

        sendBtn.addEventListener('click', handleSend);
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSend();
            }
        });
    </script>
</body>
</html>