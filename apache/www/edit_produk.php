<?php
session_start();
include 'config.php';

// Cek apakah user sudah login dan role penjual
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'penjual') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

// Ambil ID produk dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard_penjual.php");
    exit();
}

$produk_id = mysqli_real_escape_string($sql, $_GET['id']);

// Ambil data produk
$query = "SELECT * FROM produk WHERE id='$produk_id' AND penjual_id='$user_id'";
$result = mysqli_query($sql, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: dashboard_penjual.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Proses form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = mysqli_real_escape_string($sql, $_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($sql, $_POST['kategori']);
    $harga = mysqli_real_escape_string($sql, $_POST['harga']);
    $stok = mysqli_real_escape_string($sql, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($sql, $_POST['deskripsi']);
    
    // Validasi
    if (empty($nama_produk) || empty($kategori) || empty($harga) || empty($stok)) {
        $error = "Semua field wajib diisi!";
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = "Harga harus berupa angka positif!";
    } elseif (!is_numeric($stok) || $stok < 0) {
        $error = "Stok harus berupa angka!";
    } else {
        // Handle upload foto baru 
        $foto_path = $produk['foto']; // Keep old photo by default
        
        if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] == 0) {
            $foto = $_FILES['foto_produk'];
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            $file_ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            $file_size = $foto['size'];
            
            if (!in_array($file_ext, $allowed_ext)) {
                $error = "Format file tidak valid!";
            } elseif ($file_size > 5000000) {
                $error = "Ukuran file terlalu besar!";
            } else {
                $upload_dir = "uploads/produk/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $new_filename = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_filename;
                
                if (move_uploaded_file($foto['tmp_name'], $target_file)) {
                    // Hapus foto lama jika ada
                    if (!empty($produk['foto']) && file_exists($produk['foto'])) {
                        unlink($produk['foto']);
                    }
                    $foto_path = $target_file;
                }
            }
        }
        
        // Update database
        if (empty($error)) {
            $query = "UPDATE produk SET 
                      nama_produk='$nama_produk', 
                      kategori='$kategori', 
                      harga='$harga', 
                      stok='$stok', 
                      deskripsi='$deskripsi', 
                      foto='$foto_path',
                      updated_at=NOW() 
                      WHERE id='$produk_id' AND penjual_id='$user_id'";
            
            if (mysqli_query($sql, $query)) {
                $success = "Produk berhasil diupdate!";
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
    <title>Edit Produk - Lokalin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/tambah_produk.css">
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
                        <h2><i class="fas fa-edit"></i> Edit Produk</h2>
                        <p>Update informasi produk Anda</p>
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
                            </label>
                            <div class="upload-area" id="uploadArea">
                                <?php if (!empty($produk['foto']) && file_exists($produk['foto'])): ?>
                                    <img src="<?php echo $produk['foto']; ?>" id="imagePreview" class="image-preview">
                                    <div class="upload-content" id="uploadContent" style="display: none;">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <h5>Klik atau Drag & Drop</h5>
                                        <p>JPG, JPEG, PNG, WEBP (Max. 5MB)</p>
                                    </div>
                                <?php else: ?>
                                    <div class="upload-content" id="uploadContent">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <h5>Klik atau Drag & Drop</h5>
                                        <p>JPG, JPEG, PNG, WEBP (Max. 5MB)</p>
                                    </div>
                                    <img id="imagePreview" class="image-preview" style="display: none;">
                                <?php endif; ?>
                                <input type="file" name="foto_produk" id="fotoInput" accept="image/*" style="display: none;">
                            </div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-box"></i> Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-tags"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="fashion" <?php echo $produk['kategori'] == 'fashion' ? 'selected' : ''; ?>>Fashion</option>
                                <option value="makanan" <?php echo $produk['kategori'] == 'makanan' ? 'selected' : ''; ?>>Makanan</option>
                                <option value="kerajinan" <?php echo $produk['kategori'] == 'kerajinan' ? 'selected' : ''; ?>>Kerajinan</option>
                                <option value="kecantikan" <?php echo $produk['kategori'] == 'kecantikan' ? 'selected' : ''; ?>>Kecantikan</option>
                                <option value="rumah_tangga" <?php echo $produk['kategori'] == 'rumah_tangga' ? 'selected' : ''; ?>>Rumah Tangga</option>
                                <option value="aksesoris" <?php echo $produk['kategori'] == 'aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-money-bill-wave"></i> Harga (Rp) <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="harga" class="form-control" value="<?php echo $produk['harga']; ?>" min="0" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-cubes"></i> Stok <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="stok" class="form-control" value="<?php echo $produk['stok']; ?>" min="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> Deskripsi Produk
                            </label>
                            <textarea name="deskripsi" class="form-control" rows="5"><?php echo htmlspecialchars($produk['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <div class="d-flex gap-3 justify-content-end">
                            <a href="dashboard_penjual.php" class="btn btn-cancel">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save"></i> Update Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const uploadArea = document.getElementById('uploadArea');
        const uploadContent = document.getElementById('uploadContent');
        const fotoInput = document.getElementById('fotoInput');
        const imagePreview = document.getElementById('imagePreview');

        uploadArea.addEventListener('click', () => fotoInput.click());

        fotoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) handleFile(file);
        });

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                fotoInput.files = e.dataTransfer.files;
                handleFile(file);
            }
        });

        function handleFile(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                uploadContent.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    </script>
</body>
</html>