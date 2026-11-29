<?php
    require_once "config/koneksi.php";
    $namaProduk = "Produk Contoh";
    $hargaProduk = 150000;
    $beratProduk = 1000;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Toko Online</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo MIDTRANS_CLIENT_KEY; ?>">
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 15px;
            background: #f5f5f5;
        }
        .kotak {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            margin-bottom: 12px;
            box-sizing: border-box;
        }
        button {
            cursor: pointer;
            background: #1769aa;
            color: white;
            border: 0;
            border-radius: 5px;
        }
        .pilihan {
            border: 1px solid #ddd;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
        }
        #pesan {
            color: #b00020;
        }
    </style>
</head>
<body>
    <h2>Checkout Produk</h2>
    <div class="kotak">
        <h3>Produk</h3>
        <p><?php echo htmlspecialchars($namaProduk); ?></p>
        <p>Harga: Rp<?php echo number_format($hargaProduk, 0, ',', '.'); ?></p>
        <p>Berat: <?php echo $beratProduk; ?> gram</p>
    </div>
    <div class="kotak">
        <h3>Data Pembeli</h3>
        <label>Nama</label>
        <input type="text" id="nama" placeholder="Masukkan nama">
        <label>Email</label>
        <input type="email" id="email" placeholder="Masukkan email">
    </div>
    <div class="kotak">
        <h3>Alamat Pengiriman</h3>
        <label>Cari kecamatan / kota / kelurahan</label>
        <input type="text" id="cari_lokasi" placeholder="Contoh: Sukolilo">
        <button type="button" onclick="cariLokasi()">Cari Lokasi</button>
        <label>Pilih lokasi tujuan</label>
        <select id="tujuan">
            <option value="">Pilih lokasi terlebih dahulu</option>
        </select>
        <label>Pilih kurir</label>
        <select id="kurir">
            <option value="jne">JNE</option>
            <option value="jnt">J&T</option>
            <option value="sicepat">SiCepat</option>
            <option value="pos">POS Indonesia</option>
            <option value="tiki">TIKI</option>
            <option value="anteraja">AnterAja</option>
        </select>
        <button type="button" onclick="hitungOngkir()">Hitung Ongkir dari RajaOngkir</button>
        <div id="hasil_ongkir"></div>
    </div>
    <div class="kotak">
        <h3>Ringkasan Pembayaran</h3>
        <p>Harga produk: Rp<?php echo number_format($hargaProduk, 0, ',', '.'); ?></p>
        <p id="teks_ongkir">Ongkir: Belum dihitung</p>
        <h3 id="teks_total">Total: Belum dihitung</h3>
        <button type="button" onclick="bayar()">Lanjut ke Pembayaran Midtrans</button>
        <p id="pesan"></p>
    </div>
