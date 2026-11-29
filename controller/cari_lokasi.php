<?php
    require_once "../config/koneksi.php";
    header("Content-Type: application/json");
    $search = $_GET["search"] ?? "";
    if ($search == "") {
        echo json_encode([
            "status" => false,
            "pesan" => "Nama lokasi harus diisi"
        ]);
        exit;
    }
    $url = "https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search="
        . urlencode($search) . "&limit=10&offset=0";
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "key: " . RAJAONGKIR_API_KEY
        ],
        CURLOPT_TIMEOUT => 30
    ]);
    $response = curl_exec($curl);
    $error = curl_error($curl);
    $kode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    if ($error) {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "pesan" => "Gagal menghubungi RajaOngkir: " . $error
        ]);
        exit;
    }
    http_response_code($kode);
    echo $response;
?>
