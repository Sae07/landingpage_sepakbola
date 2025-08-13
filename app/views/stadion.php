<?php

// Ambil jumlah tiket dari sesi
$jumlahTiket = isset($_SESSION['jumlah_tiket']) ? $_SESSION['jumlah_tiket'] : 0;

// Jika jumlah tiket tidak valid, arahkan kembali ke halaman sebelumnya
if ($jumlahTiket <= 0) {
  echo "<script>alert('Silakan pesan tiket terlebih dahulu!'); window.location.href = 'index.php?controller=landing&action=index';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Kursi</title>
  <link rel="stylesheet" href="/sepak_bola/app/views/assets/css/style.css">
</head>

<body>
  <h1>Silakan Pilih Kursi (Jumlah Tiket: <?= $jumlahTiket ?>)</h1>
  <h2>Pilih kursi di denah stadion</h2>
  <!-- Stadion -->
  <div class="stadium">
    <div class="center-line"></div>
    <div class="center-circle"></div>
    <div class="penalty-box left"></div>
    <div class="penalty-box right"></div>

    <!-- Tribun -->
    <div class="tribune top" id="top-tribune"></div>
    <div class="tribune bottom" id="bottom-tribune"></div>
    <div class="tribune left" id="left-tribune"></div>
    <div class="tribune right" id="right-tribune"></div>
  </div>

  <button id="confirm-seats">Konfirmasi Pilihan Kursi</button>

  <script>
    // Ambil jumlah tiket dari PHP
    const jumlahTiket = <?= $jumlahTiket ?>;
    let selectedSeats = []; // Array untuk menyimpan kursi yang dipilih

    // Fungsi membuat kursi
    function createSeats(containerId, start, end) {
      const container = document.getElementById(containerId);
      for (let i = start; i <= end; i++) {
        const seat = document.createElement("div");
        seat.classList.add("seat"); // Tambahkan class seat
        seat.textContent = i;

        // Event listener untuk setiap kursi
        seat.addEventListener("click", function () {
          selectSeat(seat);
        });

        container.appendChild(seat);
      }
    }

    // Fungsi untuk memilih kursi
    function selectSeat(seat) {
      const seatNumber = seat.textContent;

      if (seat.classList.contains("selected")) {
        // Jika kursi sudah dipilih, hapus dari array
        seat.classList.remove("selected");
        selectedSeats = selectedSeats.filter(s => s !== seatNumber);
      } else {
        // Tambahkan kursi jika belum mencapai batas jumlah tiket
        if (selectedSeats.length < jumlahTiket) {
          seat.classList.add("selected");
          selectedSeats.push(seatNumber);
        } else {
          alert("Jumlah kursi yang dipilih sudah mencukupi!");
        }
      }
    }

    document.getElementById("confirm-seats").addEventListener("click", function () {
      if (selectedSeats.length !== jumlahTiket) {
        alert("Pilih kursi sesuai dengan jumlah tiket!");
        return;
      }


      // Kirim data kursi yang dipilih ke halaman pembayaran
      const selectedSeatsString = selectedSeats.join(",");
      const url = `index.php?controller=pembayaran&action=index&kursi=${encodeURIComponent(selectedSeatsString)}`;
      window.location.href = url; // Redirect ke halaman pembayaran
    });


    // Buat kursi saat halaman dimuat
    document.addEventListener("DOMContentLoaded", () => {
      createSeats("top-tribune", 1, 40);
      createSeats("bottom-tribune", 41, 80);
      createSeats("left-tribune", 81, 100);
      createSeats("right-tribune", 101, 120);
    });
  </script>
</body>

</html>