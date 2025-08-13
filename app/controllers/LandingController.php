<?php
require_once __DIR__ . '/../models/TiketModel.php';

class LandingController
{
    private $model;

    public function __construct()
    {
        $this->model = new TiketModel();
    }

    // Menampilkan daftar tiket di landing page
    public function index()
    {
        $tiketList = $this->model->getAllTiket();
        require_once __DIR__ . '/../views/landing.php';
    }

    public function main()
    {
        // Halaman utama untuk user setelah login
        require_once __DIR__ . '/../views/main.php';
    }

    // Handle pemesanan tiket oleh user
    public function pesan()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $jumlahTiket = $_POST['jumlah'];  // Menyimpan jumlah tiket yang dipilih
        $_SESSION['jumlah_tiket'] = $jumlahTiket; // Perbaikan penamaan sesi


        // Redirect ke halaman stadion setelah memilih jumlah tiket
        header('Location: index.php?controller=landing&action=stadion');
        exit();
    }
}


    public function stadion()
{
    $jumlahTiket = isset($_SESSION['jumlah_tiket']) ? $_SESSION['jumlah_tiket'] : 0;

    // Jika jumlah tiket tidak valid, arahkan kembali ke halaman sebelumnya
    if ($jumlahTiket <= 0) {
        echo "<script>alert('Silakan pesan tiket terlebih dahulu!'); window.location.href = 'index.php?controller=landing&action=index';</script>";
        exit;
    }

    // Tampilkan halaman stadion
    require_once __DIR__ . '/../views/stadion.php';

}

    



}
