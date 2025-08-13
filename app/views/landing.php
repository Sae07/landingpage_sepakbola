<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tiket Sepak Bola</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f8ff;
            color: #333;
            line-height: 1.6;
            margin: 20px;
        }

        header {
            text-align: center;
            padding: 20px;
            background: #004aad;
            color: white;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1rem;
        }

        header a {
            text-decoration: none;
            color: #ffd700;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .ticket-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%; /* Tambahkan ini agar semua card punya panjang sama */
            min-height: 300px; /* Atau gunakan tinggi minimum agar terlihat seragam */
        }

        .ticket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .ticket-card h3 {
            font-size: 1.5rem;
            color: #004aad;
            margin-bottom: 10px;
        }

        .ticket-card p {
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .ticket-card strong {
            color: #004aad;
        }

        .ticket-card input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            
        }

        .ticket-card button {
            width: 100%;
            padding: 10px;
            background: #004aad;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
            
        }

        .ticket-card button:hover {
            background: #002f6c;
        }

        footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #666;
        }

        footer a {
            text-decoration: none;
            color: #004aad;
        }
    </style>
</head>

<body>
    <header>
        <h1>Selamat Datang di Pemesanan Tiket Sepak Bola</h1>
        <p>Pilih tiket pertandingan favorit Anda dan pesan sekarang!</p>
        <a href="index.php?controller=landing&action=main">Kembali ke Landing Page</a>
    </header>

    <div class="container">
        <h2>Daftar Tiket Tersedia</h2>

        <?php if (isset($tiketList) && count($tiketList) > 0): ?>
            <div class="ticket-grid">
                <?php foreach ($tiketList as $tiket): ?>
                    <div class="ticket-card">
                        <h3><?php echo htmlspecialchars($tiket['tim1']); ?> vs <?php echo htmlspecialchars($tiket['tim2']); ?></h3>
                        <p><strong>Jadwal:</strong> <?php echo htmlspecialchars($tiket['jadwal']); ?></p>
                        <p><strong>Lokasi:</strong> <?php echo htmlspecialchars($tiket['lokasi']); ?></p>
                        <p><strong>Kategori:</strong> <?php echo htmlspecialchars($tiket['kategori']); ?></p>
                        <p><strong>Harga:</strong> Rp <?php echo number_format($tiket['harga'], 0, ',', '.'); ?></p>
                        <p><strong>Stok Tersedia:</strong> <?php echo htmlspecialchars($tiket['stok']); ?></p>

                        <form action="index.php?controller=landing&action=pesan" method="POST">
                            <label for="jumlah">Masukkan Jumlah Tiket:</label>
                            <input type="number" id="jumlah" name="jumlah" min="1" required>

                            <button type="submit">Pesan Tiket</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Tidak ada tiket tersedia saat ini.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Pemesanan Tiket Sepak Bola. All Rights Reserved. <a href="#">Kebijakan Privasi</a></p>
    </footer>
</body>

</html>
