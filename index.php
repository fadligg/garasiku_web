<?php
session_start();
include "service/database.php";

// Ambil hanya 3 layanan untuk ditampilkan di Hero Section
$sql = "SELECT * FROM layanan LIMIT 3";
$result = $db->query($sql);

// Kita simpan datanya ke array dulu biar gampang diatur posisinya
$services = [];
while($row = $result->fetch_assoc()){
    $services[] = $row;
}

$go_link = isset($_SESSION["is_login"]) ? "dashboard.php" : "auth.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garasi Otomotif Gue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* --- Layout Dasar --- */
        body, html {
            height: 100%;
            margin: 0;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background: transparent !important;
            z-index: 10;
        }
        .hero-container {
            height: 100vh;
            padding-top: 80px;
            padding-bottom: 20px;
            padding-left: 40px;
            padding-right: 40px;
            display: flex;
            gap: 20px;
        }
        .text-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .main-heading {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            color: #1a1a1a;
            margin-bottom: 40px;
            margin-top: -40px;
        }

        /* --- Card Styles --- */
        .service-card {
            flex: 1; /* Default kecil */
            border-radius: 40px;
            position: relative;
            overflow: hidden;
            transition: flex 0.5s cubic-bezier(0.25, 1, 0.5, 1); /* Animasi lebih smooth */
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .service-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7);
        }

        /* --- TEKS VERTIKAL (Muncul saat card KECIL) --- */
        .vertical-text {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            transform: rotate(180deg);
            position: absolute;
            top: 30px;
            left: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: rgba(255,255,255,0.7);
            letter-spacing: 2px;
            pointer-events: none;
            
            /* Default: Muncul */
            opacity: 1; 
            transition: opacity 0.3s ease; 
        }

        /* --- TEKS JUDUL BAWAH (Muncul saat card BESAR) --- */
        .service-info {
            position: absolute;
            bottom: 30px;
            left: 30px;
            right: 30px; /* Supaya teks tidak bablas ke kanan */
            color: white;
            z-index: 2;
            pointer-events: none;

            /* Default: Sembunyi (transparan & turun sedikit) */
            opacity: 0; 
            transform: translateY(20px); 
            transition: all 0.4s ease 0.1s; /* Ada delay dikit biar manis */
        }
        
        .service-info h3 {
            white-space: nowrap; /* Agar teks "Ganti Oli..." tidak turun baris */
            font-size: 1.8rem;
        }

        /* --- LOGIKA INTERAKSI (MAGIC NYA DISINI) --- */

        /* 1. KONDISI NORMAL: Card Pertama Besar */
        .service-card:first-of-type {
            flex: 2; 
        }
        /* Card 1 Besar -> Tampilkan Judul Bawah, Sembunyikan Vertikal */
        .service-card:first-of-type .service-info {
            opacity: 1;
            transform: translateY(0);
        }
        .service-card:first-of-type .vertical-text {
            opacity: 0;
        }

        /* 2. KONDISI RESET: Saat mouse masuk container (Mouse OTW ke card lain) */
        /* Card 1 dipaksa mengecil */
        .hero-container:hover .service-card:first-of-type {
            flex: 1; 
        }
        /* Card 1 mengecil -> Sembunyikan Judul Bawah, Tampilkan Vertikal */
        .hero-container:hover .service-card:first-of-type .service-info {
            opacity: 0;
            transform: translateY(20px);
        }
        .hero-container:hover .service-card:first-of-type .vertical-text {
            opacity: 1;
        }

        /* 3. KONDISI HOVER: Card yang ditunjuk jadi Besar */
        .service-card:hover {
            flex: 2 !important; 
        }
        /* Card Hover Besar -> Tampilkan Judul Bawah, Sembunyikan Vertikal */
        .service-card:hover .service-info {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .service-card:hover .vertical-text {
            opacity: 0 !important;
        }

        /* --- Tombol GO --- */
        .action-box {
            background-color: #dcfce7;
            padding: 20px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 80%;
            margin-top: 40px; 
        }
        .btn-go {
            background-color: #4CAF50;
            color: white;
            width: 100%;
            height: 60px;
            border-radius: 15px;
            border: none;
            font-weight: bold;
            font-size: 1.2rem;
            transition: transform 0.2s;
            display: flex;             /* Agar teks "Go" pas di tengah */
            align-items: center;       /* Tengah vertikal */
            justify-content: center;   /* Tengah horizontal */
            text-decoration: none;
        }
        .btn-go:hover {
            transform: scale(1.1);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand fw-bold" href="#">GARASI<span class="text-primary">KU</span></a>
            <div class="ms-auto">
                <?php if(isset($_SESSION['is_login'])): ?>
                    <a href="dashboard.php" class="btn btn-dark rounded-pill px-4">Dashboard</a>
                <?php else: ?>
                    <!-- <a href="login.php" class="fw-bold text-dark text-decoration-none me-4">Login</a>
                    <a href="register.php" class="btn btn-dark rounded-pill px-4">Register</a> -->
                    <a href="auth.php" class="btn btn-dark rounded-pill px-4"><Register class="">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero-container">
        
        <div class="text-panel">
            <h1 class="main-heading">Servis.<br>Rawat.<br>Gaspol.</h1>
            
            <div class="action-box">
                <a href="<?= $go_link ?>" class="btn-go">Go</a>
            </div>
        </div>

        <?php 
        
        // $colors = ['Writing', 'Business', 'Creative']; 
        $i = 0;
        foreach($services as $service): 
        ?>
            <div class="service-card">
                <img src="<?= $service['gambar'] ?>" class="service-img" alt="<?= $service['nama_layanan'] ?>">
                
                <div class="vertical-text">
                    <?= strtoupper(explode(' ', $service['nama_layanan'])[0]) ?> </div>

                <div class="service-info">
                    <h3 class="fw-bold mb-0"><?= $service['nama_layanan'] ?></h3>
                </div>
            </div>
        <?php 
        $i++;
        endforeach; 
        ?>
        
        <?php if(count($services) < 3): ?>
            <div class="service-card bg-secondary d-flex align-items-center justify-content-center">
                <h3 class="text-white">Coming Soon</h3>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>