<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../admin/index.php');
    exit;
}

require '../koneksi.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // validasi input
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        // cek email - sudah di pakai atau belum
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Email sudah terdaftar, gunakan email lain!';
        } else {
            // simpan user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "sss", $name, $email, $hash);
            mysqli_stmt_execute($stmt2);

            $success = 'Registrasi berhasil! Silakan login.';
            header("Location: login.php");
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>
    <div class="container">
        <div class="card">
            <h2>Register</h2>
            <p>Buat aku untuk user (kasir)</p>
            <form method="post">
                <div class="form-group">
                    <label for="">Name</label>
                    <input type="text" name="name" id="">
                </div>
                <div class="form-group">
                    <label for="">Email</label>
                    <input type="email" name="email" id="">
                </div>
                <div class="form-group">
                    <label for="">Password</label>
                    <input type="password" name="password" id="">
                </div>
                <div class="form-group">
                    <label for="">Konfirmasi password</label>
                    <input type="password" name="confirm" id="">
                </div>
                <button type="submit">Regist</button>
            </form>
        </div>
    </div>
</body>

</html>