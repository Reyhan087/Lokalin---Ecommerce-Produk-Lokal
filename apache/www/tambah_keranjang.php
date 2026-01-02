<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'pembeli') {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu!']);
    exit();
}

$user_id = $_SESSION['user_id'];
$produk_id = isset($_POST['produk_id']) ? intval($_POST['produk_id']) : 0;

if ($produk_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak valid!']);
    exit();
}

// Cek apakah produk ada dan stok tersedia
$query_produk = mysqli_query($sql, "SELECT * FROM produk WHERE id='$produk_id' AND stok > 0");

if (mysqli_num_rows($query_produk) == 0) {
    echo json_encode(['success' => false, 'message' => 'Produk tidak tersedia!']);
    exit();
}

// Cek apakah sudah ada di keranjang
$query_check = mysqli_query($sql, "SELECT * FROM keranjang WHERE pembeli_id='$user_id' AND produk_id='$produk_id'");

if (mysqli_num_rows($query_check) > 0) {
    // Update jumlah
    $cart = mysqli_fetch_assoc($query_check);
    $new_qty = $cart['jumlah'] + 1;
    
    // Cek stok
    $produk = mysqli_fetch_assoc($query_produk);
    if ($new_qty > $produk['stok']) {
        echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $produk['stok']]);
        exit();
    }
    
    $query = "UPDATE keranjang SET jumlah='$new_qty' WHERE id='{$cart['id']}'";
} else {
    // Insert baru
    $query = "INSERT INTO keranjang (pembeli_id, produk_id, jumlah, created_at) VALUES ('$user_id', '$produk_id', 1, NOW())";
}

if (mysqli_query($sql, $query)) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . mysqli_error($sql)]);
}
?>