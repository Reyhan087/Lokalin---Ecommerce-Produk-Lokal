<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'pembeli') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Jika sudah ada konfirmasi dari payment page (setelah bayar)
if (isset($_GET['confirm']) && $_GET['confirm'] == 'true' && isset($_SESSION['temp_order'])) {
    
    $temp_order = $_SESSION['temp_order'];
    $from = $temp_order['from'];
    $alamat = $temp_order['alamat'];
    $catatan = $temp_order['catatan'];
    $produk_ids = $temp_order['produk_ids'];
    $penjual_ids = $temp_order['penjual_ids'];
    $jumlahs = $temp_order['jumlahs'];
    $harga_satuans = $temp_order['harga_satuans'];

    $success_count = 0;
    $error_messages = [];

    // Loop setiap produk
    for ($i = 0; $i < count($produk_ids); $i++) {
        $produk_id = intval($produk_ids[$i]);
        $penjual_id = intval($penjual_ids[$i]);
        $jumlah = intval($jumlahs[$i]);
        $harga_satuan = floatval($harga_satuans[$i]);
        $total_harga = $harga_satuan * $jumlah;
        
        // Validasi stok
        $query_produk = mysqli_query($sql, "SELECT stok FROM produk WHERE id='$produk_id'");
        
        if (mysqli_num_rows($query_produk) == 0) {
            $error_messages[] = "Produk ID $produk_id tidak ditemukan!";
            continue;
        }
        
        $produk = mysqli_fetch_assoc($query_produk);
        
        if ($jumlah > $produk['stok']) {
            $error_messages[] = "Stok tidak mencukupi untuk produk ID $produk_id!";
            continue;
        }
        
        // Insert pesanan dengan status paid (sudah bayar)
        $query_insert = "INSERT INTO pesanan (pembeli_id, penjual_id, produk_id, jumlah, harga_satuan, total_harga, alamat_pengiriman, catatan, status, created_at) 
                         VALUES ('$user_id', '$penjual_id', '$produk_id', '$jumlah', '$harga_satuan', '$total_harga', '$alamat', '$catatan', 'pending', NOW())";
        
        if (mysqli_query($sql, $query_insert)) {
            // Update stok produk
            $new_stok = $produk['stok'] - $jumlah;
            mysqli_query($sql, "UPDATE produk SET stok='$new_stok' WHERE id='$produk_id'");
            
            $success_count++;
        } else {
            $error_messages[] = "Gagal memproses pesanan untuk produk ID $produk_id!";
        }
    }

    // Jika dari keranjang, hapus semua item di keranjang
    if ($from == 'cart' && $success_count > 0) {
        mysqli_query($sql, "DELETE FROM keranjang WHERE pembeli_id='$user_id'");
    }

    // Hapus temp order
    unset($_SESSION['temp_order']);

    // Set message dan redirect
    if ($success_count > 0) {
        $_SESSION['success_message'] = "Pembayaran berhasil! Pesanan Anda sedang diproses. Total $success_count produk.";
        if (!empty($error_messages)) {
            $_SESSION['warning_message'] = implode(' ', $error_messages);
        }
        header("Location: pesanan_saya.php");
    } else {
        $_SESSION['error_message'] = "Gagal membuat pesanan! " . implode(' ', $error_messages);
        header("Location: checkout.php?from=$from");
    }
    
    exit();
}

// Proses normal dari checkout form (belum bayar)
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: dashboard_pembeli.php");
    exit();
}

$from = mysqli_real_escape_string($sql, $_POST['from']);
$alamat = mysqli_real_escape_string($sql, $_POST['alamat_pengiriman']);
$catatan = mysqli_real_escape_string($sql, $_POST['catatan']);

// Validasi alamat
if (empty($alamat)) {
    $_SESSION['error_message'] = "Alamat pengiriman harus diisi!";
    header("Location: checkout.php?from=$from");
    exit();
}

$produk_ids = $_POST['produk_id'];
$penjual_ids = $_POST['penjual_id'];
$jumlahs = $_POST['jumlah'];
$harga_satuans = $_POST['harga_satuan'];

// Jika dari beli langsung, ambil qty yang sudah diupdate
if ($from == 'direct' && isset($_POST['jumlah_update'])) {
    $jumlahs[0] = intval($_POST['jumlah_update']);
}

// Hitung total harga
$total_harga = 0;
for ($i = 0; $i < count($produk_ids); $i++) {
    $jumlah = intval($jumlahs[$i]);
    $harga_satuan = floatval($harga_satuans[$i]);
    $total_harga += $harga_satuan * $jumlah;
}

// Simpan data sementara ke session untuk payment page
$_SESSION['temp_order'] = [
    'from' => $from,
    'alamat' => $alamat,
    'catatan' => $catatan,
    'produk_ids' => $produk_ids,
    'penjual_ids' => $penjual_ids,
    'jumlahs' => $jumlahs,
    'harga_satuans' => $harga_satuans,
    'total_harga' => $total_harga
];

// Redirect ke halaman payment
header("Location: payment.php");
exit();
?>