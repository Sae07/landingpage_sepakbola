<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Halaman Tiket</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e82;
            --secondary-color: #3498db;
            --background-color: #f4f6f9;
            --text-color: #333;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: var(--background-color);
            line-height: 1.6;
            color: var(--text-color);
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary-color);
        }

        h1 {
            color: var(--primary-color);
            font-size: 2rem;
        }

        .logout-btn {
            text-decoration: none;
            color: var(--white);
            background-color: #e74c3c;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .add-ticket-btn {
            display: inline-block;
            text-decoration: none;
            background-color: var(--primary-color);
            color: var(--white);
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }

        .add-ticket-btn:hover {
            background-color: var(--secondary-color);
        }

        .ticket-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 3px rgba(0,0,0,0.1);
        }

        .ticket-table thead {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .ticket-table th, .ticket-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .ticket-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .ticket-table tbody tr:hover {
            background-color: #f1f3f5;
        }

        .action-btn {
            display: inline-block;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            margin-right: 5px;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }

        .edit-btn {
            background-color: #f39c12;
            color: var(--white);
        }

        .edit-btn:hover {
            background-color: #d35400;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: var(--white);
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        @media (max-width: 768px) {
            .ticket-table {
                font-size: 0.9rem;
            }

            .ticket-table th, .ticket-table td {
                padding: 8px 10px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .logout-btn {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> Selamat datang di halaman admin</h1>
            <a href="index.php?controller=auth&action=logout" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <h2>Daftar Tiket Pertandingan</h2>
        <a href="index.php?controller=tiket&action=tambah" class="add-ticket-btn">
            <i class="fas fa-plus"></i> Tambah Tiket
        </a>

        <table class="ticket-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jadwal</th>
                    <th>Lokasi</th>
                    <th>Tim 1</th>
                    <th>Tim 2</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiket as $item): ?>
                    <tr>
                        <td><?= $item['id'] ?></td>
                        <td><?= $item['jadwal'] ?></td>
                        <td><?= htmlspecialchars($item['lokasi']) ?></td>
                        <td><?= htmlspecialchars($item['tim1']) ?></td>
                        <td><?= htmlspecialchars($item['tim2']) ?></td>
                        <td>Rp<?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($item['kategori']) ?></td>
                        <td><?= $item['stok'] ?></td>
                        <td>
                            <a href="index.php?controller=tiket&action=edit&id=<?= $item['id'] ?>" class="action-btn edit-btn">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="index.php?controller=tiket&action=hapus&id=<?= $item['id'] ?>" class="action-btn delete-btn" 
                               onclick="return confirm('Yakin ingin menghapus?');">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>