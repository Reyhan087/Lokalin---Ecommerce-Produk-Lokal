<?php
session_start();
include 'config.php';

// Cek apakah user sudah login dan role penjual
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'penjual') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];

$error = "";
$success = "";

// Proses form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = mysqli_real_escape_string($sql, $_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($sql, $_POST['kategori']);
    $harga = mysqli_real_escape_string($sql, $_POST['harga']);
    $stok = mysqli_real_escape_string($sql, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($sql, $_POST['deskripsi']);
    
    // Validasi input
    if (empty($nama_produk) || empty($kategori) || empty($harga) || empty($stok)) {
        $error = "Semua field wajib diisi!";
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = "Harga harus berupa angka positif!";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Stok harus berupa angka!";
    } else {
        // Handle upload foto
        $foto_path = null;
        
        if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] == 0) {
            $foto = $_FILES['foto_produk'];
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            $file_ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            $file_size = $foto['size'];
            
            // Validasi file
            if (!in_array($file_ext, $allowed_ext)) {
                $error = "Format file tidak valid! Gunakan JPG, JPEG, PNG, atau WEBP.";
            } elseif ($file_size > 5000000) { // Max 5MB
                $error = "Ukuran file terlalu besar! Maksimal 5MB.";
            } else {
                // Buat folder jika belum ada
                $upload_dir = "uploads/produk/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Generate nama file unik
                $new_filename = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_filename;
                
                // Upload file
                if (move_uploaded_file($foto['tmp_name'], $target_file)) {
                    $foto_path = $target_file;
                } else {
                    $error = "Gagal upload foto!";
                }
            }
        }
        
        // Jika tidak ada error, simpan ke database
        if (empty($error)) {
            $query = "INSERT INTO produk (penjual_id, nama_produk, kategori, harga, stok, deskripsi, foto, created_at) 
                      VALUES ('$user_id', '$nama_produk', '$kategori', '$harga', '$stok', '$deskripsi', '$foto_path', NOW())";
            
            if (mysqli_query($sql, $query)) {
                $success = "Produk berhasil ditambahkan!";
                // Redirect setelah 2 detik
                header("refresh:2;url=dashboard_penjual.php");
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
    <title>Tambah Produk - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/tambah_produk.css?v=<?= time() ?>">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard_penjual.php">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_penjual.php">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container form-container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card">
                    <div class="form-header">
                        <h2><i class="fas fa-plus-circle"></i> Tambah Produk Baru</h2>
                        <p>Lengkapi informasi produk yang akan dijual</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                            <br><small>Mengalihkan ke dashboard...</small>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" enctype="multipart/form-data">
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-camera"></i> Foto Produk
                                <span class="text-danger">*</span>
                            </label>
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-content" id="uploadContent">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <h5>Klik atau Drag & Drop</h5>
                                    <p>JPG, JPEG, PNG, WEBP (Max. 5MB)</p>
                                </div>
                                <img id="imagePreview" class="image-preview" style="display: none;">
                                <input type="file" name="foto_produk" id="fotoInput" accept="image/*" style="display: none;">
                            </div>
                            <small class="text-muted">Foto akan membantu produk Anda lebih menarik</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-box"></i> Nama Produk
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Batik Tulis Premium" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-tags"></i> Kategori
                                <span class="text-danger">*</span>
                            </label>
                            <select name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="fashion">Fashion</option>
                                <option value="makanan">Makanan</option>
                                <option value="kerajinan">Kerajinan</option>
                                <option value="kecantikan">Kecantikan</option>
                                <option value="rumah_tangga">Rumah Tangga</option>
                                <option value="aksesoris">Aksesoris</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-money-bill-wave"></i> Harga (Rp)
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="harga" class="form-control" placeholder="350000" min="0" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-cubes"></i> Stok
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="stok" class="form-control" placeholder="10" min="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> Deskripsi Produk
                            </label>
                            <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail produk Anda..."></textarea>
                            <small class="text-muted">Opsional: Deskripsikan ukuran, bahan, cara penggunaan, dll.</small>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="dashboard_penjual.php" class="btn btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save"></i> Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/tambah_produk.js"></script>
</body>
</html>