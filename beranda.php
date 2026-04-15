<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkasa Construction</title>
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

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('gambar/gambar_home_1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 0 20px;
            margin-top: 0;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            max-width: 800px;
            animation: fadeInUp 1s ease 0.3s;
            animation-fill-mode: both;
        }

        .btn {
            padding: 1rem 2.5rem;
            background-color: #f5a623;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 4px 15px rgba(245, 166, 35, 0.2);
            display: inline-block;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: transparent;
            border-color: #f5a623;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(245, 166, 35, 0.3);
        }

        .section {
            padding: 120px 5% 80px;
            position: relative;
            overflow: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        #about {
            background: linear-gradient(135deg, #fff 50%, #f5a623 50%);
        }

        #about .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        #about .text {
            padding: 40px 0;
        }

        #about .text h2 {
            font-size: 2.5rem;
            color: #2d3436;
            margin-bottom: 30px;
            position: relative;
        }

        #about .text h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 60px;
            height: 3px;
            background-color: #f5a623;
        }

        #about .text p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: #555;
        }

        #about .image {
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 20px 20px 60px rgba(0,0,0,0.1);
        }

        #about .image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        #about .image:hover img {
            transform: scale(1.05);
        }

        #services {
            background: #2d3436;
            color: white;
        }

        #services .container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        #services .text {
            grid-column: 1 / -1;
            text-align: center;
            margin-bottom: 40px;
        }

        #services .text h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #f5a623;
        }

        #services .service-card {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: transform 0.3s;
            text-align: center;
        }

        #services .service-card:hover {
            transform: translateY(-10px);
        }

        #services .service-card h3 {
            color: #f5a623;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        #projects {
            background: #f8f9fa;
        }

        #projects .container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        #projects .project-card {
            position: relative;
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
        }

        #projects .project-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        #projects .project-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 1.5rem;
        }

        #projects .project-card:hover .project-info {
            transform: translateY(0);
        }

        #projects .project-card:hover img {
            transform: scale(1.1);
        }

        #contact {
            background: linear-gradient(45deg, #f5a623 30%, transparent 30%);
        }

        #contact .container {
            display: flex;
            gap: 60px;
            align-items: flex-start;
        }

        #contact .contact-form {
            flex: 1;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        #contact .contact-info {
            flex: 1;
            padding: 40px 0;
        }

        #contact .contact-info h3 {
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: #2d3436;
        }

        #contact .contact-info p {
            margin-bottom: 15px;
            font-size: 1.1rem;
            color: #555;
        }

        .footer {
            background-color:rgb(231, 147, 14);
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

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section {
                padding: 80px 20px 60px;
            }

            #about .container,
            #services .container,
            #projects .container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            #about {
                background: white;
            }

            #about .image {
                height: 300px;
            }

            #services .service-card {
                margin-bottom: 20px;
            }

            #contact {
                background: #f5a623;
            }

            #contact .container {
                flex-direction: column;
            }

            #contact .contact-form,
            #contact .contact-info {
                padding: 30px;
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

    <section class="hero" data-aos="fade">
        <h1>Perkasa Construction</h1>
        <p>Membangun masa depan dengan inovasi dan kepercayaan</p>
        <a href="#about" class="btn">Pelajari Lebih Lanjut</a>
    </section>

    <section id="about" class="section">
        <div class="container">
            <div class="text" data-aos="fade-right">
                <h2>Mengenal Kami</h2>
                <p>Perkasa Construction adalah penyedia alat berat terpercaya dengan pengalaman lebih dari dua dekade.</p>
                <p>Kami menyediakan alat berat berkualitas untuk mendukung proyek konstruksi Anda, didukung oleh tim profesional yang siap memberikan solusi terbaik.</p>
                <a href="#" class="btn">Tentang Kami</a>
            </div>
            <div class="image" data-aos="fade-left">
                <img src="gambar/gambar_home_2.jpg" alt="About Us">
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <div class="text" data-aos="fade-down">
                <h2>Layanan Kami</h2>
                <p>Solusi konstruksi komprehensif untuk setiap kebutuhan.</p>
            </div>
            <div class="service-card" data-aos="fade-up">
                <h3>Penyewaan Alat Berat</h3>
                <p>Sewa alat berat terbaik untuk proyek konstruksi.</p>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                <h3>Konsultasi Proyek</h3>
                <p>Solusi perencanaan dan manajemen proyek profesional.</p>
            </div>
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <h3>Perkebunan</h3>
                <p>Layanan pengelolaan dan pemeliharaan perkebunan.</p>
            </div>
        </div>
    </section>

    <section id="projects" class="section">
        <div class="container">
            <div class="project-card" data-aos="zoom-in">
                <img src="gambar/gambar_home_3.jpg" alt="Project 1">
                <div class="project-info">
                    <h3>Gedung Bertingkat</h3>
                </div>
            </div>
            <div class="project-card" data-aos="zoom-in" data-aos-delay="100">
                <img src="gambar/gambar_home_4.jpg" alt="Project 2">
                <div class="project-info">
                    <h3>Infrastruktur Jalan & Jembatan</h3>
                </div>
            </div>
            <div class="project-card" data-aos="zoom-in" data-aos-delay="200">
                <img src="gambar/gambar_home_5.jpg" alt="Project 3">
                <div class="project-info">
                    <h3>Perkebunan</h3>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="contact-shape"></div>
        <div class="container">
            <div class="contact-form" data-aos="fade-right">
                <h2>Hubungi Kami</h2>
                <p>Siap memulai proyek baru?</p>
                <a href="kontak.php" class="btn">Mulai Diskusi</a>
            </div>
            <div class="contact-info" data-aos="fade-left">
                <h3>Informasi Kontak</h3>
                <p>Email: info@perkasa.com</p>
                <p>Telepon: +62 888-555-0123</p>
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