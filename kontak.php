<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$successMessage = $errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $no_tlp = $_POST['no_tlp'];
    $pesan = $_POST['pesan'];

    if (!empty($nama_lengkap) && !empty($email) && !empty($no_tlp) && !empty($pesan)) {
        $sql = "INSERT INTO layanan_keluhan (id_user, nama_lengkap, email, no_tlp, pesan) 
                VALUES (NULL, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nama_lengkap, $email, $no_tlp, $pesan);

        if ($stmt->execute()) {
            $successMessage = "Pesan Anda telah berhasil dikirim!";
        } else {
            $errorMessage = "Terjadi kesalahan saat menyimpan data: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $errorMessage = "Semua field harus diisi!";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Perkasa Construction</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #2d3436;
            overflow-x: hidden;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(245, 166, 35, 0.95);
            padding: 1rem 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar.scrolled {
            padding: 0.5rem 5%;
            background-color: rgba(245, 166, 35, 0.98);
        }

        .navbar .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .navbar ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 0;
        }

        .navbar ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: white;
            left: 0;
            bottom: -4px;
            transition: width 0.3s ease;
        }

        .navbar ul li a:hover::after {
            width: 100%;
        }

        .contact-section {
            padding-top: 100px;
            min-height: calc(100vh - 80px);
            background-color: #f8f9fa;
        }

        .contact-header {
            text-align: center;
            padding: 2rem 0;
            background: linear-gradient(135deg, #f5a623, #e67e22);
            color: white;
            margin-bottom: 3rem;
        }

        .contact-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: fadeInUp 1s ease;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            transition: transform 0.3s;
        }

        .info-item:hover {
            transform: translateX(10px);
            background: #fff3e0;
        }

        .info-item i {
            font-size: 1.5rem;
            color: #f5a623;
            margin-right: 1rem;
            width: 30px;
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            animation: fadeInUp 1s ease 0.2s;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3436;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f5a623;
        }

        .form-group textarea {
            height: 150px;
            resize: vertical;
        }

        button {
            background: #f5a623;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }

        button:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .footer {
            background-color: rgb(231, 147, 14);
            color: white;
            padding: 2rem 5%;
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .navbar ul {
                display: none;
            }

            .contact-container {
                grid-template-columns: 1fr;
                padding: 0 1rem;
            }

            .contact-header h1 {
                font-size: 2rem;
            }

            .contact-section {
                padding-top: 80px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="beranda.php" class="logo">Perkasa Construction</a>
        <ul>
            <li><a href="beranda.php">Home</a></li>
            <li><a href="alat_berat.php">Alat Berat</a></li>
            <li><a href="pemesanan_saya.php">Pemesanan Saya</a></li>
            <li><a href="kontak.php">Hubungi Kami</a></li>
            <li><a href="logout.php">Log Out</a></li>
        </ul>
    </nav>

    <section class="contact-section">
        <div class="contact-header" data-aos="fade-down">
            <h1>Hubungi Kami</h1>
            <p>Kami siap membantu Anda dengan segala kebutuhan konstruksi</p>
        </div>

        <div class="contact-container">
            <div class="contact-info" data-aos="fade-right">
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Alamat</h3>
                        <p>Jl. Arifin Ahmad No.8, Sidomulyo Tim., Kec. Marpoyan Damai, Kota Pekanbaru, Riau 28125</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h3>Telepon</h3>
                        <p>+62 888-555-0123</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>info@perkasa.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Jam Operasional</h3>
                        <p>Senin - Jumat: 08:00 - 17:00<br>Sabtu: 08:00 - 14:00</p>
                    </div>
                </div>
            </div>

            <div class="contact-form" data-aos="fade-left">
                <?php
                if (!empty($successMessage)) {
                    echo "<p style='color: green;'>$successMessage</p>";
                }
                if (!empty($errorMessage)) {
                    echo "<p style='color: red;'>$errorMessage</p>";
                }
                ?>
                <form method="post">
                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap Anda">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Masukkan email Anda">
                    </div>
                    <div class="form-group">
                        <label for="no_tlp">Nomor Telepon</label>
                        <input type="tel" id="no_tlp" name="no_tlp" required placeholder="Masukkan nomor telepon Anda">
                    </div>
                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea id="pesan" name="pesan" required placeholder="Tulis pesan Anda di sini"></textarea>
                    </div>
                    <button type="submit">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025 Perkasa Construction. All rights reserved.</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>