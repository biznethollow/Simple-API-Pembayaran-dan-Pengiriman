<?php
    session_start();
    $host = "localhost";
    $user = "root";
    $password = "root";
    $database = "toko_online";
    $koneksi = mysqli_connect($host, $user, $password, $database);
    if (!$koneksi) {
        die("Koneksi database gagal: " . mysqli_connect_error());
    }
    define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-J~wsiZg5FNny.EdRo9s5jDnP');
    define('MIDTRANS_CLIENT_KEY', 'Mid-client-tPgKf-tXP3UIH26g');
    define('RAJAONGKIR_API_KEY', 'faamGzbAff4985c680162437eepvsAUh');
    define('RAJAONGKIR_ORIGIN_ID', '70284');
    define("BASE_URL", "http://localhost/API");
    require_once __DIR__ . "/../vendor/autoload.php";
    \Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;
?>
