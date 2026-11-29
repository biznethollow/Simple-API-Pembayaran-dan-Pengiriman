<?php
    require_once "../config/koneksi.php";
    header("Content-Type: application/json");
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $destination = $_POST["destination"] ?? "";
    $destinationName = trim($_POST["destination_name"] ?? "");
    $courier = $_POST["courier"] ?? "";
    $indexOngkir = $_POST["index_ongkir"] ?? "";
    if ($nama == "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            "status" => false,
            "pesan" => "Nama atau email tidak valid"
        ]);
        exit;
    }
    if (!isset($_SESSION["daftar_ongkir"]) ||
        $_SESSION["tujuan_ongkir"] != $destination ||
        $_SESSION["kurir_ongkir"] != $courier ||
        !is_numeric($indexOngkir)) {
        echo json_encode([
            "status" => false,
            "pesan" => "Silakan hitung ulang dan pilih ongkir"
        ]);
        exit;
    }
    $indexOngkir = (int) $indexOngkir;
    if (!isset($_SESSION["daftar_ongkir"][$indexOngkir])) {
        echo json_encode([
            "status" => false,
            "pesan" => "Pilihan ongkir tidak ditemukan"
        ]);
        exit;
    }
    $namaProduk = "Produk Contoh";
    $hargaProduk = 150000;
    $beratProduk = 1000;
    $pilihan = $_SESSION["daftar_ongkir"][$indexOngkir];
    $ongkir = (int) $pilihan["biaya"];
    $namaKurir = $pilihan["kurir"];
    $namaLayanan = $pilihan["layanan"];
    $total = $hargaProduk + $ongkir;
    $orderId = "ORDER-" . date("YmdHis") . "-" . rand(100, 999);
    $stmt = mysqli_prepare($koneksi, "INSERT INTO pesanan
        (order_id, nama, email, produk, harga_produk, berat, tujuan_id,
        tujuan_nama, kurir, layanan, ongkir, total, status_pembayaran)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    mysqli_stmt_bind_param(
        $stmt,
        "ssssiissssii",
        $orderId,
        $nama,
        $email,
        $namaProduk,
        $hargaProduk,
        $beratProduk,
        $destination,
        $destinationName,
        $namaKurir,
        $namaLayanan,
        $ongkir,
        $total
    );
    if (!mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => false,
            "pesan" => "Gagal menyimpan pesanan"
        ]);
        exit;
    }
    try {

        $params = [
            "transaction_details" => [
                "order_id" => $orderId,
                "gross_amount" => $total
            ],
            "callbacks" => [
                "finish" => BASE_URL . "/hasil-pembayaran.php",
                "unfinish" => BASE_URL . "/hasil-pembayaran.php",
                "error" => BASE_URL . "/hasil-pembayaran.php"
            ],
            "customer_details" => [
                "first_name" => $nama,
                "email" => $email
            ],
            "item_details" => [
                [
                    "id" => "PRODUK-001",
                    "price" => $hargaProduk,
                    "quantity" => 1,
                    "name" => $namaProduk
                ],
                [
                    "id" => "ONGKIR",
                    "price" => $ongkir,
                    "quantity" => 1,
                    "name" => "Ongkir " . $namaKurir . " " . $namaLayanan
                ]
            ]
        ];
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $update = mysqli_prepare($koneksi, "UPDATE pesanan SET snap_token = ? WHERE order_id = ?");
        mysqli_stmt_bind_param($update, "ss", $snapToken, $orderId);
        mysqli_stmt_execute($update);
        echo json_encode([
            "status" => true,
            "order_id" => $orderId,
            "snap_token" => $snapToken,
            "total" => $total
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "pesan" => "Gagal membuat pembayaran Midtrans"
        ]);
    }
?>
