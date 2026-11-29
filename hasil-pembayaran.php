<?php
    require_once "config/koneksi.php";
    $orderId = $_GET["order_id"] ?? "";
    if ($orderId == "") {
        die("Nomor pesanan tidak ditemukan");
    }
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pesanan WHERE order_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $orderId);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($hasil);
    if (!$pesanan) {
        die("Pesanan tidak ditemukan");
    }
    try {
        $transaksi = \Midtrans\Transaction::status($orderId);
        $status = $transaksi->transaction_status;
        if (
            $transaksi->order_id == $orderId &&
            (float) $transaksi->gross_amount == (float) $pesanan["total"]
        ) {
            if ($status == "settlement") {
                $statusPembayaran = "berhasil";
            } else if (
                $status == "capture" &&
                $transaksi->fraud_status == "accept"
            ) {
                $statusPembayaran = "berhasil";
            } else if ($status == "pending") {
                $statusPembayaran = "pending";
            } else if (
                $status == "deny" ||
                $status == "cancel" ||
                $status == "expire"
            ) {
                $statusPembayaran = "gagal";
            } else {
                $statusPembayaran = $pesanan["status_pembayaran"];
            }
            if ($pesanan["status_pembayaran"] != "berhasil") {
                $update = mysqli_prepare(
                    $koneksi,
                    "UPDATE pesanan SET status_pembayaran = ? WHERE order_id = ?"
                );
                mysqli_stmt_bind_param(
                    $update,
                    "ss",
                    $statusPembayaran,
                    $orderId
                );
                mysqli_stmt_execute($update);
            }
        }
    } catch (Exception $e) {
    }
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM pesanan WHERE order_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $orderId);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $pesanan = mysqli_fetch_assoc($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pembayaran</title>
</head>
<body>
    <h2>Hasil Pembayaran</h2>
    <p>Nomor pesanan:
        <?php echo htmlspecialchars($pesanan["order_id"]); ?>
    </p>
    <p>Nama:
        <?php echo htmlspecialchars($pesanan["nama"]); ?>
    </p>
    <p>Kurir:
        <?php echo htmlspecialchars($pesanan["kurir"]); ?>
    </p>
    <p>Layanan:
        <?php echo htmlspecialchars($pesanan["layanan"]); ?>
    </p>
    <p>Ongkir:
        Rp<?php echo number_format($pesanan["ongkir"], 0, ",", "."); ?>
    </p>
    <p>Total:
        Rp<?php echo number_format($pesanan["total"], 0, ",", "."); ?>
    </p>
    <h3>Status:
        <?php echo htmlspecialchars($pesanan["status_pembayaran"]); ?>
    </h3>
    <a href="index.php">Kembali ke toko</a>
</body>
</html>
