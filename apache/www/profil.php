<?php
session_start();
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Ambil data user dari database
$query = mysqli_query($sql, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);

// Handle success message
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/profil.css?v=<?= time() ?>">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo $user_role == 'penjual' ? 'dashboard_penjual.php' : 'dashboard_pembeli.php'; ?>">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($user_role == 'pembeli'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_pembeli.php">Belanja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pesanan_saya.php">Pesanan Saya</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_penjual.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kelola_pesanan.php">Pesanan</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link active" href="profil.php">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-logout-nav" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="profile-sidebar">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <?php if (!empty($user['foto_profil']) && file_exists($user['foto_profil'])): ?>
                                <img src="<?php echo htmlspecialchars($user['foto_profil']); ?>" alt="Foto Profil" id="previewAvatar">
                            <?php else: ?>
                                <i class="fas fa-user"></i>
                            <?php endif; ?>
                        </div>
                        <h5 class="profile-name"><?php echo htmlspecialchars($user['nama']); ?></h5>
                        <p class="profile-role">
                            <?php 
                            $role_badge = [
                                'pembeli' => '<span class="badge bg-primary">Pembeli</span>',
                                'penjual' => '<span class="badge bg-success">Penjual</span>',
                                'admin' => '<span class="badge bg-danger">Admin</span>'
                            ];
                            echo $role_badge[$user['role']];
                            ?>
                        </p>
                    </div>
                    
                    <div class="profile-stats">
                        <div class="stat-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <small>Bergabung Sejak</small>
                                <strong><?php echo date('d M Y', strtotime($user['created_at'])); ?></strong>
                            </div>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <small>Email</small>
                                <strong><?php echo htmlspecialchars($user['email']); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <?php if ($success == 'update'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> Profil berhasil diupdate!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error == 'upload'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> Gagal upload foto. Pastikan format JPG, JPEG, PNG dan ukuran maksimal 2MB.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error == 'email'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> Email sudah digunakan oleh user lain.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error == 'password'): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> Password lama tidak sesuai.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="profile-card">
                    <h5 class="card-title">
                        <i class="fas fa-user-edit"></i> Edit Profil
                    </h5>
                    
                    <form method="POST" action="update_profil.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Foto Profil</label>
                                <div class="upload-area">
                                    <input type="file" name="foto_profil" id="fotoInput" accept="image/*" class="d-none">
                                    <label for="fotoInput" class="upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Klik untuk upload foto</span>
                                        <small>JPG, JPEG, PNG (Max 2MB)</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>

                            <div class="col-12">
                                <hr class="my-4">
                                <h6 class="mb-3">Ubah Password</h6>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="password_lama" class="form-control" placeholder="Kosongkan jika tidak ingin ubah">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_konfirmasi" class="form-control" placeholder="Ketik ulang password baru">
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="<?php echo $user_role == 'penjual' ? 'dashboard_penjual.php' : 'dashboard_pembeli.php'; ?>" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="profile-card mt-4">
                    <h5 class="card-title">
                        <i class="fas fa-shield-alt"></i> Keamanan Akun
                    </h5>
                    <div class="security-info">
                        <div class="security-item">
                            <i class="fas fa-lock"></i>
                            <div>
                                <strong>Password</strong>
                                <p>Terakhir diubah: <?php echo date('d M Y', strtotime($user['updated_at'])); ?></p>
                            </div>
                        </div>
                        <div class="security-item">
                            <i class="fas fa-sign-in-alt"></i>
                            <div>
                                <strong>Aktivitas Login</strong>
                                <p>Login terakhir: Hari ini</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="copyright-text mb-0">© 2025 Produk Lokal Nusantara. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/profil.js"></script>
</body>
</html>