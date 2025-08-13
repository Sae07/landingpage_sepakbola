<?php

class Database
{
    public $koneksi;

    public function __construct()
    {
        // Konfigurasi database
        $host = "localhost";     // Host database (biasanya localhost)
        $user = "root";          // Username database Anda
        $password = "";          // Password database Anda
        $database = "tiket_db";  // Nama database Anda

        // Membuat koneksi ke database
        $this->koneksi = new mysqli($host, $user, $password, $database);

        // Periksa koneksi
        if ($this->koneksi->connect_error) {
            die("Koneksi gagal: " . $this->koneksi->connect_error);
        }
    }
}
