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
    <title>Video Call - RuangMedika</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: white; height: 100vh; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; }
        .video-container { flex: 1; position: relative; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .main-video { width: 100%; max-width: 900px; height: 70vh; background: #1e293b; border-radius: 24px; display: flex; justify-content: center; align-items: center; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .main-video img { width: 100%; height: 100%; object-fit: cover; opacity: 0.85; }
        .doctor-info-overlay { position: absolute; top: 20px; left: 20px; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); padding: 8px 16px; border-radius: 50px; font-size: 0.85rem; display: flex; align-items: center; gap: 8px; z-index: 2; }
        .self-video { position: absolute; bottom: 20px; right: 20px; width: 160px; height: 120px; background: #000; border-radius: 14px; border: 2px solid white; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.4); z-index: 3; }
        .self-video video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        .control-panel { background: #1e293b; padding: 20px; display: flex; justify-content: center; align-items: center; gap: 20px; border-top: 1px solid #334155; }
        .control-btn { width: 50px; height: 50px; border-radius: 50%; border: none; display: flex; justify-content: center; align-items: center; font-size: 1.2rem; color: white; transition: 0.2s; cursor: pointer; }
        .btn-mute { background: #475569; }
        .btn-mute.active { background: #dc2626; }
        .btn-cam { background: #475569; }
        .btn-cam.active { background: #dc2626; }
        .btn-end { background: #dc2626; width: 60px; height: 60px; font-size: 1.4rem; }
        .btn-end:hover { background: #b91c1c; }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-dark bg-opacity-50 border-bottom border-secondary border-opacity-25">
        <div class="d-flex align-items-center gap-2">
            <span class="bg-primary text-white rounded-3 px-2 py-1 fw-bold small">+</span>
            <span class="fw-bold">RuangMedika Teleconsultation</span>
        </div>
        <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="bi bi-record-fill me-1 text-white"></i> Sedang Berlangsung</span>
    </div>

    <div class="video-container">
        <div class="main-video">
            <img id="doctorImg" src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1000&q=80" alt="Video Dokter">
            
            <div class="doctor-info-overlay">
                <span class="badge bg-success rounded-circle p-1"></span>
                <span><strong><?= htmlspecialchars($nama_dokter) ?></strong> (<?= htmlspecialchars($spesialisasi) ?>)</span>
            </div>

            <div class="self-video">
                <video id="webcam" autoplay playsinline muted></video>
            </div>
        </div>
    </div>

    <div class="control-panel">
        <button class="control-btn btn-mute" id="muteBtn" title="Matikan Suara">
            <i class="bi bi-mic-fill" id="micIcon"></i>
        </button>
        <button class="control-btn btn-cam" id="camBtn" title="Matikan Kamera">
            <i class="bi bi-camera-video-fill" id="camIcon"></i>
        </button>
        <a href="detail-dokter.php?id=<?= $id ?>" class="control-btn btn-end" title="Akhiri Panggilan">
            <i class="bi bi-telephone-fill" style="transform: rotate(135deg);"></i>
        </a>
    </div>

    <script>
        const videoElement = document.getElementById('webcam');
        const muteBtn = document.getElementById('muteBtn');
        const micIcon = document.getElementById('micIcon');
        const camBtn = document.getElementById('camBtn');
        const camIcon = document.getElementById('camIcon');

        let mediaStream = null;
        let isMuted = false;
        let isCamOff = false;

        async function startCamera() {
            try {
                mediaStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                videoElement.srcObject = mediaStream;
            } catch (err) {
                console.log("Kamera tidak diizinkan: ", err);
            }
        }
        startCamera();

        muteBtn.addEventListener('click', () => {
            if (!mediaStream) return;
            isMuted = !isMuted;
            mediaStream.getAudioTracks().forEach(track => { track.enabled = !isMuted; });
            muteBtn.classList.toggle('active', isMuted);
            micIcon.className = isMuted ? 'bi bi-mic-mute-fill' : 'bi bi-mic-fill';
        });

        camBtn.addEventListener('click', () => {
            if (!mediaStream) return;
            isCamOff = !isCamOff;
            mediaStream.getVideoTracks().forEach(track => { track.enabled = !isCamOff; });
            camBtn.classList.toggle('active', isCamOff);
            camIcon.className = isCamOff ? 'bi bi-camera-video-off-fill' : 'bi bi-camera-video-fill';
        });
    </script>
</body>
</html>