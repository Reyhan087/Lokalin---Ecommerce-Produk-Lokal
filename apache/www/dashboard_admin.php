<?php
session_start();
include 'config.php';

// Cek apakah user sudah login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Delete User - WITH CASCADE DELETE
if (isset($_GET['delete_user'])) {
    $user_id = intval($_GET['delete_user']);
    
    // Cegah admin menghapus dirinya sendiri
    if ($user_id == $_SESSION['user_id']) {
        header("Location: dashboard_admin.php?page=users&error=self_delete");
        exit();
    }
    
    // Mulai transaksi untuk memastikan semua atau tidak sama sekali
    mysqli_begin_transaction($sql);
    
    try {
        // 1. Hapus semua pesanan dimana user sebagai pembeli atau penjual
        mysqli_query($sql, "DELETE FROM pesanan WHERE pembeli_id='$user_id' OR penjual_id='$user_id'");
        
        // 2. Hapus semua item di keranjang user
        mysqli_query($sql, "DELETE FROM keranjang WHERE pembeli_id='$user_id'");
        
        // 3. Hapus semua produk yang dijual user (jika penjual)
        // Tapi sebelumnya, hapus dulu keranjang yang berisi produk tersebut
        $produk_ids = [];
        $result = mysqli_query($sql, "SELECT id FROM produk WHERE penjual_id='$user_id'");
        while ($row = mysqli_fetch_assoc($result)) {
            $produk_ids[] = $row['id'];
        }
        
        if (!empty($produk_ids)) {
            $ids_string = implode(',', $produk_ids);
            mysqli_query($sql, "DELETE FROM keranjang WHERE produk_id IN ($ids_string)");
        }
        
        mysqli_query($sql, "DELETE FROM produk WHERE penjual_id='$user_id'");
        
        // 4. Baru hapus user
        mysqli_query($sql, "DELETE FROM users WHERE id='$user_id'");
        
        // Commit transaksi
        mysqli_commit($sql);
        
        header("Location: dashboard_admin.php?page=users&success=delete");
        exit();
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($sql);
        header("Location: dashboard_admin.php?page=users&error=delete_failed");
        exit();
    }
}

// Handle Delete Produk - WITH CASCADE DELETE
if (isset($_GET['delete_produk'])) {
    $produk_id = intval($_GET['delete_produk']);
    
    // Mulai transaksi
    mysqli_begin_transaction($sql);
    
    try {
        // 1. Hapus semua pesanan yang terkait produk ini
        mysqli_query($sql, "DELETE FROM pesanan WHERE produk_id='$produk_id'");
        
        // 2. Hapus semua item di keranjang yang berisi produk ini
        mysqli_query($sql, "DELETE FROM keranjang WHERE produk_id='$produk_id'");
        
        // 3. Hapus foto produk jika ada
        $result = mysqli_query($sql, "SELECT foto FROM produk WHERE id='$produk_id'");
        if ($result && mysqli_num_rows($result) > 0) {
            $produk = mysqli_fetch_assoc($result);
            if (!empty($produk['foto']) && file_exists($produk['foto'])) {
                unlink($produk['foto']);
            }
        }
        
        // 4. Baru hapus produk
        mysqli_query($sql, "DELETE FROM produk WHERE id='$produk_id'");
        
        // Commit transaksi
        mysqli_commit($sql);
        
        header("Location: dashboard_admin.php?page=produk&success=delete");
        exit();
        
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($sql);
        header("Location: dashboard_admin.php?page=produk&error=delete_failed");
        exit();
    }
}

// Handle Update Status Pesanan
if (isset($_POST['update_status'])) {
    $pesanan_id = mysqli_real_escape_string($sql, $_POST['pesanan_id']);
    $status = mysqli_real_escape_string($sql, $_POST['status']);
    mysqli_query($sql, "UPDATE pesanan SET status='$status' WHERE id='$pesanan_id'");
    header("Location: dashboard_admin.php?page=pesanan&success=update");
    exit();
}

// Handle Update User Role
if (isset($_POST['update_role'])) {
    $user_id = mysqli_real_escape_string($sql, $_POST['user_id']);
    $role = mysqli_real_escape_string($sql, $_POST['role']);
    mysqli_query($sql, "UPDATE users SET role='$role' WHERE id='$user_id'");
    header("Location: dashboard_admin.php?page=users&success=update");
    exit();
}

// Get Statistics
$total_users = mysqli_fetch_assoc(mysqli_query($sql, "SELECT COUNT(*) as total FROM users"))['total'];
$total_produk = mysqli_fetch_assoc(mysqli_query($sql, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_pesanan = mysqli_fetch_assoc(mysqli_query($sql, "SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($sql, "SELECT SUM(total_harga) as total FROM pesanan WHERE status='selesai'"))['total'] ?? 0;

$page = isset($_GET['page']) ? $_GET['page'] : 'overview';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/dashboard_admin.css?v=<?= time() ?>">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>LOKALIN</h3>
            <small>Admin Panel</small>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="?page=overview" class="<?php echo $page == 'overview' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Overview</span>
                </a>
            </li>
            <li>
                <a href="?page=users" class="<?php echo $page == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a>
            </li>
            <li>
                <a href="?page=produk" class="<?php echo $page == 'produk' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Manage Produk</span>
                </a>
            </li>
            <li>
                <a href="?page=pesanan" class="<?php echo $page == 'pesanan' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Manage Pesanan</span>
                </a>
            </li>
            <li style="margin-top: 30px;">
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h4>
                <?php 
                switch($page) {
                    case 'users': echo 'Manage Users'; break;
                    case 'produk': echo 'Manage Produk'; break;
                    case 'pesanan': echo 'Manage Pesanan'; break;
                    default: echo 'Dashboard Overview';
                }
                ?>
            </h4>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <span><?php echo $_SESSION['user_nama']; ?></span>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i>
                <?php
                switch($_GET['success']) {
                    case 'delete': echo 'Data berhasil dihapus!'; break;
                    case 'update': echo 'Data berhasil diupdate!'; break;
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i>
                <?php
                switch($_GET['error']) {
                    case 'self_delete': echo 'Anda tidak bisa menghapus akun Anda sendiri!'; break;
                    case 'delete_failed': echo 'Gagal menghapus data! Silakan coba lagi.'; break;
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Content Area -->
        <?php
        switch($page) {
            case 'overview':
                include 'admin_overview.php';
                break;
            case 'users':
                include 'admin_users.php';
                break;
            case 'produk':
                include 'admin_produk.php';
                break;
            case 'pesanan':
                include 'admin_pesanan.php';
                break;
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/dashboard_admin.js"></script>
</body>
</html>