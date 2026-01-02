/* =========================================
   Payment Page JavaScript
   ========================================= */

let selectedMethod = null;

// Payment Method Selection
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        // Remove active class from all
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
        document.querySelectorAll('.payment-details').forEach(d => d.classList.remove('active'));
        
        // Add active class
        this.classList.add('active');
        selectedMethod = this.dataset.method;
        document.getElementById(selectedMethod + '-details').classList.add('active');
        
        // Enable pay button validation
        validateForm();
    });
});

// Auto-format card number (1234 5678 9012 3456)
const cardNumberInput = document.getElementById('cardNumber');
if (cardNumberInput) {
    cardNumberInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
        validateForm();
    });
}

// Auto-format expiry date (MM/YY)
const expDateInput = document.getElementById('expDate');
if (expDateInput) {
    expDateInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.slice(0,2) + '/' + value.slice(2,4);
        }
        e.target.value = value;
        validateForm();
    });
}

// Validate form on input for all form controls
document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('input', validateForm);
});

// Validate form based on selected payment method
function validateForm() {
    const btnPay = document.getElementById('btnPay');
    let isValid = false;

    if (selectedMethod === 'bank') {
        const bank = document.getElementById('bankName').value;
        const account = document.getElementById('accountNumber').value;
        const name = document.getElementById('accountName').value;
        isValid = bank && account.length >= 10 && name.length >= 3;
    } else if (selectedMethod === 'ewallet') {
        const wallet = document.getElementById('ewalletType').value;
        const phone = document.getElementById('phoneNumber').value;
        isValid = wallet && phone.length >= 10;
    } else if (selectedMethod === 'card') {
        const card = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const exp = document.getElementById('expDate').value;
        const cvv = document.getElementById('cvv').value;
        const name = document.getElementById('cardName').value;
        isValid = card.length === 16 && exp.length === 5 && cvv.length === 3 && name.length >= 3;
    }

    btnPay.disabled = !isValid;
}

// Process Payment
document.getElementById('btnPay').addEventListener('click', function() {
    // Show loading overlay
    document.getElementById('loadingOverlay').classList.add('active');

    // Simulate payment processing (2-4 seconds random)
    const processingTime = Math.random() * 2000 + 2000;

    setTimeout(() => {
        // Hide loading
        document.getElementById('loadingOverlay').classList.remove('active');

        // Random success/fail (90% success rate - change this value if needed)
        const isSuccess = Math.random() < 0.9;

        // Generate random invoice number
        const today = new Date();
        const dateStr = today.toISOString().slice(0,10).replace(/-/g, '');
        const randomNum = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
        const invoiceNumber = 'INV-' + dateStr + '-' + randomNum;

        // Get DOM elements
        const resultIcon = document.getElementById('resultIcon');
        const resultTitle = document.getElementById('resultTitle');
        const resultMessage = document.getElementById('resultMessage');
        const invoiceDiv = document.getElementById('invoiceNumber');
        const btnFinish = document.getElementById('btnFinish');

        // Show result based on success or failure
        if (isSuccess) {
            // Success scenario
            resultIcon.className = 'result-icon success';
            resultIcon.innerHTML = '<i class="fas fa-check-circle"></i>';
            resultTitle.className = 'result-title success';
            resultTitle.textContent = 'Pembayaran Berhasil!';
            resultMessage.textContent = 'Pesanan Anda telah dibuat dan menunggu konfirmasi penjual';
            invoiceDiv.textContent = invoiceNumber;
            invoiceDiv.style.display = 'block';
            btnFinish.className = 'btn-finish';
            btnFinish.innerHTML = '<i class="fas fa-check"></i> Lihat Pesanan Saya';
            btnFinish.onclick = function() {
                // Redirect to process checkout with confirmation
                window.location.href = 'proses_checkout.php?confirm=true';
            };
        } else {
            // Failed scenario
            resultIcon.className = 'result-icon failed';
            resultIcon.innerHTML = '<i class="fas fa-times-circle"></i>';
            resultTitle.className = 'result-title failed';
            resultTitle.textContent = 'Pembayaran Gagal!';
            resultMessage.textContent = 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.';
            invoiceDiv.style.display = 'none';
            btnFinish.className = 'btn-finish btn-retry';
            btnFinish.innerHTML = '<i class="fas fa-redo"></i> Coba Lagi';
            btnFinish.onclick = function() {
                // Close modal and reset
                document.getElementById('resultModal').classList.remove('active');
                invoiceDiv.style.display = 'block';
            };
        }

        // Show result modal
        document.getElementById('resultModal').classList.add('active');
    }, processingTime);
});