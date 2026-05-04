<?php
// sapi_relay.php

// 1. KONFIGURASI DATABASE MYSQL (Sesuaikan dengan hostingmu)
$host = "localhost";
$user = "if0_41795289";
$pass = "k3l0mp0k4wkwkwk";
$db = "if0_41795289_XXX";

$conn = mysqli_connect($host, $user, $pass, $db);

// 2. KONFIGURASI FIREBASE (Hapus ?auth jika Rules sudah public)
$firebase_url = "https://smartsapi-default-rtdb.asia-southeast1.firebasedatabase.app/sapi_1.json";

// 3. TANGKAP DATA
$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

if ($data) {
    // A. SIMPAN KE MYSQL (Tabel data1 sesuai struktur Laravelmu)
    $stmt = $conn->prepare("INSERT INTO data1 (id_perangkat, suhu, suhu_lingkungan, acc_x, acc_y, acc_z, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $id_perangkat = $data['id_perangkat'] ?? 'SAPI_01';
    $stmt->bind_param("sddddd", $id_perangkat, $data['suhu'], $data['suhu_lingkungan'], $data['acc_x'], $data['acc_y'], $data['acc_z']);
    $stmt->execute();

    // B. RELAY KE FIREBASE (Menggunakan cURL)
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $firebase_url); // Coba tanpa auth dulu jika rules public
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    // PENTING: Bypass SSL agar tidak diblokir hosting
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $fb_response = curl_exec($ch);
    $curl_error = curl_error($ch);
    curl_close($ch);

    // C. RESPONSE BALIK KE ESP32 (Sekalian kirim info error biar ketauan di Serial Monitor)
    if ($curl_error) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "CURL Error: " . $curl_error]);
    } else {
        http_response_code(200);
        echo json_encode(["status" => "success", "fb_reply" => $fb_response]);
    }
}

mysqli_close($conn);
?>