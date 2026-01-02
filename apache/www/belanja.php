<?php
session_start();
include 'config.php';

// TIDAK CEK LOGIN - Siapa aja bisa akses
$is_logged_in = isset($_SESSION['user_id']);
$user_nama = $is_logged_in ? $_SESSION['user_nama'] : 'Guest';

// Ambil daftar produk yang tersedia
$query_produk = mysqli_query($sql, "SELECT p.*, u.nama as nama_toko FROM produk p JOIN users u ON p.penjual_id=u.id WHERE p.stok > 0 ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/dashboard_pembeli.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="belanja.php">Belanja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kontak">Kontak</a>
                    </li>
                    <?php if ($is_logged_in): ?>
                        <?php if ($_SESSION['user_role'] == 'pembeli'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="keranjang.php" id="cartBtn">
                                    <i class="fas fa-shopping-cart"></i>
                                    <span class="badge bg-danger" id="cartCount">0</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="pesanan_saya.php">Pesanan</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link btn-logout-nav" href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn-logout-nav" href="login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section-dashboard" style="min-height: 40vh; padding: 150px 0 80px;">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Belanja Produk Lokal</h1>
                <p class="hero-subtitle">Temukan produk lokal terbaik dari seluruh Indonesia</p>
            </div>
        </div>
    </section>

    <div class="container main-content">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="filter-sidebar">
                    <h5 class="filter-title">
                        <i class="fas fa-filter"></i> Filter Produk
                    </h5>

                    <div class="filter-section">
                        <h6>Kategori</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="fashion" id="catFashion">
                            <label class="form-check-label" for="catFashion">Fashion</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="makanan" id="catMakanan">
                            <label class="form-check-label" for="catMakanan">Makanan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="kerajinan" id="catKerajinan">
                            <label class="form-check-label" for="catKerajinan">Kerajinan</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="kecantikan" id="catKecantikan">
                            <label class="form-check-label" for="catKecantikan">Kecantikan</label>
                        </div>
                    </div>

                    <div class="filter-section">
                        <h6>Range Harga</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="all" id="priceAll" checked>
                            <label class="form-check-label" for="priceAll">Semua Harga</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="0-100000" id="price1">
                            <label class="form-check-label" for="price1">Di bawah Rp 100rb</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="100000-500000" id="price2">
                            <label class="form-check-label" for="price2">Rp 100rb - 500rb</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="500000-1000000" id="price3">
                            <label class="form-check-label" for="price3">Rp 500rb - 1jt</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="1000000-99999999" id="price4">
                            <label class="form-check-label" for="price4">Di atas Rp 1jt</label>
                        </div>
                    </div>

                    <button class="btn btn-reset w-100" id="resetFilter">
                        <i class="fas fa-redo"></i> Reset Filter
                    </button>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="products-toolbar">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="toolbar-left mb-2">
                            <span class="text-muted">Menampilkan <strong id="productCount"><?php echo mysqli_num_rows($query_produk); ?></strong> produk</span>
                        </div>
                        <div class="toolbar-right mb-2">
                            <div class="input-group search-box">
                                <input type="text" class="form-control" placeholder="Cari produk..." id="searchInput">
                                <button class="btn btn-search" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <select class="form-select ms-2" id="sortSelect">
                                <option value="default">Urutkan</option>
                                <option value="name-asc">Nama A-Z</option>
                                <option value="name-desc">Nama Z-A</option>
                                <option value="price-asc">Harga Terendah</option>
                                <option value="price-desc">Harga Tertinggi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row" id="productsContainer">
                    <?php if (mysqli_num_rows($query_produk) > 0): ?>
                        <?php while ($produk = mysqli_fetch_assoc($query_produk)): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="product-card">
                                <div class="product-image">
                                    <?php if (!empty($produk['foto']) && file_exists($produk['foto'])): ?>
                                        <img src="<?php echo $produk['foto']; ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="product-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="product-badge">Baru</span>
                                </div>
                                <div class="product-info">
                                    <div class="product-category">Produk Lokal</div>
                                    <h5 class="product-title"><?php echo htmlspecialchars($produk['nama_produk']); ?></h5>
                                    <div class="product-rating">
                                        <span class="stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </span>
                                        <span class="rating-count">(4.5)</span>
                                    </div>
                                    <div class="product-price">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></div>
                                    <div class="product-location">
                                        <i class="fas fa-store"></i>
                                        <span><?php echo htmlspecialchars($produk['nama_toko']); ?></span>
                                    </div>
                                    <div class="product-stock">
                                        <i class="fas fa-box"></i> Stok: <?php echo $produk['stok']; ?>
                                    </div>
                                    <div class="product-actions">
                                        <?php if ($is_logged_in && $_SESSION['user_role'] == 'pembeli'): ?>
                                            <!-- User sudah login sebagai pembeli -->
                                            <a href="checkout.php?produk_id=<?php echo $produk['id']; ?>&qty=1" class="btn-buy-now">
                                                <i class="fas fa-shopping-bag"></i> Beli
                                            </a>
                                            <button class="btn-add-to-cart" onclick="addToCart(<?php echo $produk['id']; ?>)">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        <?php else: ?>
                                            <!-- User belum login atau bukan pembeli -->
                                            <a href="login.php?redirect=checkout&produk_id=<?php echo $produk['id']; ?>&qty=1" class="btn-buy-now">
                                                <i class="fas fa-shopping-bag"></i> Beli
                                            </a>
                                            <button class="btn-add-to-cart" onclick="alertLogin()">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> Belum ada produk tersedia saat ini.
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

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
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="belanja.php">Belanja</a></li>
                        <li><a href="index.php#tentang">Tentang</a></li>
                        <li><a href="index.php#kontak">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Kategori</h5>
                    <ul class="footer-links">
                        <li><a href="#">Fashion</a></li>
                        <li><a href="#">Makanan</a></li>
                        <li><a href="#">Kerajinan</a></li>
                        <li><a href="#">Kecantikan</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope me-2"></i> info@lokalin.id</li>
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
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('mainNavbar').classList.add('scrolled');
            } else {
                document.getElementById('mainNavbar').classList.remove('scrolled');
            }
        });

        <?php if ($is_logged_in && $_SESSION['user_role'] == 'pembeli'): ?>
        // Load cart count on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadCartCount();
        });

        function loadCartCount() {
            fetch('get_cart_count.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('cartCount').textContent = data.count;
                })
                .catch(error => console.error('Error:', error));
        }

        function addToCart(produkId) {
            fetch('tambah_keranjang.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'produk_id=' + produkId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCartCount();
                    alert('✓ Produk berhasil ditambahkan ke keranjang!');
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan!');
            });
        }
        <?php else: ?>
        function alertLogin() {
            alert('Silakan login terlebih dahulu untuk menambahkan ke keranjang!');
            window.location.href = 'login.php';
        }
        <?php endif; ?>
    </script>
</body>
</html>