<?php
session_start();
include 'config.php';

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

// Get produk ID
if (!isset($_GET['id'])) {
    header("Location: dashboard_admin.php?page=produk");
    exit();
}

$produk_id = mysqli_real_escape_string($sql, $_GET['id']);

// Get produk data
$query = "SELECT p.*, u.nama as nama_penjual FROM produk p JOIN users u ON p.penjual_id = u.id WHERE p.id='$produk_id'";
$result = mysqli_query($sql, $query);

if (mysqli_num_rows($result) != 1) {
    header("Location: dashboard_admin.php?page=produk");
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = mysqli_real_escape_string($sql, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($sql, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($sql, $_POST['harga']);
    $stok = mysqli_real_escape_string($sql, $_POST['stok']);
    $kategori = mysqli_real_escape_string($sql, $_POST['kategori']);
    
    // Validasi input
    if (empty($nama_produk) || empty($harga) || empty($stok) || empty($kategori)) {
        $error = "Semua field wajib diisi!";
    } else {
        // Handle foto upload
        $foto_name = $produk['foto']; // Default: foto lama
        
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $foto_tmp = $_FILES['foto']['tmp_name'];
            $foto_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            
            if (in_array($foto_ext, $allowed)) {
                $foto_name = uniqid() . '.' . $foto_ext;
                $upload_path = 'uploads/' . $foto_name;
                
                if (move_uploaded_file($foto_tmp, $upload_path)) {
                    // Hapus foto lama jika ada
                    if ($produk['foto'] && file_exists('uploads/' . $produk['foto'])) {
                        unlink('uploads/' . $produk['foto']);
                    }
                } else {
                    $error = "Gagal upload foto!";
                }
            } else {
                $error = "Format foto tidak valid! (jpg, jpeg, png, gif)";
            }
        }
        
        if (empty($error)) {
            $update_query = "UPDATE produk SET 
                nama_produk='$nama_produk',
                deskripsi='$deskripsi',
                harga='$harga',
                stok='$stok',
                kategori='$kategori',
                foto='$foto_name',
                updated_at=NOW()
                WHERE id='$produk_id'";
            
            if (mysqli_query($sql, $update_query)) {
                $success = "Produk berhasil diupdate!";
                // Refresh data produk
                $result = mysqli_query($sql, $query);
                $produk = mysqli_fetch_assoc($result);
            } else {
                $error = "Gagal update produk: " . mysqli_error($sql);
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
    <title>Edit Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/dashboard_admin.css">
    <style>
        .edit-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .preview-img {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .card-header {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
        }
        .btn-back {
            background: #95a5a6;
            color: white;
            border: none;
        }
        .btn-back:hover {
            background: #7f8c8d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="main-content" style="margin-left: 0;">
        <div class="container mt-4">
            <div class="edit-container">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3><i class="fas fa-edit"></i> Edit Produk</h3>
                    <a href="dashboard_admin.php?page=produk" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Form Card -->
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Produk</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            <!-- Info Penjual -->
                            <div class="alert alert-info">
                                <strong><i class="fas fa-user"></i> Penjual:</strong> <?php echo $produk['nama_penjual']; ?>
                            </div>

                            <!-- Nama Produk -->
                            <div class="mb-3">
                                <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk" class="form-control" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4"><?php echo htmlspecialchars($produk['deskripsi']); ?></textarea>
                            </div>

                            <div class="row">
                                <!-- Harga -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="harga" class="form-control" value="<?php echo $produk['harga']; ?>" min="0" step="0.01" required>
                                </div>

                                <!-- Stok -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="stok" class="form-control" value="<?php echo $produk['stok']; ?>" min="0" required>
                                </div>

                                <!-- Kategori -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($produk['kategori']); ?>" required>
                                </div>
                            </div>

                            <!-- Foto -->
                            <div class="mb-3">
                                <label class="form-label">Foto Produk</label>
                                <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this)">
                                <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Kosongkan jika tidak ingin mengubah foto.</small>
                                
                                <?php if ($produk['foto']): ?>
                                    <div class="mt-2">
                                        <p class="mb-1"><strong>Foto Saat Ini:</strong></p>
                                        <img src="/uploads/<?php echo $produk['foto']; ?>" alt="Current" class="preview-img" id="current-preview">
                                    </div>
                                <?php endif; ?>
                                
                                <div id="new-preview-container" style="display: none;">
                                    <p class="mb-1 mt-2"><strong>Preview Foto Baru:</strong></p>
                                    <img src="" alt="Preview" class="preview-img" id="new-preview">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="dashboard_admin.php?page=produk" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('new-preview');
            const container = document.getElementById('new-preview-container');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                container.style.display = 'none';
            }
        }

        // Auto hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 3000);
    </script>
</body>
</html>