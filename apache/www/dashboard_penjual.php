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

// Ambil statistik penjual
$query_total_produk = mysqli_query($sql, "SELECT COUNT(*) as total FROM produk WHERE penjual_id='$user_id'");
$total_produk = mysqli_fetch_assoc($query_total_produk)['total'];

$query_pending = mysqli_query($sql, "SELECT COUNT(*) as total FROM pesanan WHERE penjual_id='$user_id' AND status='pending'");
$total_pending = mysqli_fetch_assoc($query_pending)['total'];

$query_selesai = mysqli_query($sql, "SELECT COUNT(*) as total FROM pesanan WHERE penjual_id='$user_id' AND status='selesai'");
$total_selesai = mysqli_fetch_assoc($query_selesai)['total'];

$query_dibatalkan = mysqli_query($sql, "SELECT COUNT(*) as total FROM pesanan WHERE penjual_id='$user_id' AND status='dibatalkan'");
$total_dibatalkan = mysqli_fetch_assoc($query_dibatalkan)['total'];

// Ambil daftar produk milik penjual
$query_produk = mysqli_query($sql, "SELECT * FROM produk WHERE penjual_id='$user_id' ORDER BY created_at DESC");

// Ambil pesanan masuk
$query_pesanan = mysqli_query($sql, "SELECT p.*, u.nama as nama_pembeli, pr.nama_produk 
                                     FROM pesanan p 
                                     JOIN users u ON p.pembeli_id=u.id 
                                     JOIN produk pr ON p.produk_id=pr.id 
                                     WHERE p.penjual_id='$user_id' 
                                     ORDER BY p.created_at DESC 
                                     LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/dashboard_penjual.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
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
                        <a class="nav-link active" href="dashboard_penjual.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">Produk Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kelola_pesanan.php">Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Laporan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profil.php">Profil</a>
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

    <section class="hero-section-dashboard">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title"><i class="fas fa-store"></i> Dashboard Penjual</h1>
                <p class="hero-subtitle">Selamat datang, <strong><?php echo htmlspecialchars($user_nama); ?></strong></p>
                
                <div class="row stats-row g-3 mt-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card-mini">
                            <div class="stat-icon-mini bg-primary">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number-mini"><?php echo $total_produk; ?></div>
                                <div class="stat-label-mini">Total Produk</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card-mini">
                            <div class="stat-icon-mini bg-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number-mini"><?php echo $total_pending; ?></div>
                                <div class="stat-label-mini">Pesanan Pending</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card-mini">
                            <div class="stat-icon-mini bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number-mini"><?php echo $total_selesai; ?></div>
                                <div class="stat-label-mini">Pesanan Selesai</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card-mini">
                            <div class="stat-icon-mini bg-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-number-mini"><?php echo $total_dibatalkan; ?></div>
                                <div class="stat-label-mini">Dibatalkan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container main-content">
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <div class="row mb-4">
            <div class="col-12">
                <div class="quick-actions-card">
                    <h5 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="tambah_produk.php" class="action-btn">
                                <i class="fas fa-plus-circle"></i>
                                <span>Tambah Produk</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="kelola_pesanan.php" class="action-btn">
                                <i class="fas fa-clipboard-list"></i>
                                <span>Lihat Pesanan</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="#" class="action-btn">
                                <i class="fas fa-chart-line"></i>
                                <span>Laporan Penjualan</span>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="profil.php" class="action-btn">
                                <i class="fas fa-cog"></i>
                                <span>Pengaturan Toko</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="produk">
            <div class="col-12">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h5><i class="fas fa-box"></i> Produk Saya</h5>
                        <a href="tambah_produk.php" class="btn btn-add">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="80">Foto</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_produk) > 0): ?>
                                    <?php while ($produk = mysqli_fetch_assoc($query_produk)): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($produk['foto']) && file_exists($produk['foto'])): ?>
                                                <img src="<?php echo htmlspecialchars($produk['foto']); ?>" alt="Foto Produk" style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                            <?php else: ?>
                                                <div class="product-img-table">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($produk['nama_produk']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($produk['kategori'] ?? 'Umum'); ?></span>
                                        </td>
                                        <td>
                                            <strong class="text-primary">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $produk['stok'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $produk['stok']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($produk['stok'] > 0): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Habis</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit_produk.php?id=<?php echo $produk['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="hapus_produk.php?id=<?php echo $produk['id']; ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus produk ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada produk. Klik "Tambah Produk" untuk memulai.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4" id="pesanan">
            <div class="col-12">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h5><i class="fas fa-shopping-bag"></i> Pesanan Masuk</h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary active">Semua</button>
                            <button type="button" class="btn btn-sm btn-outline-warning">Pending</button>
                            <button type="button" class="btn btn-sm btn-outline-info">Dikemas</button>
                            <button type="button" class="btn btn-sm btn-outline-success">Selesai</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Produk</th>
                                    <th>Pembeli</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_pesanan) > 0): ?>
                                    <?php while ($pesanan = mysqli_fetch_assoc($query_pesanan)): ?>
                                    <tr>
                                        <td><strong>#<?php echo $pesanan['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($pesanan['nama_produk']); ?></td>
                                        <td><?php echo htmlspecialchars($pesanan['nama_pembeli']); ?></td>
                                        <td><?php echo $pesanan['jumlah']; ?>x</td>
                                        <td><strong class="text-primary">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></strong></td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'pending' => 'warning',
                                                'dikemas' => 'info',
                                                'dikirim' => 'primary',
                                                'selesai' => 'success',
                                                'dibatalkan' => 'danger'
                                            ];
                                            $class = $status_class[$pesanan['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($pesanan['status']); ?></span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($pesanan['created_at'])); ?></td>
                                        <td>
                                            <?php if ($pesanan['status'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success" title="Proses Pesanan" onclick="updateStatus(<?php echo $pesanan['id']; ?>, 'dikemas')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            <?php elseif ($pesanan['status'] == 'dikemas'): ?>
                                                <button class="btn btn-sm btn-primary" title="Kirim Pesanan" onclick="updateStatus(<?php echo $pesanan['id']; ?>, 'dikirim')">
                                                    <i class="fas fa-shipping-fast"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-info" title="Detail" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $pesanan['id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada pesanan masuk.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal Detail Pesanan -->
    <?php 
    // Reset pointer query pesanan untuk generate modal
    mysqli_data_seek($query_pesanan, 0);
    while ($pesanan = mysqli_fetch_assoc($query_pesanan)): 
    ?>
    <div class="modal fade" id="detailModal<?php echo $pesanan['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-receipt"></i> Detail Pesanan #<?php echo $pesanan['id']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-box"></i> Informasi Produk</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="120"><strong>Produk:</strong></td>
                                    <td><?php echo htmlspecialchars($pesanan['nama_produk']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah:</strong></td>
                                    <td><?php echo $pesanan['jumlah']; ?>x</td>
                                </tr>
                                <tr>
                                    <td><strong>Harga Satuan:</strong></td>
                                    <td>Rp <?php echo number_format(($pesanan['jumlah'] > 0 ? $pesanan['total_harga'] / $pesanan['jumlah'] : 0), 0, ',', '.'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Total:</strong></td>
                                    <td><strong class="text-primary">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></strong></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-user"></i> Informasi Pembeli</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="120"><strong>Nama:</strong></td>
                                    <td><?php echo htmlspecialchars($pesanan['nama_pembeli']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal:</strong></td>
                                    <td><?php echo date('d M Y, H:i', strtotime($pesanan['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <?php
                                        $status_class = [
                                            'pending' => 'warning',
                                            'dikemas' => 'info',
                                            'dikirim' => 'primary',
                                            'selesai' => 'success',
                                            'dibatalkan' => 'danger'
                                        ];
                                        $class = $status_class[$pesanan['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($pesanan['status']); ?></span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-12 mb-3">
                            <h6><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h6>
                            <div class="alert alert-light">
                                <?php echo nl2br(htmlspecialchars($pesanan['alamat_pengiriman'] ?? 'Tidak ada alamat')); ?>
                            </div>
                        </div>
                        <?php if (!empty($pesanan['catatan'])): ?>
                        <div class="col-12">
                            <h6><i class="fas fa-sticky-note"></i> Catatan Pembeli</h6>
                            <div class="alert alert-light">
                                <?php echo nl2br(htmlspecialchars($pesanan['catatan'])); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <?php if ($pesanan['status'] == 'pending'): ?>
                        <button type="button" class="btn btn-success" onclick="updateStatus(<?php echo $pesanan['id']; ?>, 'dikemas'); this.closest('.modal').querySelector('.btn-close').click();">
                            <i class="fas fa-box"></i> Proses Pesanan
                        </button>
                    <?php elseif ($pesanan['status'] == 'dikemas'): ?>
                        <button type="button" class="btn btn-primary" onclick="updateStatus(<?php echo $pesanan['id']; ?>, 'dikirim'); this.closest('.modal').querySelector('.btn-close').click();">
                            <i class="fas fa-shipping-fast"></i> Kirim Pesanan
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="footer-title">Produk Lokal Nusantara</h5>
                    <p class="text-muted">Platform e-commerce yang mendukung produk lokal Indonesia dan memberdayakan UMKM.</p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Menu Penjual</h5>
                    <ul class="footer-links">
                        <li><a href="dashboard_penjual.php">Dashboard</a></li>
                        <li><a href="#produk">Produk</a></li>
                        <li><a href="#pesanan">Pesanan</a></li>
                        <li><a href="#">Laporan</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Bantuan</h5>
                    <ul class="footer-links">
                        <li><a href="#">Panduan Penjual</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Hubungi Support</a></li>
                        <li><a href="#">Kebijakan</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope me-2"></i> seller@lokalin.id</li>
                        <li><i class="fas fa-phone me-2"></i> +62 812-3456-7890</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Yogyakarta, ID</li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="copyright-text mb-0">© 2025 Produk Lokal Nusantara. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dashboard_penjual.js"></script>
</body>
</html>