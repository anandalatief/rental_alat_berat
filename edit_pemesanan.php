<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id_pemesanan = isset($_GET['id']) ? $_GET['id'] : '';

include 'config.php';

$sql = "SELECT * FROM pemesanan WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pemesanan);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Pesanan tidak ditemukan.";
    exit();
}

$pemesanan = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update') {
            $nama = $_POST['nama'];
            $alat_berat = $_POST['alat_berat'];
            $durasi = $_POST['durasi'];
            $tanggal_mulai = $_POST['tanggal_mulai'];
            $lokasi = $_POST['lokasi'];
            $telepon = $_POST['telepon'];
            $catatan = $_POST['catatan'];

            $harga_alat = (int) filter_var($pemesanan['harga'], FILTER_SANITIZE_NUMBER_INT);
            $total_harga = $harga_alat * $durasi;

            $sql_update = "UPDATE pemesanan SET nama=?, alat_berat=?, durasi=?, tanggal_mulai=?, lokasi=?, telepon=?, catatan=?, total_harga=? WHERE id=?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssissssdi", $nama, $alat_berat, $durasi, $tanggal_mulai, $lokasi, $telepon, $catatan, $total_harga, $id_pemesanan);

            if ($stmt_update->execute()) {
                header("Location: pemesanan_saya.php");
                exit();
            } else {
                echo "Terjadi kesalahan: " . $stmt_update->error;
            }

            $stmt_update->close();
        } elseif ($_POST['action'] === 'cancel') {
            // Handle order cancellation
            $sql_delete = "DELETE FROM pemesanan WHERE id = ?";
            $stmt_delete = $conn->prepare($sql_delete);
            $stmt_delete->bind_param("i", $id_pemesanan);
            
            if ($stmt_delete->execute()) {
                header("Location: pemesanan_saya.php?status=cancelled");
                exit();
            } else {
                echo "Terjadi kesalahan saat membatalkan pesanan: " . $stmt_delete->error;
            }
            
            $stmt_delete->close();
        }
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemesanan - Perkasa Construction</title>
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

        .navbar ul li a:hover {
            color: #f5a623;
        }

        .container {
            max-width: 600px;
            margin: 100px auto 0; 
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #f5a623;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .readonly-input {
            background-color: #e9ecef;
            color: #495057;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .update-btn {
            flex: 2;
            padding: 10px;
            background-color: #f5a623;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .cancel-btn {
            flex: 1;
            padding: 10px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .update-btn:hover {
            background-color: #e59400;
        }

        .cancel-btn:hover {
            background-color: #c82333;
        }

        .footer {
            background-color: rgb(231, 147, 14);
            color: white;
            padding: 2rem 5%;
            text-align: center;
            margin-top: 40px;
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
            <li><a href="register.php">Register</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Edit Pemesanan</h2>
        <form method="POST" action="" id="pesananForm">
            <input type="hidden" name="action" id="formAction" value="update">
            
            <label for="nama">Nama Pemesan</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($pemesanan['nama']); ?>" class="readonly-input" readonly required>

            <label for="alat_berat">Alat Berat</label>
            <input type="text" id="alat_berat" name="alat_berat" value="<?php echo htmlspecialchars($pemesanan['alat_berat']); ?>" class="readonly-input" readonly required>

            <label for="durasi">Durasi Sewa (Hari)</label>
            <input type="number" id="durasi" name="durasi" value="<?php echo htmlspecialchars($pemesanan['durasi']); ?>" required>

            <label for="tanggal_mulai">Tanggal Mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo htmlspecialchars($pemesanan['tanggal_mulai']); ?>" required>

            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($pemesanan['lokasi']); ?>" required>

            <label for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($pemesanan['telepon']); ?>" required>

            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="4"><?php echo htmlspecialchars($pemesanan['catatan']); ?></textarea>

            <div class="button-group">
                <button type="submit" class="update-btn" onclick="setAction('update')">Perbarui Pemesanan</button>
                <button type="button" class="cancel-btn" onclick="confirmCancel()">Batalkan Pesanan</button>
            </div>
        </form>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Perkasa Construction. All rights reserved.</p>
    </footer>

    <script>
        function setAction(action) {
            document.getElementById('formAction').value = action;
        }

        function confirmCancel() {
            if (confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
                document.getElementById('formAction').value = 'cancel';
                document.getElementById('pesananForm').submit();
            }
        }
    </script>
</body>
</html>