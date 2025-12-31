<?php
// 1. Set header CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
header('Access-Control-Allow-Methods: POST, GET, OPTIONS'); // PASTIKAN OPTIONS ADA DI SINI
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request (PENTING untuk 405)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit(); // Keluar setelah merespons OPTIONS
}

// 2. Tentukan API Endpoint yang dituju
$api_url = 'https://api.bet4wins.org';

// 3. Ambil data JSON mentah dari permintaan frontend
$request_body = file_get_contents('php://input');

// 4. Siapkan cURL untuk meneruskan permintaan ke API eksternal
$ch = curl_init($api_url);

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, $request_body);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($request_body)
));

// 5. Eksekusi permintaan dan dapatkan respons
$response = curl_exec($ch);

// 6. Cek error cURL (opsional, untuk debugging)
if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL Error: ' . curl_error($ch)]);
} else {
    // 7. Kirimkan kembali respons API ke frontend web Anda
    echo $response;
}

curl_close($ch);
?>