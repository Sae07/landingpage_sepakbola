<?php
require_once __DIR__ . '/../config/database.php';

class TiketModel
{
    private $db;
    private $koneksi;

    public function __construct()
    {
        $this->db = new Database();
        $this->koneksi = $this->db->koneksi;
    }

    public function getAllTiket()
    {
        $query = "SELECT * FROM tiket";
        $result = $this->koneksi->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahTiket($jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok)
    {
        $query = "INSERT INTO tiket (jadwal, lokasi, tim1, tim2, harga, kategori, stok) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->koneksi->prepare($query);
        $stmt->bind_param("ssssisi", $jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok);
        return $stmt->execute();
    }

    public function getTiketById($id)
    {
        $query = "SELECT * FROM tiket WHERE id = ?";
        $stmt = $this->koneksi->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function updateTiket($id, $jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok)
    {
        $query = "UPDATE tiket SET jadwal = ?, lokasi = ?, tim1 = ?, tim2 = ?, harga = ?, kategori = ?, stok = ? WHERE id = ?";
        $stmt = $this->koneksi->prepare($query);
        $stmt->bind_param("ssssisii", $jadwal, $lokasi, $tim1, $tim2, $harga, $kategori, $stok, $id);
        return $stmt->execute();
    }

    public function hapusTiket($id)
    {
        $query = "DELETE FROM tiket WHERE id = ?";
        $stmt = $this->koneksi->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function updateStok($id, $stokBaru)
{
    $query = "UPDATE tiket SET stok = ? WHERE id = ?";
    $stmt = $this->koneksi->prepare($query);
    $stmt->bind_param("ii", $stokBaru, $id);
    return $stmt->execute();
}

}
