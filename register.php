<?php
include 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_user = $_POST['nama_user'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql_check = "SELECT * FROM user WHERE username = ? OR email = ?";
    $stmt_check = mysqli_prepare($conn, $sql_check);
    mysqli_stmt_bind_param($stmt_check, 'ss', $username, $email);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (mysqli_num_rows($result_check) > 0) {
        echo '<div class="message error">';
        echo "Username atau email sudah terdaftar. Silakan coba dengan yang lain.";
        echo '</div>';
    } else {
        $sql = "INSERT INTO user (nama_user, username, password, email) 
                VALUES (?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'ssss', $nama_user, $username, $password, $email);

        if (mysqli_stmt_execute($stmt)) {
            echo '<div class="message success">';
            echo "Registrasi berhasil! <a href='login.php'>Login di sini</a>";
            echo '</div>';
        } else {
            echo '<div class="message error">';
            echo "Terjadi kesalahan: " . mysqli_error($conn);
            echo '</div>';
        }
    }

    mysqli_close($conn);  
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <script>
        function hideMessage() {
            setTimeout(function() {
                var messageDiv = document.getElementById('message');
                messageDiv.style.display = 'none';
            }, 5000);
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Register Akun</h2>
        
        <?php if (isset($message)): ?>
            <div id="message" class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <script>
                hideMessage();
            </script>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <label for="nama_user">Nama Lengkap</label>
            <input type="text" id="nama_user" name="nama_user" required>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>
