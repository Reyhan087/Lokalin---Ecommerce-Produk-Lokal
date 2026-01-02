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
$cart_id = isset($_POST['cart_id']) ? intval($_POST['cart_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid!']);
    exit();
}

// Cek ownership
$query_check = mysqli_query($sql, "SELECT k.*, p.stok FROM keranjang k JOIN produk p ON k.produk_id = p.id WHERE k.id='$cart_id' AND k.pembeli_id='$user_id'");

if (mysqli_num_rows($query_check) == 0) {
    echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan!']);
    exit();
}

$cart = mysqli_fetch_assoc($query_check);

if ($action == 'update') {
    // Update quantity
    $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;
    
    if ($qty < 1) {
        echo json_encode(['success' => false, 'message' => 'Jumlah minimal 1!']);
        exit();
    }
    
    if ($qty > $cart['stok']) {
        echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $cart['stok']]);
        exit();
    }
    
    $query = "UPDATE keranjang SET jumlah='$qty' WHERE id='$cart_id'";
    
    if (mysqli_query($sql, $query)) {
        echo json_encode(['success' => true, 'message' => 'Jumlah berhasil diupdate!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan!']);
    }
    
} elseif ($action == 'remove') {
    // Remove from cart
    $query = "DELETE FROM keranjang WHERE id='$cart_id' AND pembeli_id='$user_id'";
    
    if (mysqli_query($sql, $query)) {
        echo json_encode(['success' => true, 'message' => 'Item berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan!']);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Action tidak valid!']);
}
?>