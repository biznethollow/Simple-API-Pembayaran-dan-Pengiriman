<?php
    require_once "../config/koneksi.php";
    try {
        $notifikasi = new \Midtrans\Notification();
        $orderId = $notifikasi->order_id;
        $status = $notifikasi->transaction_status;
        $fraud = $notifikasi->fraud_status ?? "";
        if ($status == "settlement") {
            $statusPembayaran = "berhasil";
        } else if ($status == "capture" && $fraud == "accept") {
            $statusPembayaran = "berhasil";
        } else if ($status == "pending") {
            $statusPembayaran = "pending";
        } else if ($status == "deny" || $status == "cancel" || $status == "expire") {
            $statusPembayaran = "gagal";
        } else {
            $statusPembayaran = "pending";
        }
        $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status_pembayaran = ? WHERE order_id = ?");
        mysqli_stmt_bind_param($stmt, "ss", $statusPembayaran, $orderId);
        mysqli_stmt_execute($stmt);
        http_response_code(200);
        echo "Notifikasi diterima";
    } catch (Exception $e) {
        http_response_code(500);
        echo "Notifikasi gagal diproses";
    }
?>
