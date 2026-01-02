<?php
session_start();
include 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($sql, $_POST['nama']);
    $email = mysqli_real_escape_string($sql, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $telepon = mysqli_real_escape_string($sql, $_POST['telepon']);
    $role = mysqli_real_escape_string($sql, $_POST['role']);
    
    // Validasi input
    if (empty($nama) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (!in_array($role, ['penjual', 'pembeli'])) {
        $error = "Role tidak valid!";
    } else {
        // Cek apakah email sudah terdaftar
        $check_email = mysqli_query($sql, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert data user
            $query = "INSERT INTO users (nama, email, password, telepon, role, created_at) 
                      VALUES ('$nama', '$email', '$hashed_password', '$telepon', '$role', NOW())";
            
            if (mysqli_query($sql, $query)) {
                $success = "Registrasi berhasil! Silakan login sebagai $role.";
                header("refresh:2;url=login.php");
            } else {
                $error = "Terjadi kesalahan: " . mysqli_error($sql);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/register.css?v=2.0">
</head>
<body>
    <div class="register-container">
        <h2 class="register-title">Create Account</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <select name="role" class="form-control" required>
                    <option value="">Daftar Sebagai</option>
                    <option value="pembeli">Pembeli</option>
                    <option value="penjual">Penjual</option>
                </select>
            </div>
            
            <div class="form-group">
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <input type="text" name="telepon" class="form-control" placeholder="Nomor Telepon" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Password (min. 6 karakter)" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Password" required>
            </div>
            
            <button type="submit" class="btn-register">REGISTER</button>
        </form>
        
        <div class="register-footer">
            <span>Already have an account?</span>
            <a href="login.php">Login</a>
        </div>
        
        <div class="back-home">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>