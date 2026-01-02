<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $nama = mysqli_real_escape_string($sql, $_POST['nama']);
    $email = mysqli_real_escape_string($sql, $_POST['email']);
    
    // Cek apakah email sudah digunakan user lain
    $check_email = mysqli_query($sql, "SELECT id FROM users WHERE email='$email' AND id != '$user_id'");
    if (mysqli_num_rows($check_email) > 0) {
        header("Location: profil.php?error=email");
        exit();
    }
    
    // Handle upload foto profil
    $foto_path = '';
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto_profil']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['foto_profil']['size'];
        
        // Validasi tipe dan ukuran file
        if (in_array($filetype, $allowed) && $filesize <= 2097152) { // 2MB
            $upload_dir = 'uploads/profil/';
            
            // Buat folder jika belum ada
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate nama file unik
            $new_filename = 'profil_' . $user_id . '_' . time() . '.' . $filetype;
            $foto_path = $upload_dir . $new_filename;
            
            // Upload file
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $foto_path)) {
                // Hapus foto lama jika ada
                $old_foto = mysqli_fetch_assoc(mysqli_query($sql, "SELECT foto_profil FROM users WHERE id='$user_id'"))['foto_profil'];
                if (!empty($old_foto) && file_exists($old_foto)) {
                    unlink($old_foto);
                }
            } else {
                header("Location: profil.php?error=upload");
                exit();
            }
        } else {
            header("Location: profil.php?error=upload");
            exit();
        }
    }
    
    // Handle update password
    $password_update = '';
    if (!empty($_POST['password_lama']) && !empty($_POST['password_baru'])) {
        $password_lama = $_POST['password_lama'];
        $password_baru = $_POST['password_baru'];
        $password_konfirmasi = $_POST['password_konfirmasi'];
        
        // Ambil password lama dari database
        $user_data = mysqli_fetch_assoc(mysqli_query($sql, "SELECT password FROM users WHERE id='$user_id'"));
        
        // Verifikasi password lama
        if (password_verify($password_lama, $user_data['password'])) {
            // Cek apakah password baru dan konfirmasi sama
            if ($password_baru === $password_konfirmasi && strlen($password_baru) >= 6) {
                $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                $password_update = ", password='$password_hash'";
            } else {
                header("Location: profil.php?error=password");
                exit();
            }
        } else {
            header("Location: profil.php?error=password");
            exit();
        }
    }
    
    // Update data user
    if (!empty($foto_path)) {
        $query = "UPDATE users SET nama='$nama', email='$email', foto_profil='$foto_path' $password_update WHERE id='$user_id'";
    } else {
        $query = "UPDATE users SET nama='$nama', email='$email' $password_update WHERE id='$user_id'";
    }
    
    if (mysqli_query($sql, $query)) {
        // Update session
        $_SESSION['user_nama'] = $nama;
        $_SESSION['user_email'] = $email;
        
        header("Location: profil.php?success=update");
    } else {
        header("Location: profil.php?error=update");
    }
    exit();
}

// Jika bukan POST request, redirect ke profil
header("Location: profil.php");
exit();
?>