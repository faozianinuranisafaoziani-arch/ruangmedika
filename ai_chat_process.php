<?php
header('Content-Type: application/json');
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_name'])) {
    echo json_encode(['reply' => 'Sesi Anda telah habis. Silakan login kembali.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userMessage = trim($data['message'] ?? '');
$doctorName = trim($data['doctor_name'] ?? 'dr. Alya Putri');
$specialty = trim($data['specialty'] ?? 'Dokter Umum');

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Pesan tidak boleh kosong.']);
    exit;
}

// Ambil API Key dari Environment Variable Railway (atau masukkan string API key langsung untuk uji coba)
$apiKey = getenv('GEMINI_API_KEY') ?: 'MASUKKAN_API_KEY_GEMINI_ANDA_DISINI';

if (empty($apiKey)) {
    echo json_encode(['reply' => 'Maaf, konfigurasi API AI belum diatur oleh administrator.']);
    exit;
}

// Gunakan model gemini-1.5-flash yang cepat dan efisien untuk chat
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

$prompt = "Kamu adalah {$doctorName}, seorang {$specialty} yang profesional, ramah, empatik, dan komunikatif di aplikasi RuangMedika. " .
          "Jawablah keluhan pasien berikut dengan bahasa Indonesia yang santun, berikan saran kesehatan awal yang aman, dan tanyakan detail gejalanya jika diperlukan. " .
          "Jawab secara natural seperti dokter sungguhan (panjang jawaban 2-3 kalimat saja, jangan terlalu panjang).\n\nPasien: " . $userMessage;

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saat ini koneksi ke sistem medis sedang sibuk. Silakan coba beberapa saat lagi.';

echo json_encode(['reply' => trim($aiReply)]);
?>