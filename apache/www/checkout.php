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

$from = isset($_GET['from']) ? $_GET['from'] : 'direct';
$items = [];
$total_harga = 0;

if ($from == 'cart') {
    // Checkout dari keranjang (multiple products)
    $query = mysqli_query($sql, "SELECT k.*, p.nama_produk, p.harga, p.stok, p.foto, p.penjual_id, u.nama as nama_toko 
                                  FROM keranjang k 
                                  JOIN produk p ON k.produk_id = p.id 
                                  JOIN users u ON p.penjual_id = u.id 
                                  WHERE k.pembeli_id='$user_id'");
    
    if (mysqli_num_rows($query) == 0) {
        header("Location: keranjang.php");
        exit();
    }
    
    while ($row = mysqli_fetch_assoc($query)) {
        $items[] = $row;
        $total_harga += $row['harga'] * $row['jumlah'];
    }
    
} else {
    // Checkout langsung (single product)
    $produk_id = isset($_GET['produk_id']) ? intval($_GET['produk_id']) : 0;
    $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
    
    if ($produk_id <= 0 || $qty <= 0) {
        header("Location: dashboard_pembeli.php");
        exit();
    }
    
    $query = mysqli_query($sql, "SELECT p.*, u.nama as nama_toko FROM produk p JOIN users u ON p.penjual_id = u.id WHERE p.id='$produk_id'");
    
    if (mysqli_num_rows($query) == 0) {
        header("Location: dashboard_pembeli.php");
        exit();
    }
    
    $produk = mysqli_fetch_assoc($query);
    
    // Validasi qty
    if ($qty > $produk['stok']) {
        $qty = $produk['stok'];
    }
    
    $produk['jumlah'] = $qty;
    $items[] = $produk;
    $total_harga = $produk['harga'] * $qty;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/checkout.css?v=<?= time() ?>">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard_pembeli.php">
                <img src="/assets/Logo.png" alt="Logo Lokalin" class="logo-navbar">
                <span class="ms-2">Lokalin</span>
            </a>
        </div>
    </nav>

    <div class="container checkout-container">
        <div class="page-header">
            <h2><i class="fas fa-check-circle"></i> Checkout</h2>
            <p>Lengkapi data pengiriman Anda</p>
        </div>

        <form method="POST" action="proses_checkout.php">
            <input type="hidden" name="from" value="<?php echo $from; ?>">
            
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="checkout-card">
                        <h5 class="card-title"><i class="fas fa-box"></i> Produk yang Dibeli</h5>
                        
                        <?php foreach ($items as $index => $item): ?>         
                        <input type="hidden" name="produk_id[]" value="<?php echo $from == 'cart' ? $item['produk_id'] : $item['id']; ?>">
                        <input type="hidden" name="penjual_id[]" value="<?php echo $item['penjual_id']; ?>">
                        <input type="hidden" name="jumlah[]" value="<?php echo $item['jumlah']; ?>">
                        <input type="hidden" name="harga_satuan[]" value="<?php echo $item['harga']; ?>">

                        <div class="order-item">
                            <div class="order-item-image">
                                <?php if (!empty($item['foto']) && file_exists($item['foto'])): ?>
                                    <img src="<?php echo $item['foto']; ?>" alt="<?php echo htmlspecialchars($item['nama_produk']); ?>">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="order-item-details">
                                <h6><?php echo htmlspecialchars($item['nama_produk']); ?></h6>
                                <p class="text-muted"><i class="fas fa-store"></i> <?php echo htmlspecialchars($item['nama_toko']); ?></p>
                                <p class="item-price">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?> x 
                                    <?php if ($from == 'direct'): ?>
                                        <span class="qty-display" id="qtyDisplay"><?php echo $item['jumlah']; ?></span>
                                    <?php else: ?>
                                        <?php echo $item['jumlah']; ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="order-item-total">
                                <?php if ($from == 'direct' && count($items) == 1): ?>
                                    <div class="qty-selector-checkout mb-3">
                                        <button type="button" class="btn-qty" onclick="updateQty('minus')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="hidden" name="jumlah_update" id="qtyInput" value="<?php echo $item['jumlah']; ?>">
                                        <span class="qty-display-large" id="qtyDisplayLarge"><?php echo $item['jumlah']; ?></span>
                                        <button type="button" class="btn-qty" onclick="updateQty('plus', <?php echo $item['stok']; ?>)">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mb-2">Stok: <?php echo $item['stok']; ?></small>
                                <?php endif; ?>
                                <p class="subtotal" id="subtotal-<?php echo $index; ?>">
                                    Rp <?php echo number_format($item['harga'] * $item['jumlah'], 0, ',', '.'); ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="checkout-card mt-4">
                        <h5 class="card-title"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h5>
                        <textarea name="alamat_pengiriman" class="form-control" rows="4" placeholder="Masukkan alamat lengkap Anda..." required></textarea>
                    </div>

                    <div class="checkout-card mt-4">
                        <h5 class="card-title"><i class="fas fa-sticky-note"></i> Catatan (Opsional)</h5>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan untuk penjual..."></textarea>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="summary-card-checkout">
                        <h5><i class="fas fa-receipt"></i> Ringkasan Pembayaran</h5>
                        <div class="summary-item">
                            <span>Total Harga</span>
                            <span class="total-price" id="totalPrice">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                        <hr>
                        <button type="submit" class="btn-confirm-order">
                            <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
                        </button>
                        <a href="<?php echo $from == 'cart' ? 'keranjang.php' : 'dashboard_pembeli.php'; ?>" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if ($from == 'direct' && count($items) == 1): ?>
        const hargaSatuan = <?php echo $items[0]['harga']; ?>;
        const maxStok = <?php echo $items[0]['stok']; ?>;

        function updateQty(action, max = maxStok) {
            const qtyInput = document.getElementById('qtyInput');
            const qtyDisplay = document.getElementById('qtyDisplay');
            const qtyDisplayLarge = document.getElementById('qtyDisplayLarge');
            let qty = parseInt(qtyInput.value);

            if (action === 'plus' && qty < max) {
                qty++;
            } else if (action === 'minus' && qty > 1) {
                qty--;
            } else {
                return;
            }

            qtyInput.value = qty;
            qtyDisplay.textContent = qty;
            qtyDisplayLarge.textContent = qty;

            // Update total
            const subtotal = hargaSatuan * qty;
            document.getElementById('subtotal-0').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('totalPrice').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        }
        <?php endif; ?>
    </script>
</body>
</html>