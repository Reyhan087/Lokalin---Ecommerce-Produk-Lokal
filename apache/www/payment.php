<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'pembeli') {
    header("Location: login.php");
    exit();
}

// Cek apakah ada data pesanan temporary
if (!isset($_SESSION['temp_order'])) {
    header("Location: dashboard_pembeli.php");
    exit();
}

$temp_order = $_SESSION['temp_order'];
$total_harga = $temp_order['total_harga'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Lokalin</title>
    <link rel="icon" href="/assets/logo-title1.png" type="image/png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/payment.css?v=<?= time() ?>">
</head>
<body>
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <h2><i class="fas fa-lock"></i> Pembayaran Aman</h2>
                <p>Pilih metode pembayaran Anda</p>
                <div class="amount">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></div>
            </div>

            <div class="payment-body">
                <div class="payment-methods">
                    <!-- Transfer Bank -->
                    <div class="payment-method" data-method="bank">
                        <div class="payment-method-icon bank-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="payment-method-info">
                            <h5>Transfer Bank</h5>
                            <p>BCA, Mandiri, BNI, BRI</p>
                        </div>
                    </div>

                    <!-- E-Wallet -->
                    <div class="payment-method" data-method="ewallet">
                        <div class="payment-method-icon ewallet-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div class="payment-method-info">
                            <h5>E-Wallet</h5>
                            <p>GoPay, OVO, Dana, ShopeePay</p>
                        </div>
                    </div>

                    <!-- Kartu Kredit -->
                    <div class="payment-method" data-method="card">
                        <div class="payment-method-icon card-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="payment-method-info">
                            <h5>Kartu Kredit/Debit</h5>
                            <p>Visa, Mastercard, JCB</p>
                        </div>
                    </div>
                </div>

                <!-- Form Transfer Bank -->
                <div class="payment-details" id="bank-details">
                    <h5 class="mb-3"><i class="fas fa-university"></i> Detail Transfer Bank</h5>
                    <div class="form-group">
                        <label>Pilih Bank</label>
                        <select class="form-control" id="bankName" required>
                            <option value="">-- Pilih Bank --</option>
                            <option value="BCA">BCA</option>
                            <option value="Mandiri">Mandiri</option>
                            <option value="BNI">BNI</option>
                            <option value="BRI">BRI</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Rekening</label>
                        <input type="text" class="form-control" id="accountNumber" placeholder="Contoh: 1234567890" maxlength="16">
                    </div>
                    <div class="form-group">
                        <label>Nama Pemilik Rekening</label>
                        <input type="text" class="form-control" id="accountName" placeholder="Contoh: John Doe">
                    </div>
                </div>

                <!-- Form E-Wallet -->
                <div class="payment-details" id="ewallet-details">
                    <h5 class="mb-3"><i class="fas fa-wallet"></i> Detail E-Wallet</h5>
                    <div class="form-group">
                        <label>Pilih E-Wallet</label>
                        <select class="form-control" id="ewalletType" required>
                            <option value="">-- Pilih E-Wallet --</option>
                            <option value="GoPay">GoPay</option>
                            <option value="OVO">OVO</option>
                            <option value="Dana">Dana</option>
                            <option value="ShopeePay">ShopeePay</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="tel" class="form-control" id="phoneNumber" placeholder="Contoh: 081234567890" maxlength="13">
                    </div>
                </div>

                <!-- Form Kartu Kredit -->
                <div class="payment-details" id="card-details">
                    <h5 class="mb-3"><i class="fas fa-credit-card"></i> Detail Kartu</h5>
                    <div class="form-group">
                        <label>Nomor Kartu</label>
                        <input type="text" class="form-control" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Expired Date</label>
                                <input type="text" class="form-control" id="expDate" placeholder="MM/YY" maxlength="5">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>CVV</label>
                                <input type="text" class="form-control" id="cvv" placeholder="123" maxlength="3">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama di Kartu</label>
                        <input type="text" class="form-control" id="cardName" placeholder="Contoh: JOHN DOE">
                    </div>
                </div>

                <button class="btn-pay" id="btnPay" disabled>
                    <i class="fas fa-lock"></i> Bayar Sekarang
                </button>
                
                <a href="checkout.php?from=<?php echo $temp_order['from']; ?>" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Kembali ke Checkout
                </a>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">Memproses Pembayaran...</div>
            <p class="text-muted mt-2">Mohon tunggu sebentar</p>
        </div>
    </div>

    <!-- Result Modal -->
    <div class="result-modal" id="resultModal">
        <div class="result-content">
            <div class="result-icon" id="resultIcon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="result-title" id="resultTitle">Pembayaran Berhasil!</div>
            <div class="result-message" id="resultMessage">Pesanan Anda telah dibuat dan menunggu konfirmasi penjual</div>
            <div class="invoice-number" id="invoiceNumber">INV-20240101-XXXX</div>
            <button class="btn-finish" id="btnFinish">
                <i class="fas fa-check"></i> Lihat Pesanan Saya
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/payment.js?v=<?= time() ?>"></script>
</body>
</html>