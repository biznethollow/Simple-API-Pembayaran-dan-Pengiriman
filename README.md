PANDUAN MENJALANKAN TOKO ONLINE SEDERHANA
MIDTRANS + RAJAONGKIR V2 (KOMERCE)
==================================

ISI PROYEK
----------
1. Pencarian lokasi menggunakan RajaOngkir.
2. Perhitungan ongkir menggunakan RajaOngkir.
3. Pelanggan memilih layanan kurir.
4. Ongkir hasil API ditambahkan ke harga produk.
5. Pembayaran dilakukan melalui Midtrans Snap.
6. Notifikasi Midtrans memperbarui status pesanan di database.

CATATAN
-------
Kode dibuat sederhana untuk latihan PHP Native.
Produk contoh hanya satu, harga Rp150.000 dan berat 1.000 gram.
Ubah harga dan berat pada index.php serta controller/pembayaran.php
jika ingin memakai produk sendiri.

1. PERSIAPAN
------------
- Install XAMPP.
- Aktifkan Apache dan MySQL.
- Install Composer.
- Siapkan akun Midtrans Sandbox.
- Siapkan API Key RajaOngkir/Komerce V2.

2. PASANG FOLDER
---------------
Ekstrak ZIP ke:

C:\xampp\htdocs\toko_online_midtrans_rajaongkir

Jika nama folder berbeda, ubah BASE_URL di config/koneksi.php.

3. INSTALL LIBRARY MIDTRANS
---------------------------
Buka CMD pada folder proyek, lalu jalankan:

composer require midtrans/midtrans-php

Folder vendor akan dibuat otomatis.

4. BUAT DATABASE
----------------
- Buka http://localhost/phpmyadmin
- Pilih menu Import.
- Pilih file database.sql.
- Klik Import/Go.

5. ISI API KEY DAN LOKASI TOKO
------------------------------
Buka config/koneksi.php.

Ganti:
ISI_SERVER_KEY_MIDTRANS
ISI_CLIENT_KEY_MIDTRANS
ISI_API_KEY_RAJAONGKIR
ISI_ID_LOKASI_TOKO

ID lokasi toko didapat dari pencarian lokasi RajaOngkir.
Cari nama kecamatan toko melalui fitur pencarian lokasi di aplikasi
atau panggil endpoint destination/domestic-destination.

Pastikan API Key RajaOngkir adalah API Key Shipping Cost yang sesuai
dengan layanan dan paket akun Anda.

6. JALANKAN
-----------
Buka browser:

http://localhost/toko_online_midtrans_rajaongkir/

Cara mencoba:
- Isi nama dan email.
- Cari lokasi tujuan, misalnya nama kecamatan.
- Pilih hasil lokasi yang benar.
- Pilih kurir.
- Klik Hitung Ongkir dari RajaOngkir.
- Pilih layanan dan harga yang muncul.
- Periksa total belanja.
- Klik Lanjut ke Pembayaran Midtrans.
- Gunakan metode pembayaran Sandbox.

7. WEBHOOK MIDTRANS
------------------
Midtrans perlu mengakses alamat notifikasi dari internet.
Localhost tidak dapat diakses langsung oleh server Midtrans.

Gunakan ngrok atau layanan tunnel lain untuk membuka alamat lokal.
Contoh URL notifikasi:

https://ALAMAT-NGROK/controller/notifikasi.php

Masukkan URL tersebut pada pengaturan Payment Notification URL
di dashboard Midtrans Sandbox.

8. API YANG DIGUNAKAN
--------------------
Cari lokasi:
GET
https://rajaongkir.komerce.id/api/v1/destination/domestic-destination

Hitung ongkir:
POST
https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost

Header:
key: API_KEY_RAJAONGKIR

9. JIKA ONGKIR TIDAK MUNCUL
---------------------------
Periksa:
- API Key sudah benar.  
- ID lokasi asal toko sudah benar.
- Lokasi tujuan dipilih dari hasil pencarian API, bukan diketik bebas.
- Berat produk lebih dari 0 gram.
- Kode kurir didukung oleh akun RajaOngkir.
- Lihat pesan kesalahan dari API pada tab Network browser.

10. HAL YANG MASIH PERLU DIKEMBANGKAN
-------------------------------------
- Produk dan berat diambil dari database produk.
- Keranjang belanja dengan banyak produk.
- Login pelanggan.
- Alamat lengkap pelanggan.
- Pengelolaan stok.
- Pembuatan pesanan pengiriman dan nomor resi.
- Halaman admin untuk mengelola pesanan.
- Pengaturan produksi dan HTTPS.

PENTING:
Contoh ini menghitung ongkir dan menerima pembayaran.
Contoh ini BELUM membuat pickup/pengiriman fisik ke kurir dan
BELUM menerbitkan nomor resi.
Jangan gunakan API Key asli di repositori publik.
