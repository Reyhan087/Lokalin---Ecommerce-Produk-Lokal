<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

$count = 0;

if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'pembeli') {
    $user_id = $_SESSION['user_id'];
    $query = mysqli_query($sql, "SELECT SUM(jumlah) as total FROM keranjang WHERE pembeli_id='$user_id'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $result = mysqli_fetch_assoc($query);
        $count = $result['total'] ? intval($result['total']) : 0;
    }
}

echo json_encode(['count' => $count]);
?>