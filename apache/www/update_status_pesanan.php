<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu!']);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$new_status = isset($_POST['status']) ? $_POST['status'] : '';

if ($order_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Order ID tidak valid!']);
    exit();
}

$allowed_statuses = ['pending', 'dikemas', 'dikirim', 'selesai', 'dibatalkan'];
if (!in_array($new_status, $allowed_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Status tidak valid!']);
    exit();
}

// Cek ownership berdasarkan role
if ($user_role == 'pembeli') {
    // Pembeli hanya bisa update ke "selesai" untuk pesanan miliknya yang status "dikirim"
    $query_check = mysqli_query($sql, "SELECT * FROM pesanan WHERE id='$order_id' AND pembeli_id='$user_id' AND status='dikirim'");
    
    if (mysqli_num_rows($query_check) == 0) {
        echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan atau tidak bisa diupdate!']);
        exit();
    }
    
    if ($new_status != 'selesai') {
        echo json_encode(['success' => false, 'message' => 'Pembeli hanya bisa mengkonfirmasi pesanan selesai!']);
        exit();
    }
    
} elseif ($user_role == 'penjual') {
    // Penjual bisa update pesanan miliknya
    $query_check = mysqli_query($sql, "SELECT * FROM pesanan WHERE id='$order_id' AND penjual_id='$user_id'");
    
    if (mysqli_num_rows($query_check) == 0) {
        echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan!']);
        exit();
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Role tidak valid!']);
    exit();
}

// Update status
$query_update = "UPDATE pesanan SET status='$new_status', updated_at=NOW() WHERE id='$order_id'";

if (mysqli_query($sql, $query_update)) {
    echo json_encode(['success' => true, 'message' => 'Status pesanan berhasil diupdate!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal update status: ' . mysqli_error($sql)]);
}
?>