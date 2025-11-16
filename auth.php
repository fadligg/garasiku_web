<?php
include "service/database.php";
session_start();

// Cek jika sudah login, lempar ke dashboard
if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit();
}

$message = "";

// LOGIKA REGISTER
if (isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $hash_password = hash('sha256', $password);

    try {
        $sql = "INSERT INTO user (username, password) VALUES ('$username', '$hash_password')";
        if ($db->query($sql)) {
            $message = "Daftar berhasil! Silahkan Login.";
        } else {
            $message = "Daftar Gagal, coba lagi.";
        }
    } catch (mysqli_sql_exception) {
        $message = "Username sudah ada!";
    }
}

// LOGIKA LOGIN
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hash_password = hash('sha256', $password);

    $sql = "SELECT * FROM user where username='$username' and password='$hash_password'";
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;
        header("location:dashboard.php");
    } else {
        $message = "Akun tidak ditemukan atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - GarasiKu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Montserrat:400,800');

        * {
            box-sizing: border-box;
        }

        body {
            background: #e9ecef; /* Background abu muda banget biar bersih */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            font-family: 'Montserrat', sans-serif;
            height: 100vh;
            margin: -20px 0 50px;
        }

        h1 {
            font-weight: 800; /* Lebih tebal */
            margin: 0;
            color: #1a1a1a; /* Hitam GarasiKu */
        }

        p {
            font-size: 14px;
            font-weight: 400;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 20px 0 30px;
            color: #666;
        }

        span {
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
            display: block;
        }

        a {
            color: #333;
            font-size: 14px;
            text-decoration: none;
            margin: 15px 0;
            transition: 0.3s;
            font-weight: 600;
        }
        
        a:hover {
            color: #4CAF50; /* Hover link jadi hijau */
        }

        /* --- TOMBOL UTAMA (HIJAU) --- */
        button {
            border-radius: 50px; /* Lebih bulat */
            border: 1px solid #4CAF50;
            background-color: #4CAF50;
            color: #FFFFFF;
            font-size: 12px;
            font-weight: bold;
            padding: 12px 45px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: transform 80ms ease-in, box-shadow 0.3s;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); /* Bayangan hijau halus */
        }

        button:hover {
            background-color: #43a047;
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.5);
        }

        button:active {
            transform: scale(0.95);
        }

        button:focus {
            outline: none;
        }

        /* --- TOMBOL GHOST (Di Panel Hitam) --- */
        button.ghost {
            background-color: transparent;
            border-color: #FFFFFF;
            box-shadow: none;
        }
        
        button.ghost:hover {
            background-color: rgba(255,255,255,0.1);
        }

        form {
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 50px;
            height: 100%;
            text-align: center;
        }

        input {
            background-color: #f4f4f4; /* Abu sangat muda */
            border: 1px solid #ddd; /* Border tipis */
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
            border-radius: 8px; /* Sudut input agak tumpul */
            outline: none;
            transition: 0.3s;
        }
        
        /* Efek saat input diklik */
        input:focus {
            border-color: #4CAF50;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .container {
            background-color: #fff;
            border-radius: 20px; /* Container lebih melengkung modern */
            box-shadow: 0 20px 40px rgba(0,0,0,0.1); /* Shadow lebih soft */
            position: relative;
            overflow: hidden;
            width: 850px; /* Sedikit lebih lebar */
            max-width: 100%;
            min-height: 550px; /* Sedikit lebih tinggi */
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
            animation: show 0.6s;
        }

        @keyframes show {
            0%, 49.99% { opacity: 0; z-index: 1; }
            50%, 100% { opacity: 1; z-index: 5; }
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        /* --- PERUBAHAN UTAMA DISINI (BAGIAN OVERLAY) --- */
        .overlay {
            /* Gunakan warna HITAM ELEGAN dengan sedikit gradasi ke abu tua */
            /* Ini memberi kesan 'Teknologi' & 'Otomotif' yang kuat */
            background: #1a1a1a;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d3436 100%);
            
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 0 0;
            color: #FFFFFF;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }
        
        /* Kita tambahkan sedikit aksen garis hijau tipis biar manis */
        .overlay::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: #4CAF50;
        }

        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .overlay-left {
            transform: translateX(-20%);
        }

        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }

        .overlay-right {
            right: 0;
            transform: translateX(0);
        }

        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }

        .social-container {
            margin: 20px 0;
        }

        .social-container a {
            border: 1px solid #ddd;
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 5px;
            height: 40px;
            width: 40px;
            color: #333;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); /* Tambah shadow dikit */
        }
        
        .social-container a:hover {
            color: #4CAF50;
            border-color: #4CAF50;
            transform: translateY(-2px); /* Efek naik dikit */
        }
        
        .home-btn {
            position: absolute;
            top: 25px;
            left: 25px;
            color: #1a1a1a;
            font-weight: bold;
            z-index: 999;
        }
        
        .home-btn:hover {
            color: #4CAF50;
        }
        .halo, .selamat {
            color: #FFFFFF
        }
        .btn_reg {
            margin-top: 10px;
        }
    </style>
</head>
<body>

<a href="index.php" class="home-btn"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="container" id="container">
    
    <div class="form-container sign-up-container">
        <form action="auth.php" method="POST">
            <h1>Register</h1>
            <div class="social-container">
                <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <span>atau gunakan email untuk pendaftaran</span>
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <button class="btn_reg" type="submit" name="register">Register</button>
            <p style="color: #dc3545; font-size: 12px; margin-top: 10px;"><?= $message ?></p>
        </form>
    </div>

    <div class="form-container sign-in-container">
        <form action="auth.php" method="POST">
            <h1>Log in</h1>
            <div class="social-container">
                <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
            </div>
            <span>atau gunakan akun anda</span>
            <input type="text" name="username" placeholder="Username" required />
            <input type="password" name="password" placeholder="Password" required />
            <a href="#">Lupa password anda?</a>
            <button type="submit" name="login">Login</button>
            <p style="color: #dc3545; font-size: 12px; margin-top: 10px;"><?= $message ?></p>
        </form>
    </div>

    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <h1 class="selamat">Selamat Datang!</h1>
                <p>Untuk tetap terhubung dengan kami, silahkan login dengan info pribadi anda</p>
                <button class="ghost" id="login">Log In</button>
            </div>
            <div class="overlay-panel overlay-right">
                <h1 class="halo">Halo, Teman!</h1>
                <p>Masukkan detail pribadi anda dan mulailah perjalanan servis kendaraan bersama kami</p>
                <button class="ghost" id="register">Register</button>
            </div>
        </div>
    </div>
</div>

<script>
    const registerButton = document.getElementById('register');
    const loginButton = document.getElementById('login');
    const container = document.getElementById('container');

    registerButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
    });

    loginButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
    });
</script>

</body>
</html>