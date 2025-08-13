<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoalPass - Pemesanan Tiket Sepak Bola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/sepak_bola/app/views/assets/css/main.css">
    <style>
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                GoalPass
            </div>
            <nav class="nav-links">
                <a href="#hero">Beranda</a>
                <a href="#matches">Pertandingan</a>
                <a href="index.php?controller=landing&action=index">Tiket</a>
                <a href="#top-tournaments">Turnamen</a>
                <a href="index.php?controller=auth&action=login" class="signup">Sign Up</a>
                <a href="index.php?controller=auth&action=logout" class="logout">Log Out</a>
            </nav>
        </div>
    </header>

    <section id="hero" class="hero">
        <div class="container hero-content">
            <h1>Saksikan Pertandingan Impian Anda</h1>
            <p>Pesan tiket sepak bola dengan mudah dan nikmati pengalaman tak terlupakan</p>
            <div class="hero-cta">
                <a href="#matches" class="btn btn-primary">Cari Pertandingan</a>
            </div>
        </div>
    </section>

    <section id="matches" class="matches container">
        <h2>Pertandingan Mendatang</h2>
        <div class="matches-grid">
            <div class="match-card">
                <div class="match-image"></div>
                <div class="match-details">
                    <div class="match-header">
                        <h3>Jakarta United vs Surabaya Rovers</h3>
                        <span>1500 Tiket Tersedia</span>
                    </div>
                    <p>28 Desember 2024 | 19:00 WIB</p>
                    <p>Stadion Utama Gelora Bung Karno</p>
                    <button class="match-cta"><a href="index.php?controller=landing&action=index">Pesan Tiket</a></button>
                </div>
            </div>
            <div class="match-card">
                <div class="match-image" id="dua"></div>
                <div class="match-details">
                    <div class="match-header">
                        <h3>Bandung Lions vs Bali Warriors</h3>
                        <span>2000 Tiket Tersedia</span>
                    </div>
                    <p>5 Januari 2025 | 20:30 WIB</p>
                    <p>Stadion Si Jalak Harupat</p>
                    <button class="match-cta"><a href="index.php?controller=landing&action=index">Pesan Tiket</a></button>
                </div>
            </div>
            <div class="match-card">
                <div class="match-image" id="tiga"></div>
                <div class="match-details">
                    <div class="match-header">
                        <h3>Medan Tigers vs Makassar Crew</h3>
                        <span>1800 Tiket Tersedia</span>
                    </div>
                    <p>12 Januari 2025 | 18:45 WIB</p>
                    <p>Stadion Teladan</p>
                    <button class="match-cta"><a href="index.php?controller=landing&action=index">Pesan Tiket</a></button>
                </div>
            </div>
        </div>
    </section>

    <section class="top-players container">
        <h2 class="section-title">Pemain Terbaik</h2>
        <div class="players-grid">
            <div class="player-card">
                <div class="player-image"></div>
                <div class="player-details">
                    <h3>Egy Maulana</h3>
                    <p>Penyerang Berbakat</p>
                </div>
            </div>
            <div class="player-card">
                <div class="player-image" id="dua"></div>
                <div class="player-details">
                    <h3>Elkan Baggott</h3>
                    <p>Bek Berbakat</p>
                </div>
            </div>
            <div class="player-card">
                <div class="player-image" id="tiga"></div>
                <div class="player-details">
                    <h3>Marselino Ferdinan</h3>
                    <p>Gelandang Berbakat</p>
                </div>
            </div>
        </div>
    </section>

    <section class="top-teams container">
        <h2 class="section-title">Tim Terbaik</h2>
        <div class="teams-grid">
            <div class="team-card">
                <div class="team-logo"></div>
                <h3>Persib Bandung</h3>
                <p>Liga 1 Indonesia</p>
            </div>
            <div class="team-card">
                <div class="team-logo" id="dua"></div>
                <h3>Persija Jakarta</h3>
                <p>Liga 1 Indonesia</p>
            </div>
            <div class="team-card">
                <div class="team-logo" id="tiga"></div>
                <h3>Bali United</h3>
                <p>Liga 1 Indonesia</p>
            </div>
        </div>
    </section>

    <section id="top-tournaments" class="top-tournaments container">
        <h2 class="section-title">Turnamen Terkemuka</h2>
        <div class="tournaments-grid">
            <div class="tournament-card">
                <div class="tournament-image"></div>
                <div class="tournament-details">
                    <h3>Liga 1 Indonesia</h3>
                    <p>Kompetisi Sepak Bola Nasional Tertinggi</p>
                </div>
            </div>
            <div class="tournament-card">
                <div class="tournament-image" id="dua"></div>
                <div class="tournament-details">
                    <h3>Piala Presiden</h3>
                    <p>Turnamen Tahunan Bergengsi</p>
                </div>
            </div>
            <div class="tournament-card">
                <div class="tournament-image" id="tiga"></div>
                <div class="tournament-details">
                    <h3>Piala Indonesia</h3>
                    <p>Kompetisi Antar Club Nasional</p>
                </div>
            </div>
        </div>
    </section>

    <script src="/sepak_bola/app/views/assets/js/main.js"></script>
</body>

</html>
