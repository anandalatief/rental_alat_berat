<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM pemesanan WHERE nama = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$pemesanan = [];
while ($row = $result->fetch_assoc()) {
    $pemesanan[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Saya - Perkasa Construction</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f6f8fd 0%, #f1f4f9 100%);
            color: #2d3436;
            line-height: 1.6;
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            text-transform: uppercase;
        }

        .navbar ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .container {
            max-width: 1200px;
            margin: 120px auto 40px;
            padding: 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 20px;
        }

        .page-header h2 {
            color: #f5a623;
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: #f5a623;
            border-radius: 2px;
        }

        .order-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 15px;
        }

        .detail-item {
            padding: 10px;
        }

        .detail-label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            color: #2d3436;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .empty-state i {
            font-size: 4rem;
            color: #f5a623;
            margin-bottom: 20px;
        }

        .footer {
            background-color: rgb(231, 147, 14);
            color: white;
            padding: 2rem 5%;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navbar ul {
                display: none;
            }

            .container {
                padding: 20px;
            }

            .order-details {
                grid-template-columns: 1fr;
            }
        }

        .order-card {
            position: relative;
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .edit-btn {
            position: absolute;
            bottom: 20px; 
            right: 20px;
            background-color: #f5a623;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
           display: flex;
           align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .edit-btn:hover {
            background-color: #e69516;
            transform: translateY(-2px);
        }

        .edit-btn i {
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .edit-btn {
                top: 10px;
                right: 10px;
                padding: 6px 12px;
                font-size: 14px;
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

    <div class="container">
        <div class="page-header">
            <h2>Daftar Pemesanan Saya</h2>
        </div>

        <?php if (empty($pemesanan)): ?>
            <div class="empty-state" data-aos="fade-up">
                <i class="fas fa-clipboard-list"></i>
                <p>Anda belum melakukan pemesanan.</p>
            </div>
        <?php else: ?>
            <?php foreach ($pemesanan as $index => $order): ?>
                <div class="order-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <a href="edit_pemesanan.php?id=<?php echo htmlspecialchars($order['id']); ?>" class="edit-btn">
                        <i class="fas fa-edit"></i>
                        Ubah
                    </a>
                    <div class="order-details">
                        <div class="detail-item">
                            <div class="detail-label">Alat Berat</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['alat_berat']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Durasi Sewa</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['durasi']) . ' Hari'; ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Mulai</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['tanggal_mulai']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Lokasi</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['lokasi']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Telepon</div>
                            <div class="detail-value"><?php echo htmlspecialchars($order['telepon']); ?></div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Total Harga</div>
                            <div class="detail-value">Rp. <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Perkasa Construction. All rights reserved.</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            offset: 50
        });
    </script>
</body>
</html>