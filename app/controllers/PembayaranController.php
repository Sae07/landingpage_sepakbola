<?php

class PembayaranController
{
    // Metode index untuk menampilkan halaman pembayaran
    public function index()
    {
        // Ambil data kursi dari parameter GET
        $kursiDipilih = isset($_GET['kursi']) ? explode(",", htmlspecialchars($_GET['kursi'])) : [];

        // Validasi apakah data kursi kosong
        if (empty($kursiDipilih)) {
            echo "<script>alert('Data kursi tidak valid!'); window.location.href = 'index.php';</script>";
            exit();
        }

        // Simulasi data tiket (sesuaikan dengan database jika perlu)
        $hargaPerKursi = 50000;
        $tiket = [
            'jadwal' => '2024-12-20 19:00',
            'lokasi' => 'Stadion Utama',
            'tim1' => 'Tim A',
            'tim2' => 'Tim B',
            'harga' => $hargaPerKursi, // Harga per kursi
            'total_harga' => count($kursiDipilih) * $hargaPerKursi,
            'kursi' => $kursiDipilih
        ];

        // Panggil tampilan pembayaran
        require_once __DIR__ . '/../views/pembayaran.php';
    }

    // Metode konfirmasi untuk memproses pembayaran
    public function konfirmasi()
    {
        // Ambil data dari form POST
        $kursi = isset($_POST['kursi']) ? htmlspecialchars($_POST['kursi']) : '';
        $metode = isset($_POST['metode']) ? htmlspecialchars($_POST['metode']) : '';

        // Validasi input
        if (empty($kursi) || empty($metode)) {
            echo "<script>alert('Metode pembayaran atau kursi tidak valid!'); window.location.href = 'index.php';</script>";
            exit();
        }

        // Logika pembayaran berdasarkan metode
        if ($metode === 'qr') {
            // Contoh logika QR Code (gunakan library QR Code untuk implementasi nyata)
            $qrData = "Pembayaran untuk kursi: $kursi";
            echo "<h1>Scan QR Code untuk Membayar</h1>";
            echo "<p>QR Data: $qrData</p>";
            // Tambahkan library QR code jika perlu untuk generate gambar QR
        } elseif ($metode === 'transfer') {
            echo "<h1>Pembayaran Transfer Bank</h1>";
            echo "<p>Transfer ke rekening 123456789 atas nama Tiket Bola.</p>";
        } else {
            // Metode tidak valid
            echo "<script>alert('Metode pembayaran tidak valid!'); window.location.href = 'index.php';</script>";
            exit();
        }
    }

    // Metode proses untuk menangani action 'proses'
    public function proses()
    {
        // Simulasi logika proses pembayaran
        echo "<h1>Pembayaran Sedang Diproses</h1>";
        echo "<p>Mohon tunggu, kami sedang memverifikasi pembayaran Anda.</p>";
        // Logika tambahan untuk memproses pembayaran bisa ditambahkan di sini
    }
}
