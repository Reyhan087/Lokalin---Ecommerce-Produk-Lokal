<?php
session_start();
include 'config.php';

// Cek apakah user sudah login dan role penjual
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'penjual') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil ID produk dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard_penjual.php");
    exit();
}

$produk_id = mysqli_real_escape_string($sql, $_GET['id']);

// Ambil data produk untuk cek ownership dan hapus foto
$query = "SELECT * FROM produk WHERE id='$produk_id' AND penjual_id='$user_id'";
$result = mysqli_query($sql, $query);

if (mysqli_num_rows($result) == 0) {
    // Produk tidak ditemukan atau bukan milik user ini
    $_SESSION['error_message'] = "Produk tidak ditemukan atau bukan milik Anda!";
    header("Location: dashboard_penjual.php");
    exit();
}

$produk = mysqli_fetch_assoc($result);

// Cek apakah ada pesanan yang terkait dengan produk ini
$query_check_orders = "SELECT COUNT(*) as total FROM pesanan WHERE produk_id='$produk_id'";
$result_check = mysqli_query($sql, $query_check_orders);
$order_count = mysqli_fetch_assoc($result_check)['total'];

if ($order_count > 0) {
    // tidak hapus produk, tapi set stok jadi 0 
    $_SESSION['error_message'] = "Produk tidak dapat dihapus karena memiliki riwayat pesanan. Produk akan dinonaktifkan (stok = 0).";
    
    // Update stok jadi 0
    mysqli_query($sql, "UPDATE produk SET stok=0 WHERE id='$produk_id'");
    
    header("Location: dashboard_penjual.php");
    exit();
}

// Jika tidak ada pesanan, baru boleh hapus permanent
// Hapus foto dari server jika ada
if (!empty($produk['foto']) && file_exists($produk['foto'])) {
    unlink($produk['foto']);
}

// Hapus produk dari database
$query_delete = "DELETE FROM produk WHERE id='$produk_id' AND penjual_id='$user_id'";

if (mysqli_query($sql, $query_delete)) {
    // Berhasil dihapus
    $_SESSION['success_message'] = "Produk berhasil dihapus!";
} else {
    // Gagal dihapus
    $_SESSION['error_message'] = "Gagal menghapus produk: " . mysqli_error($sql);
}

// Redirect kembali ke dashboard
header("Location: dashboard_penjual.php");
exit();
?>