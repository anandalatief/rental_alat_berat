<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT nama, gambar, deskripsi, harga FROM alat_berat";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alat Berat - Perkasa Konstruksi</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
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
        }

        .main-content {
            margin-top: 100px;
            padding: 2rem 5%;
        }

        .category-title {
            font-size: 2rem;
            color: #f5a623;
            margin: 2rem 0;
            text-align: center;
        }

        .equipment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 2rem 0;
        }

        .equipment-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .equipment-card:hover {
            transform: translateY(-5px);
        }

        .equipment-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .equipment-details {
            padding: 1.5rem;
        }

        .equipment-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3436;
        }

        .equipment-description {
            font-size: 0.9rem;
            color: #636e72;
            margin-bottom: 1rem;
        }

        .equipment-price {
            font-size: 1.1rem;
            color: #f5a623;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .rent-button {
            display: inline-block;
            background-color: #f5a623;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .rent-button:hover {
            background-color: #e67e22;
        }

        .footer {
            background-color: rgb(231, 147, 14);
            color: white;
            padding: 2rem 5%;
            text-align: center;
        }

        @media (max-width: 768px) {
            .equipment-grid {
                grid-template-columns: 1fr;
            }
            
            .category-title {
                font-size: 1.5rem;
            }
            
            .navbar ul {
                display: none;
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

    <div class="main-content">
        <h2 class="category-title">Alat Berat Konstruksi & Perkebunan</h2>
        <div class="equipment-grid">
            <?php
            while ($alat = mysqli_fetch_assoc($result)) {
                echo '<div class="equipment-card" data-aos="fade-up">';
                echo '<img src="' . $alat['gambar'] . '" alt="' . $alat['nama'] . '" class="equipment-image">';
                echo '<div class="equipment-details">';
                echo '<h3 class="equipment-title">' . $alat['nama'] . '</h3>';
                echo '<p class="equipment-description">' . $alat['deskripsi'] . '</p>';
                echo '<p class="equipment-price">' . $alat['harga'] . '</p>';
                echo '<a href="pemesanan_alat.php?item=' . urlencode($alat['nama']) . '" class="rent-button">Sewa Sekarang</a>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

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
