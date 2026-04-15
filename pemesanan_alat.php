<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php"); 
    exit();
}

$username = $_SESSION['username'];


$message = '';
$total_harga = 0;

$alat_details = [];
$sql_harga = "SELECT nama, harga, gambar, deskripsi FROM alat_berat";
$result_harga = $conn->query($sql_harga);
while ($row = $result_harga->fetch_assoc()) {
    $alat_details[$row['nama']] = [
        'harga' => (int) filter_var($row['harga'], FILTER_SANITIZE_NUMBER_INT), 
        'gambar' => $row['gambar'],
        'deskripsi' => $row['deskripsi']
    ];
}

$alat_berat = isset($_GET['item']) ? $_GET['item'] : '';
$harga = isset($alat_details[$alat_berat]) ? $alat_details[$alat_berat]['harga'] : 0;
$gambar = isset($alat_details[$alat_berat]) ? $alat_details[$alat_berat]['gambar'] : '';
$deskripsi = isset($alat_details[$alat_berat]) ? $alat_details[$alat_berat]['deskripsi'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $lokasi = $_POST['lokasi'];
    $telepon = $_POST['telepon'];
    $catatan = $_POST['catatan'];

    $total_harga = $harga * $durasi; 

    $sql = "INSERT INTO pemesanan (nama, alat_berat, durasi, tanggal_mulai, lokasi, telepon, catatan, harga, total_harga) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissssdd", $nama, $alat_berat, $durasi, $tanggal_mulai, $lokasi, $telepon, $catatan, $harga, $total_harga);

    if ($stmt->execute()) {
        $message = "Pemesanan berhasil dilakukan!";
    } else {
        $message = "Terjadi kesalahan: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Alat Berat - Perkasa Construction</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f8f9fa;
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

        .pemesanan-section {
            padding-top: 100px;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff 60%, #f5a623 40%);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
        }

        .pemesanan-form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .form-title {
            color: #2d3436;
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3436;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #f5a623;
            outline: none;
        }

        .readonly-input {
            background-color: #e9ecef;
            color: #495057; 
        }

        .btn-submit {
            background-color: #f5a623;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            display: block;
            width: 100%;
        }

        .btn-submit:hover {
            background-color: #e69516;
            transform: translateY(-2px);
        }

        .footer {
            background-color: rgb(231, 147, 14);
            color: white;
            padding: 2rem 5%;
            text-align: center;
        }

        .alat-detail {
            text-align: center;
            margin-bottom: 20px;
        }

        .alat-detail img {
            max-width: 50%;
            height: auto;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .navbar ul {
                display: none;
            }

            .container {
                padding: 20px;
            }

            .pemesanan-form {
                padding: 20px;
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

    <section class="pemesanan-section">
        <div class="container">
            <form class="pemesanan-form" action="pemesanan_alat.php?item=<?php echo urlencode($alat_berat); ?>" method="POST" data-aos="fade-up">
                <h2 class="form-title">Form Pemesanan Alat Berat</h2>
                
                <?php if (isset($message)) { echo "<p style='color: green; text-align: center;'>$message</p>"; } ?>
                
                <div class="alat-detail">
                    <h3><?php echo htmlspecialchars($alat_berat); ?></h3>
                    <img src="<?php echo htmlspecialchars($gambar); ?>" alt ="<?php echo htmlspecialchars($alat_berat); ?>">
                    <p><?php echo htmlspecialchars($deskripsi); ?></p>
                    <p>Harga: Rp. <?php echo number_format($harga, 0, ',', '.'); ?>/hari</p>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required value="<?php echo $_SESSION['username']; ?>" class="readonly-input" readonly>
                </div>

                <div class="form-group">
                    <label>Jenis Alat Berat</label>
                    <input type="text" value="<?php echo htmlspecialchars($alat_berat); ?>" class="readonly-input" readonly>
                </div>

                <div class="form-group">
                    <label for="durasi">Durasi Sewa (Hari)</label>
                    <input type="number" id="durasi" name="durasi" min="1" required onchange="updateHarga()" placeholder="Masukkan jumlah hari">
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi Penggunaan</label>
                    <textarea id="lokasi" name="lokasi" rows="3" required placeholder="Masukkan alamat lengkap lokasi penggunaan alat"></textarea>
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" required pattern="[0-9]{10,13}" placeholder="Contoh: 08123456789">
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan Tambahan</label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Tambahkan informasi atau permintaan khusus"></textarea>
                </div>

                <div class="form-group">
                    <label>Total Harga</label>
                    <input type="text" id="total_harga" name="total_harga" value="Rp. <?php echo number_format($harga, 0, ',', '.'); ?>" readonly>
                </div>

                <button type="submit" class="btn-submit">Kirim Pemesanan</button>
            </form>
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

        document.querySelector('.pemesanan-form').addEventListener('submit', function(e) {
            const tanggalMulai = new Date(document.getElementById('tanggal_mulai').value);
            const today = new Date();
            
            if (tanggalMulai < today) {
                e.preventDefault();
                alert('Tanggal mulai tidak boleh kurang dari hari ini!');
            }
        });

        function updateHarga() {
            const durasi = parseInt(document.getElementById('durasi').value);
            const hargaAlat = <?php echo json_encode($harga); ?>;
    
            if (durasi && durasi > 0) {
                const total = hargaAlat * durasi;
                document.getElementById('total_harga').value = 'Rp. ' + total.toLocaleString('id-ID');
            } else {
                document.getElementById('total_harga').value = 'Rp. 0';
            }
        }
    </script>
</body>
</html>