<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID produk tidak ditemukan']);
    exit();
}

$produk_id = mysqli_real_escape_string($sql, $_GET['id']);

// Query detail produk dengan informasi penjual (tanpa no_hp)
$query = "SELECT p.*, u.nama as nama_toko, u.email as email_toko 
          FROM produk p 
          JOIN users u ON p.penjual_id = u.id 
          WHERE p.id = '$produk_id'";

$result = mysqli_query($sql, $query);

if (mysqli_num_rows($result) > 0) {
    $produk = mysqli_fetch_assoc($result);
    
    // Format data untuk response
    $response = [
        'success' => true,
        'data' => [
            'id' => $produk['id'],
            'nama_produk' => $produk['nama_produk'],
            'deskripsi' => $produk['deskripsi'] ?? 'Tidak ada deskripsi',
            'harga' => $produk['harga'],
            'harga_formatted' => 'Rp ' . number_format($produk['harga'], 0, ',', '.'),
            'stok' => $produk['stok'],
            'kategori' => $produk['kategori'] ?? 'Lainnya',
            'foto' => $produk['foto'] ?? '',
            'nama_toko' => $produk['nama_toko'],
            'email_toko' => $produk['email_toko'] ?? '',
            'created_at' => $produk['created_at']
        ]
    ];
    
    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
}

mysqli_close($sql);
?>