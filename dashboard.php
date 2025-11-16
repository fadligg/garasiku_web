<?php
    session_start();
    include "service/database.php";
    
    // 1. Cek Login
    if (!isset($_SESSION["is_login"])) {
        header("location: auth.php");
        exit();
    }

    // 2. Logout Logic
    if (isset($_POST["logout"])) {
        session_unset();
        session_destroy();
        header("location: index.php");
        exit();
    }

    // 3. Ambil Data Layanan
    $sql = "SELECT * FROM layanan";
    $result = $db->query($sql);

    // 4. Siapkan data untuk Carousel
    $services = $result->fetch_all(MYSQLI_ASSOC);
    $service_slides = array_chunk($services, 3);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - GarasiKu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-title {
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            display: block;
            width: 50%;
            height: 4px;
            background: #4CAF50;
            margin-top: 5px;
            border-radius: 2px;
        }

        /* --- STYLE CARD SLIDER --- */
        .service-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;

            /* --- KUNCI PERBAIKAN 1 (ANTI LOMPAT) --- */
            /* Paksa semua card punya tinggi minimal yang sama */
            min-height: 430px; /* Kamu bisa sesuaikan angka ini jika perlu */
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .service-img {
            height: 200px;
            object-fit: cover;
        }
        
        .carousel-control-prev, .carousel-control-next {
            width: 5%;
        }
        
        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: #1a1a1a;
            border-radius: 50%;
            padding: 20px;
            background-size: 50%;
            filter: invert(1);
        }
        
        .carousel-control-prev { left: -60px; }
        .carousel-control-next { right: -60px; }

        .info-box {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .form-control {
            background-color: #f4f4f4;
            border: none;
            padding: 15px;
            border-radius: 10px;
        }
        
        .form-control:focus {
            background-color: #fff;
            box-shadow: 0 0 0 2px #4CAF50;
        }

        .btn-primary-custom {
            background-color: #4CAF50;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            color: white;
            transition: 0.3s;
        }
        
        .btn-primary-custom:hover {
            background-color: #388E3C;
            color: white;
        }

        .map-container iframe {
            width: 100%;
            height: 300px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container px-5">
            <a class="navbar-brand fw-bold" href="index.php">GARASI<span class="text-primary">KU</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="fw-bold">Halo, <?= $_SESSION["username"] ?>!</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="">
                            <button type="submit" name="logout" class="btn btn-outline-danger btn-sm rounded-pill px-4">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px;">
        <div class="bg-white p-5 rounded-4 shadow-sm mb-5 d-flex align-items-center justify-content-between">
            <div>
                <h1 class="fw-bold text-dark">Selamat Datang di Area Member</h1>
                <p class="text-muted mb-0">Nikmati layanan prioritas dan konsultasi langsung dengan mekanik kami.</p>
            </div>
            <i class="fas fa-wrench text-success opacity-25 d-none d-md-block" style="font-size: 5rem;"></i>
        </div>

        <div class="mb-5">
            <h3 class="section-title">Layanan Kami</h3>
            
            <div id="serviceCarousel" class="carousel slide" data-bs-ride="false" data-bs-wrap="true">
                
                <div class="carousel-inner">

                    <?php if (empty($service_slides)): ?>
                        <p class="text-center">Belum ada data layanan.</p>
                    <?php else: ?>
                        <?php foreach ($service_slides as $index => $slide): ?>
                            <div class="carousel-item <?php if ($index == 0) echo 'active'; ?>">
                                <div class="row g-4">
                                    <?php foreach ($slide as $service): ?>
                                        <div class="col-md-4">
                                            <div class="service-card">
                                                <img src="<?= $service['gambar'] ?>" class="service-img w-100" alt="<?= $service['nama_layanan'] ?>">
                                                <div class="card-body p-4">
                                                    <h5 class="fw-bold"><?= $service['nama_layanan'] ?></h5>
                                                    <p class="text-muted small"><?= $service['deskripsi'] ?></p>
                                                </div>
                                                <div class="card-footer bg-white border-0 p-4 pt-0">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h5 class="text-success fw-bold mb-0">Rp <?= number_format($service['harga'], 0, ',', '.') ?></h5>
                                                        <button class="btn btn-sm btn-dark rounded-pill px-3">Booking</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="info-box">
                    <h3 class="section-title">Tentang GarasiKu</h3>
                    <p class="text-muted">
                        GarasiKu bermula dari hobi otomotif di garasi rumah kecil, kini berkembang menjadi solusi perawatan kendaraan terpercaya. 
                        Kami percaya bahwa setiap mesin punya jiwa, dan tugas kami adalah menjaganya tetap hidup.
                    </p>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mekanik Berpengalaman</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Sparepart Original</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Garansi Servis 1 Minggu</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-box p-0 overflow-hidden">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.902932303564!2d107.6161473143136!3d-6.902239395008654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e64c5e8866e5%3A0x37be7ac9d575f7ed!2sGedung%20Sate!5e0!3m2!1sid!2sid!4v1625563234000!5m2!1sid!2sid" 
                                allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    <div class="p-4">
                        <h5 class="fw-bold"><i class="fas fa-map-marker-alt text-danger me-2"></i>Lokasi Kami</h5>
                        <p class="text-muted mb-0">Jl. Garasi No. 1, Kota Bandung, Jawa Barat (Dekat Gedung Sate)</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-4 shadow-sm mb-5">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0">
                    <h2 class="fw-bold mb-3">Butuh Konsultasi?</h2>
                    <p class="text-muted">Jangan ragu untuk bertanya mengenai masalah kendaraanmu. Isi form di samping dan kami akan segera menghubungimu.</p>
                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light p-3 rounded-circle me-3 text-success"><i class="fas fa-phone"></i></div>
                            <div>
                                <small class="text-muted fw-bold">WhatsApp</small>
                                <h6 class="mb-0">+62 812-3456-7890</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-light p-3 rounded-circle me-3 text-success"><i class="fas fa-envelope"></i></div>
                            <div>
                                <small class="text-muted fw-bold">Email</small>
                                <h6 class="mb-0">mechanic@garasiku.com</h6>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-7">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Nama Lengkap" value="<?= $_SESSION['username'] ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Subject (Misal: Tanya Harga)">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Tulis pesanmu disini..."></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary-custom px-5">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <small>© 2024 GarasiKu. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>