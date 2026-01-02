<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'penjual') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];

// Filter status
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Query pesanan
$query = "SELECT p.*, u.nama as nama_pembeli, pr.nama_produk, pr.foto 
          FROM pesanan p 
          JOIN users u ON p.pembeli_id = u.id 
          JOIN produk pr ON p.produk_id = pr.id 
          WHERE p.penjual_id='$user_id'";

if ($status_filter != 'all') {
    $query .= " AND p.status='$status_filter'";
}

$query .= " ORDER BY p.created_at DESC";
$result = mysqli_query($sql, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/pesanan.css?v=<?= time() ?>">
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
                            <i class="fas fa-arrow-left"></i> Dashboard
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

    <div class="container order-container">
        <div class="page-header">
            <h2><i class="fas fa-clipboard-list"></i> Kelola Pesanan</h2>
            <p>Toko <strong><?php echo htmlspecialchars($user_nama); ?></strong></p>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <div class="filter-tabs">
            <a href="kelola_pesanan.php?status=all" class="filter-tab <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                Semua
            </a>
            <a href="kelola_pesanan.php?status=pending" class="filter-tab <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">
                Pending
            </a>
            <a href="kelola_pesanan.php?status=dikemas" class="filter-tab <?php echo $status_filter == 'dikemas' ? 'active' : ''; ?>">
                Dikemas
            </a>
            <a href="kelola_pesanan.php?status=dikirim" class="filter-tab <?php echo $status_filter == 'dikirim' ? 'active' : ''; ?>">
                Dikirim
            </a>
            <a href="kelola_pesanan.php?status=selesai" class="filter-tab <?php echo $status_filter == 'selesai' ? 'active' : ''; ?>">
                Selesai
            </a>
        </div>

        <!-- Orders List -->
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="orders-list">
                <?php while ($order = mysqli_fetch_assoc($result)): 
                    $status_class = [
                        'pending' => 'warning',
                        'dikemas' => 'info',
                        'dikirim' => 'primary',
                        'selesai' => 'success',
                        'dibatalkan' => 'danger'
                    ];
                    $badge_class = $status_class[$order['status']] ?? 'secondary';
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Order #<?php echo $order['id']; ?></span>
                            <span class="order-date"><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></span>
                        </div>
                        <span class="badge bg-<?php echo $badge_class; ?>"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div class="order-body">
                        <div class="order-image">
                            <?php if (!empty($order['foto']) && file_exists($order['foto'])): ?>
                                <img src="<?php echo $order['foto']; ?>" alt="<?php echo htmlspecialchars($order['nama_produk']); ?>">
                            <?php else: ?>
                                <div class="image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="order-details">
                            <h5><?php echo htmlspecialchars($order['nama_produk']); ?></h5>
                            <p class="text-muted"><i class="fas fa-user"></i> <?php echo htmlspecialchars($order['nama_pembeli']); ?></p>
                            <p class="order-qty">Jumlah: <?php echo $order['jumlah']; ?>x @ Rp <?php echo number_format($order['harga_satuan'], 0, ',', '.'); ?></p>
                            <p class="order-total">Total: <strong>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></strong></p>
                        </div>
                    </div>
                    <div class="order-footer">
                        <p class="order-address"><i class="fas fa-map-marker-alt"></i> <?php echo nl2br(htmlspecialchars($order['alamat_pengiriman'])); ?></p>
                        <?php if (!empty($order['catatan'])): ?>
                            <p class="order-note"><i class="fas fa-sticky-note"></i> <?php echo htmlspecialchars($order['catatan']); ?></p>
                        <?php endif; ?>
                        
                        <div class="order-actions">
                            <?php if ($order['status'] == 'pending'): ?>
                                <button class="btn btn-success btn-sm" onclick="updateStatus(<?php echo $order['id']; ?>, 'dikemas')">
                                    <i class="fas fa-box"></i> Proses Pesanan
                                </button>
                            <?php elseif ($order['status'] == 'dikemas'): ?>
                                <button class="btn btn-primary btn-sm" onclick="updateStatus(<?php echo $order['id']; ?>, 'dikirim')">
                                    <i class="fas fa-shipping-fast"></i> Kirim Pesanan
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-order">
                <i class="fas fa-inbox"></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Pesanan <?php echo $status_filter != 'all' ? ucfirst($status_filter) : ''; ?> akan muncul di sini.</p>
                <a href="dashboard_penjual.php" class="btn-shop">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus(orderId, newStatus) {
            const statusText = {
                'dikemas': 'Proses pesanan ini?',
                'dikirim': 'Kirim pesanan ini?'
            };

            if (!confirm(statusText[newStatus] || 'Update status pesanan?')) return;

            fetch('update_status_pesanan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'order_id=' + orderId + '&status=' + newStatus
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Status pesanan berhasil diupdate!');
                    location.reload();
                } else {
                    alert('✗ ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan!');
            });
        }
    </script>
</body>
</html>