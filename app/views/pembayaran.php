<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Tiket</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e82;
            --secondary-color: #3498db;
            --background-color: #f4f6f9;
            --text-color: #333;
            --white: #ffffff;
            --border-color: #e1e7f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Arial', sans-serif;
            background-color: var(--background-color);
            line-height: 1.6;
            color: var(--text-color);
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .ticket-info, .payment-method {
            padding: 20px;
        }

        .ticket-info h2, .payment-method h2 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .ticket-info p {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #6c757d;
        }

        .ticket-info p strong {
            color: var(--text-color);
        }

        .payment-option {
            margin-bottom: 15px;
        }

        .payment-option label {
            display: flex;
            align-items: center;
            background-color: #f1f3f5;
            padding: 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .payment-option input[type="radio"] {
            margin-right: 15px;
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid var(--primary-color);
            border-radius: 50%;
            outline: none;
            cursor: pointer;
        }

        .payment-option input[type="radio"]:checked {
            background-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 62, 130, 0.2);
        }

        .payment-option label:hover {
            background-color: #e9ecef;
        }

        .pay-button {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }

        .pay-button:hover {
            background-color: var(--secondary-color);
        }

        @media (max-width: 600px) {
            .container {
                width: 100%;
                margin: 0 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> Pembayaran Tiket</h1>
        </div>

        <!-- Informasi Tiket -->
        <div class="ticket-info">
            <h2>Detail Tiket</h2>
            <p>
                <span>Jadwal</span>
                <strong><?= $tiket['jadwal'] ?></strong>
            </p>
            <p>
                <span>Lokasi</span>
                <strong><?= $tiket['lokasi'] ?></strong>
            </p>
            <p>
                <span>Tim</span>
                <strong><?= $tiket['tim1'] ?> vs <?= $tiket['tim2'] ?></strong>
            </p>
            <p>
                <span>Harga per Kursi</span>
                <strong>Rp <?= number_format($tiket['harga'], 0, ',', '.') ?></strong>
            </p>
            <p>
                <span>Kursi Dipilih</span>
                <strong><?= implode(", ", $tiket['kursi']) ?></strong>
            </p>
            <p>
                <span>Total Harga</span>
                <strong>Rp <?= number_format($tiket['total_harga'], 0, ',', '.') ?></strong>
            </p>
        </div>

        <!-- Pilihan Metode Pembayaran -->
        <div class="payment-method">
            <h2>Pilih Metode Pembayaran</h2>
            <form action="index.php?controller=PembayaranController&action=proses" method="POST">
                <input type="hidden" name="kursi" value="<?= implode(',', $tiket['kursi']) ?>">
                <input type="hidden" name="total_harga" value="<?= $tiket['total_harga'] ?>">

                <div class="payment-option">
                    <label>
                        <input type="radio" name="metode" value="transfer" required>
                        <i class="fas fa-university"></i> Bank Transfer
                    </label>
                </div>
                <div class="payment-option">
                    <label>
                        <input type="radio" name="metode" value="ewallet" required>
                        <i class="fas fa-wallet"></i> E-Wallet
                    </label>
                </div>
                <div class="payment-option">
                    <label>
                        <input type="radio" name="metode" value="qr" required>
                        <i class="fas fa-qrcode"></i> QR Code
                    </label>
                </div>

                <button type="submit" class="pay-button">Bayar Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>
