<?php
require_once __DIR__ . '/../models/TiketModel.php';

class TiketController
{
    private $model;

    public function __construct()
    {
        $this->model = new TiketModel();
    }

    public function index()
    {
        $tiket = $this->model->getAllTiket();
        require_once __DIR__ . '/../views/tiket/index.php';
    }

    public function tambah()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jadwal = $_POST['jadwal'];
            $lokasi = $_POST['lokasi'];
            $tim1 = $_POST['tim1'];
            $tim2 = $_POST['tim2'];
            $harga = $_POST['harga'];
            $kategori = $_POST['kategori'];
            $stok = $_POST['stok'];

            if ($this->model->tambahTiket($jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok)) {
                header('Location: index.php?controller=tiket&action=index');
                exit;
            }
        }

        require_once __DIR__ . '/../views/tiket/tambah.php';
    }

    public function edit($id)
    {
        $tiket = $this->model->getTiketById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $jadwal = $_POST['jadwal'];
            $lokasi = $_POST['lokasi'];
            $tim1 = $_POST['tim1'];
            $tim2 = $_POST['tim2'];
            $harga = $_POST['harga'];
            $kategori = $_POST['kategori'];
            $stok = $_POST['stok'];

            if ($this->model->updateTiket($id, $jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok)) {
                header('Location: index.php?controller=tiket&action=index');
                exit();
            } else {
                echo "Error: Gagal memperbarui tiket.";
            }
        }

        require_once __DIR__ . '/../views/tiket/edit.php';
    }


    public function hapus($id)
    {
        if ($this->model->hapusTiket($id)) {
            header('Location: index.php?controller=tiket&action=index');
            exit;
        }
    }
}
