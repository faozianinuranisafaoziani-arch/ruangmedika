<?php
session_start();
include 'includes/db.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit;
}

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
        .typing-indicator span { height: 8px; width: 8px; float: left; margin: 0 2px; background-color: #94a3b8; border-radius: 50%; display: inline-block; animation: bounce 1.3s infinite ease-in-out; }
        .typing-indicator span:nth-child(2) { animation-delay: -1.1s; }
        .typing-indicator span:nth-child(3) { animation-delay: -0.9s; }
        @keyframes bounce { 0%, 60%, 100% { transform: translateY(0); } 30% { transform: translateY(-6px); } }
    </style>
</head>
<body>

    <div class="container">
        <div class="chat-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="detail-dokter.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Keluar Konsultasi
                </a>
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill"><i class="bi bi-shield-check me-1"></i> Terhubung Aman (SSL) • AI Powered</span>
            </div>

            <h4 class="fw-bold text-primary mb-1">Simulasi Konsultasi Daring</h4>
            <p class="text-muted small mb-3">Sedang terhubung dengan: <strong class="text-dark" id="doctorNameDisplay"><?= htmlspecialchars($nama_dokter) ?></strong> (<span id="doctorSpecialtyDisplay"><?= htmlspecialchars($spesialisasi) ?></span>)</p>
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

    <!-- Skrip Integrasi AI (Gemini API) -->
    <script>
        const chatBox = document.getElementById('chatBox');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const doctorName = document.getElementById('doctorNameDisplay').innerText;
        const specialty = document.getElementById('doctorSpecialtyDisplay').innerText;

        function appendMessage(text, sender) {
            const div = document.createElement('div');
            div.className = `message-bubble ${sender === 'user' ? 'user-msg' : 'doctor-msg'}`;
            div.innerHTML = text;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Fungsi menampilkan animasi mengetik (typing indicator)
        function showTypingIndicator() {
            const div = document.createElement('div');
            div.className = 'message-bubble doctor-msg typing-container';
            div.id = 'typingIndicator';
            div.innerHTML = `<div class="typing-indicator"><span></span><span></span><span></span></div>`;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function removeTypingIndicator() {
            const indicator = document.getElementById('typingIndicator');
            if (indicator) indicator.remove();
        }

        async function handleSend() {
            const text = messageInput.value.trim();
            if (text === "") return;

            appendMessage(text, 'user');
            messageInput.value = "";
            messageInput.disabled = true;
            sendBtn.disabled = true;

            showTypingIndicator();

            try {
                const response = await fetch('ai_chat_process.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        message: text,
                        doctor_name: doctorName,
                        specialty: specialty
                    })
                });

                const data = await response.json();
                removeTypingIndicator();
                appendMessage(data.reply, 'doctor');
            } catch (error) {
                removeTypingIndicator();
                appendMessage("Maaf, terjadi gangguan jaringan saat menghubungi dokter.", 'doctor');
            } finally {
                messageInput.disabled = false;
                sendBtn.disabled = false;
                messageInput.focus();
            }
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