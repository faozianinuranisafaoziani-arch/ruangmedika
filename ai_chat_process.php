<?php
header('Content-Type: application/json');
session_start();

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

// Ambil API Key dari Environment Variable Railway
$apiKey = getenv('GEMINI_API_KEY');

if (empty($apiKey)) {
    echo json_encode(['reply' => 'Konfigurasi GEMINI_API_KEY di Railway belum diisi. Silakan tambahkan di tab Variables Railway.']);
    exit;
}

// Gunakan endpoint v1 dengan model gemini-1.5-flash
$url = "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

$systemInstruction = "Kamu adalah {$doctorName}, seorang {$specialty} yang ramah, empatik, dan profesional di aplikasi RuangMedika. Jawablah keluhan kesehatan pasien dengan bahasa Indonesia yang santun, berikan edukasi awal atau saran kesehatan, dan ajukan pertanyaan penunjang jika perlu. Jawab singkat (2-3 kalimat).";

$payload = [
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                ["text" => $systemInstruction . "\n\nPasien: " . $userMessage]
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Menghindari isu sertifikat SSL lokal/server
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(['reply' => 'Gagal terhubung ke server AI: ' . $err]);
    exit;
}

$result = json_decode($response, true);
$aiReply = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

if (empty($aiReply)) {
    // Tampilkan pesan error dari API jika ada untuk debugging
    $errorMsg = $result['error']['message'] ?? 'Respons AI kosong atau API Key tidak valid.';
    echo json_encode(['reply' => 'Maaf, terjadi kendala pada sistem medis: ' . $errorMsg]);
    exit;
}

echo json_encode(['reply' => trim($aiReply)]);
?>