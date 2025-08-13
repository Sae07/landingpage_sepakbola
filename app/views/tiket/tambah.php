<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tiket Pertandingan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e82;
            --secondary-color: #3498db;
            --background-color: #f4f6f9;
            --text-color: #333;
            --white: #ffffff;
            --input-border: #ced4da;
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 25px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--input-border);
            border-radius: 5px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            font-size: 16px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(44, 62, 130, 0.2);
        }

        .btn-success {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .btn-success:hover {
            background-color: var(--secondary-color);
        }

        .btn-success:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(44, 62, 130, 0.4);
        }

        @media (max-width: 600px) {
            .container {
                width: 100%;
                padding: 20px;
            }

            .form-control {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-ticket-alt"></i> Tambah Tiket Pertandingan</h2>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="jadwal"><i class="fas fa-calendar"></i> Jadwal Pertandingan</label>
                <input type="datetime-local" id="jadwal" name="jadwal" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="lokasi"><i class="fas fa-map-marker-alt"></i> Lokasi Stadion</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="tim1"><i class="fas fa-futbol"></i> Tim 1</label>
                <input type="text" id="tim1" name="tim1" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="tim2"><i class="fas fa-futbol"></i> Tim 2</label>
                <input type="text" id="tim2" name="tim2" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga Tiket</label>
                <input type="number" id="harga" name="harga" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="kategori"><i class="fas fa-tags"></i> Kategori Tiket</label>
                <input type="text" id="kategori" name="kategori" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="stok"><i class="fas fa-box"></i> Stok Tiket</label>
                <input type="number" id="stok" name="stok" class="form-control" required>
            </div>
            
            <button type="submit" class="btn-success">
                <i class="fas fa-plus"></i> Tambah Tiket
            </button>
        </form>
    </div>
</body>
</html>