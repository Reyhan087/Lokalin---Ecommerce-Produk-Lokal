<?php
$sql = mysqli_connect("dbserver", "root", "rootpass123", "appdb");

if (!$sql) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokalin - Produk Lokal Nusantara </title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/landingpage.css">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="belanja.php">Belanja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Produk Lokal Nusantara</h1>
                <p class="hero-subtitle">Bangga Menggunakan Produk Indonesia</p>
                <p class="hero-description">Temukan berbagai produk lokal berkualitas tinggi dari seluruh Indonesia</p>
                <div class="hero-buttons">
                    <a href="#kategori" class="btn btn-primary btn-lg">Belanja Sekarang</a>
                    <a href="#tentang" class="btn btn-outline-light btn-lg">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="/assets/keragamanbudaya.jpeg" alt="Produk Lokal" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <div class="section-header mb-4">
                        <h2 class="section-title">Tentang Kami</h2>
                        <div class="title-divider"></div>
                    </div>
                    <p class="text-muted">Kami adalah platform e-commerce yang berfokus pada produk lokal Indonesia. Misi kami adalah mendukung UMKM dan pengrajin lokal dengan menyediakan platform yang mudah diakses untuk memasarkan produk mereka.</p>
                    <p class="text-muted">Setiap produk yang kami jual dipilih dengan cermat untuk memastikan kualitas terbaik dan keaslian produk lokal Indonesia.</p>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> 100% Produk Lokal Original</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Mendukung UMKM Indonesia</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Kualitas Terjamin</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Harga Bersaing</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="kategori" class="section-padding bg-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Kategori Produk</h2>
                <div class="title-divider mx-auto"></div>
                <p class="text-muted mt-3">Jelajahi berbagai kategori produk lokal pilihan</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/batik.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Fashion</h3>
                                <p class="category-desc">Pakaian & Aksesoris</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/makanantradisional.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Makanan</h3>
                                <p class="category-desc">Kuliner Nusantara</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/kerajinantangan.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Kerajinan</h3>
                                <p class="category-desc">Handmade Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/kecantikan.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Kecantikan</h3>
                                <p class="category-desc">Skincare & Produk Herbal</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/rumahtangga.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Rumah Tangga</h3>
                                <p class="category-desc">Perlengkapan Rumah</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card">
                        <div class="category-image" style="background-image: url(/assets/aksesoristradisional.jpeg);">
                            <div class="category-overlay">
                                <h3 class="category-title">Aksesoris</h3>
                                <p class="category-desc">Aksesoris Tradisional</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="section-padding">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Mengapa Memilih Kami?</h2>
                <div class="title-divider mx-auto"></div>
                <p class="text-muted mt-3">Kemudahan dan keamanan berbelanja produk lokal</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h4 class="feature-title">Gratis Ongkir</h4>
                        <p class="feature-desc">Gratis ongkos kirim untuk pembelian minimal Rp 100.000</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Pembayaran Aman</h4>
                        <p class="feature-desc">Sistem pembayaran terenkripsi dan terpercaya</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <h4 class="feature-title">Garansi Uang Kembali</h4>
                        <p class="feature-desc">Jaminan 100% uang kembali jika produk tidak sesuai</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="feature-title">Customer Support 24/7</h4>
                        <p class="feature-desc">Tim support kami siap membantu kapan saja</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4 class="feature-title">Produk Original</h4>
                        <p class="feature-desc">Semua produk dijamin 100% original dan berkualitas</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="feature-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h4 class="feature-title">Harga Terbaik</h4>
                        <p class="feature-desc">Harga kompetitif dengan promo menarik setiap bulan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <section id="kontak" class="section-padding bg-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title">Hubungi Kami</h2>
                <div class="title-divider mx-auto"></div>
                <p class="text-muted mt-3">Punya pertanyaan? Kami siap membantu Anda</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Alamat</h5>
                            <p class="text-muted">Yogyakarta, Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Telepon</h5>
                            <p class="text-muted">+62 812-3456-7890</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Email</h5>
                            <p class="text-muted">info@lokalin.id</p>
                        </div>
                    </div>
                    
                    <div class="contact-social-links">
                        <a href="#" class="contact-social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="contact-social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="contact-social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="contact-social-icon"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <form class="contact-form-minimalist">
                        <div class="mb-4">
                            <input type="text" class="form-control" placeholder="Nama Anda" required>
                        </div>
                        <div class="mb-4">
                            <input type="email" class="form-control" placeholder="Email Anda" required>
                        </div>
                        <div class="mb-4">
                            <textarea class="form-control" rows="6" placeholder="Pesan Anda" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="#home">Home</a></li>
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#kategori">Kategori</a></li>
                        <li><a href="#fitur">Fitur</a></li>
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
    <script src="/js/landingpage.js"></script>
    
</body>
</html>