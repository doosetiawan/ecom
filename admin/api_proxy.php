<?php
// ==========================================
// 1. HEADER ANTI-BLOKIR (CORS & JSON)
// ==========================================
// Mengizinkan akses dari mana saja (termasuk localhost port beda)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, key");
header("Content-Type: application/json; charset=UTF-8");

// PENTING: Menangani Request "Preflight" (OPTIONS)
// Browser mengirim ini dulu sebelum POST. Jika tidak dijawab 200 OK, browser akan memblokir.
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ==========================================
// 2. KONFIGURASI API KEY
// ==========================================

$apiKeyCost     = "8EDBEfVhbfded4ada956d19eV04WLfFE"; 
$apiKeyDelivery = "7722qsgUbfded4ada956d19eJ78AExVp"; 
$apiKeyPayment  = "7722qsgUbfded4ada956d19eJ78AExVp"; 

// ⚠️ GANTI INI DENGAN URL ASLI PROVIDER (Misal: https://api.rajaongkir.com/starter)
// Jika URL ini salah/dummy, cURL akan error "Could not resolve host"
$baseURL = "https://api.provider-logistik-anda.com/v1"; 

// ==========================================
// 3. LOGIKA PEMILIHAN API
// ==========================================

$type = isset($_GET['type']) ? $_GET['type'] : '';

// --- A. LOGIKA UNTUK CEK ONGKIR ---
if ($type == 'cost') {
    
    // Validasi input agar tidak error "Undefined index"
    $destination = isset($_POST['destinasi']) ? $_POST['destinasi'] : '';
    $courier     = isset($_POST['kurir']) ? $_POST['kurir'] : '';
    $origin      = "SOLO"; 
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
        // SETTING WAJIB UNTUK LOCALHOST (XAMPP)
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) { echo json_encode(["error" => "cURL Error: " . $err]); } 
    else { echo $response; }
}

// --- B. LOGIKA DELIVERY ---
elseif ($type == 'delivery') {
    
    $orderID = isset($_POST['order_id']) ? $_POST['order_id'] : '';

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "$baseURL/delivery/create", 
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => http_build_query([
            "order_id" => $orderID
        ]),
        CURLOPT_HTTPHEADER => [
            "content-type: application/x-www-form-urlencoded",
            "key: $apiKeyDelivery"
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

// --- C. LOGIKA PAYMENT ---
elseif ($type == 'payment') {
    
    $amount = isset($_POST['amount']) ? $_POST['amount'] : 0;
    
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "$baseURL/payment/charge",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => http_build_query([
            "amount" => $amount,
            "currency" => "IDR"
        ]),
        CURLOPT_HTTPHEADER => [
            "content-type: application/x-www-form-urlencoded",
            "key: $apiKeyPayment"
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

else {
    echo json_encode(["message" => "Tipe API tidak dikenal atau parameter 'type' kosong."]);
}
?>