<script>
    let daftarOngkir = [];
    let ongkirDipilih = null;
    function cariLokasi() {
        let kata = document.getElementById("cari_lokasi").value;
        if (kata == "") {
            alert("Masukkan nama lokasi terlebih dahulu");
            return;
        }
        fetch("controller/cari_lokasi.php?search=" + encodeURIComponent(kata))
        .then(response => response.json())
        .then(data => {
            let tujuan = document.getElementById("tujuan");
            tujuan.innerHTML = '<option value="">Pilih lokasi</option>';
            if (!data.data || data.data.length == 0) {
                alert("Lokasi tidak ditemukan");
                return;
            }
            data.data.forEach(function(lokasi) {
                let pilihan = document.createElement("option");
                pilihan.value = lokasi.id;
                pilihan.textContent = lokasi.label;
                tujuan.appendChild(pilihan);
            });
        })
        .catch(error => {
            alert("Gagal mencari lokasi");
            console.log(error);
        });
    }
    function hitungOngkir() {
        let tujuan = document.getElementById("tujuan").value;
        let kurir = document.getElementById("kurir").value;
        if (tujuan == "") {
            alert("Pilih lokasi tujuan terlebih dahulu");
            return;
        }
        let data = new FormData();
        data.append("destination", tujuan);
        data.append("courier", kurir);
        document.getElementById("hasil_ongkir").innerHTML = "Sedang menghitung ongkir...";
        fetch("controller/ongkir.php", {
            method: "POST",
            body: data
        })
        .then(response => response.json())
        .then(data => {
            let tempat = document.getElementById("hasil_ongkir");
            tempat.innerHTML = "";
            daftarOngkir = [];
            ongkirDipilih = null;
            if (!data.status) {
                tempat.innerHTML = data.pesan;
                return;
            }
            daftarOngkir = data.data;
            if (daftarOngkir.length == 0) {
                tempat.innerHTML = "Tidak ada layanan pengiriman untuk lokasi ini.";
                return;
            }
            daftarOngkir.forEach(function(ongkir, index) {
                let kotak = document.createElement("div");
                kotak.className = "pilihan";
                let tombol = document.createElement("button");
                tombol.type = "button";
                tombol.textContent =
                    ongkir.kurir + " - " + ongkir.layanan +
                    " | Rp" + Number(ongkir.biaya).toLocaleString("id-ID") +
                    " | Estimasi " + ongkir.estimasi;
                tombol.onclick = function() {
                    pilihOngkir(index);
                };
                kotak.appendChild(tombol);
                tempat.appendChild(kotak);
            });
        })
        .catch(error => {
            document.getElementById("hasil_ongkir").innerHTML = "Gagal menghubungi server.";
            console.log(error);
        });
    }
    function pilihOngkir(index) {
        ongkirDipilih = index;
        let pilihan = daftarOngkir[index];
        document.getElementById("teks_ongkir").textContent =
            "Ongkir: Rp" + Number(pilihan.biaya).toLocaleString("id-ID");
        let hargaProduk = <?php echo $hargaProduk; ?>;
        let total = hargaProduk + Number(pilihan.biaya);
        document.getElementById("teks_total").textContent =
            "Total: Rp" + total.toLocaleString("id-ID");
    }
    function bayar() {
        let nama = document.getElementById("nama").value;
        let email = document.getElementById("email").value;
        let tujuan = document.getElementById("tujuan");
        let lokasiId = tujuan.value;
        let lokasiNama = tujuan.options[tujuan.selectedIndex].text;
        if (nama == "" || email == "") {
            alert("Nama dan email harus diisi");
            return;
        }
        if (lokasiId == "") {
            alert("Pilih lokasi tujuan terlebih dahulu");
            return;
        }
        if (ongkirDipilih === null) {
            alert("Hitung dan pilih ongkir terlebih dahulu");
            return;
        }
        let data = new FormData();
        data.append("nama", nama);
        data.append("email", email);
        data.append("destination", lokasiId);
        data.append("destination_name", lokasiNama);
        data.append("courier", document.getElementById("kurir").value);
        data.append("index_ongkir", ongkirDipilih);
        document.getElementById("pesan").textContent = "Membuat pembayaran...";
        fetch("controller/pembayaran.php", {
            method: "POST",
            body: data
        })
        .then(response => response.json())
        .then(data => {
            if (!data.status) {
                document.getElementById("pesan").textContent = data.pesan;
                return;
            }
            snap.pay(data.snap_token, {
                onSuccess: function(result) {
                    window.location.href = "hasil-pembayaran.php?order_id=" + data.order_id;
                },
                onPending: function(result) {
                    window.location.href = "hasil-pembayaran.php?order_id=" + data.order_id;
                },
                onError: function(result) {
                    alert("Pembayaran mengalami kesalahan.");
                },
                onClose: function() {
                    alert("Halaman pembayaran ditutup. Status pesanan dapat diperiksa kembali.");
                }
            });
        })
        .catch(error => {
            document.getElementById("pesan").textContent = "Gagal membuat pembayaran.";
            console.log(error);
        });
    }
</script>
</body>
</html>
