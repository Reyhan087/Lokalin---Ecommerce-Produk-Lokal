<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'pembeli') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];

// Ambil data keranjang
$query_cart = mysqli_query($sql, "SELECT k.*, p.nama_produk, p.harga, p.stok, p.foto, u.nama as nama_toko 
                                  FROM keranjang k 
                                  JOIN produk p ON k.produk_id = p.id 
                                  JOIN users u ON p.penjual_id = u.id 
                                  WHERE k.pembeli_id='$user_id' 
                                  ORDER BY k.created_at DESC");

$total_harga = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/keranjang.css?v=<?= time() ?>">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard_pembeli.php">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_pembeli.php">
                            <i class="fas fa-arrow-left"></i> Kembali Belanja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container cart-container">
        <div class="page-header">
            <h2><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h2>
            <p>Selamat berbelanja, <strong><?php echo htmlspecialchars($user_nama); ?></strong>!</p>
        </div>

        <?php if (mysqli_num_rows($query_cart) > 0): ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4">
                    <div class="cart-card">
                        <?php while ($item = mysqli_fetch_assoc($query_cart)): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total_harga += $subtotal;
                        ?>
                        <div class="cart-item" id="cart-item-<?php echo $item['id']; ?>">
                            <div class="cart-item-image">
                                <?php if (!empty($item['foto']) && file_exists($item['foto'])): ?>
                                    <img src="<?php echo $item['foto']; ?>" alt="<?php echo htmlspecialchars($item['nama_produk']); ?>">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-details">
                                <h5><?php echo htmlspecialchars($item['nama_produk']); ?></h5>
                                <p class="text-muted"><i class="fas fa-store"></i> <?php echo htmlspecialchars($item['nama_toko']); ?></p>
                                <p class="item-price">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                                <p class="text-muted small">Stok tersedia: <?php echo $item['stok']; ?></p>
                            </div>
                            <div class="cart-item-actions">
                                <div class="qty-selector">
                                    <button class="btn-qty" onclick="updateCartQty(<?php echo $item['id']; ?>, 'minus')">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="qty-input" id="qty-<?php echo $item['id']; ?>" value="<?php echo $item['jumlah']; ?>" readonly>
                                    <button class="btn-qty" onclick="updateCartQty(<?php echo $item['id']; ?>, 'plus', <?php echo $item['stok']; ?>)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <p class="item-subtotal">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                                <button class="btn-remove" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="summary-card">
                        <h5><i class="fas fa-receipt"></i> Ringkasan Belanja</h5>
                        <div class="summary-item">
                            <span>Total Harga</span>
                            <span class="total-price" id="totalPrice">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                        <hr>
                        <a href="checkout.php?from=cart" class="btn-checkout">
                            <i class="fas fa-check-circle"></i> Checkout
                        </a>
                        <a href="dashboard_pembeli.php" class="btn-continue">
                            <i class="fas fa-arrow-left"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Keranjang Belanja Kosong</h3>
                <p>Yuk mulai belanja produk lokal favorit kamu!</p>
                <a href="dashboard_pembeli.php" class="btn-shop">
                    <i class="fas fa-store"></i> Mulai Belanja
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/keranjang.js"></script>
</body>
</html>