<?php
    require_once "../config/koneksi.php";
    header("Content-Type: application/json");
    $destination = $_POST["destination"] ?? "";
    $courier = $_POST["courier"] ?? "";
    $daftarKurir = ["jne", "jnt", "sicepat", "pos", "tiki", "anteraja"];
    if ($destination == "" || $courier == "") {
        echo json_encode([
            "status" => false,
            "pesan" => "Lokasi dan kurir harus dipilih"
        ]);
        exit;
    }
    if (!in_array($courier, $daftarKurir)) {
        echo json_encode([
            "status" => false,
            "pesan" => "Kurir tidak tersedia"
        ]);
        exit;
    }
    if (RAJAONGKIR_API_KEY == "ISI_API_KEY_RAJAONGKIR" ||
        RAJAONGKIR_ORIGIN_ID == "ISI_ID_LOKASI_TOKO") {
        echo json_encode([
            "status" => false,
            "pesan" => "Isi API Key dan ID lokasi toko di config/koneksi.php"
        ]);
        exit;
    }
    $berat = 1000;
    $url = "https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost";
    $data = [
        "origin" => RAJAONGKIR_ORIGIN_ID,
        "destination" => $destination,
        "weight" => $berat,
        "courier" => $courier,
        "price" => "lowest"
    ];
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => [
            "key: " . RAJAONGKIR_API_KEY,
            "Content-Type: application/x-www-form-urlencoded"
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
    $hasil = json_decode($response, true);
    if ($kode != 200 || !isset($hasil["data"]) || !is_array($hasil["data"])) {
        http_response_code($kode);
        echo json_encode([
            "status" => false,
            "pesan" => $hasil["meta"]["message"] ?? "Gagal menghitung ongkir",
            "jawaban_api" => $hasil
        ]);
        exit;
    }
    $daftarOngkir = [];
    foreach ($hasil["data"] as $baris) {
        $biaya = $baris["cost"] ?? $baris["cost_value"] ?? 0;
        if (is_array($biaya)) {
            $biaya = $biaya["value"] ?? 0;
        }
        $daftarOngkir[] = [
            "kurir" => $baris["name"] ?? strtoupper($courier),
            "kode_kurir" => $baris["code"] ?? $courier,
            "layanan" => $baris["service"] ?? "Layanan",
            "deskripsi" => $baris["description"] ?? "",
            "biaya" => (int) $biaya,
            "estimasi" => $baris["etd"] ?? "-"
        ];
    }
    $_SESSION["daftar_ongkir"] = $daftarOngkir;
    $_SESSION["tujuan_ongkir"] = $destination;
    $_SESSION["kurir_ongkir"] = $courier;
    echo json_encode([
        "status" => true,
        "data" => $daftarOngkir
    ]);
?>
