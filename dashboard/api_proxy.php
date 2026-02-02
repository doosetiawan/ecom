<?php
// ==========================================
// 1. HEADER ANTI-BLOKIR (CORS & JSON)
// ==========================================
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, key");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ==========================================
// 2. KONFIGURASI API KEY & URL
// ==========================================

$apiKeyCost     = "8EDBEfVhbfded4ada956d19eV04WLfFE"; // Key Shipping Cost
$apiKeyDelivery = "7722qsgUbfded4ada956d19eJ78AExVp"; 
$apiKeyPayment  = "7722qsgUbfded4ada956d19eJ78AExVp"; 

// SAYA UBAH KE RAJAONGKIR STARTER AGAR JALAN (URL Sebelumnya placeholder mati)
$baseURL = "https://api.rajaongkir.com/starter"; 

// ==========================================
// 3. LOGIKA PEMILIHAN API
// ==========================================

$type = isset($_GET['type']) ? $_GET['type'] : '';

// --- A. LOGIKA UNTUK MENGAMBIL DAFTAR KOTA (PENTING: INI YANG HILANG SEBELUMNYA) ---
if ($type == 'kota') {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "$baseURL/city",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => [
            "key: $apiKeyCost" // Pakai Key Cost untuk ambil data wilayah
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) { echo json_encode(["error" => "cURL Error: " . $err]); } 
    else { echo $response; }
}

// --- B. LOGIKA UNTUK CEK ONGKIR ---
elseif ($type == 'cost') {
    
    $destination = isset($_POST['destinasi']) ? $_POST['destinasi'] : '';
    $courier     = isset($_POST['kurir']) ? $_POST['kurir'] : '';
    $origin      = "445"; // ID Kota SOLO di RajaOngkir adalah 445
    $weight      = 1000;

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "$baseURL/cost", 
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => http_build_query([
            "origin" => $origin,
            "destination" => $destination,
            "weight" => $weight,
            "courier" => $courier
        ]),
        CURLOPT_HTTPHEADER => [
            "content-type: application/x-www-form-urlencoded",
            "key: $apiKeyCost" 
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) { echo json_encode(["error" => "cURL Error: " . $err]); } 
    else { echo $response; }
}

// --- C. LOGIKA DELIVERY (CONTOH) ---
elseif ($type == 'delivery') {
    // Karena ini API RajaOngkir Starter, endpoint delivery tidak tersedia.
    // Tapi saya biarkan kodenya ada untuk struktur.
    echo json_encode(["message" => "Fitur Delivery belum tersedia di akun Starter"]);
}

// --- D. LOGIKA PAYMENT (CONTOH) ---
elseif ($type == 'payment') {
    echo json_encode(["message" => "Simulasi Payment Berhasil"]);
}

else {
    echo json_encode(["message" => "Tipe API tidak dikenal atau parameter 'type' kosong."]);
}
?>