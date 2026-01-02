// Navbar scroll effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
        document.getElementById('mainNavbar').classList.add('scrolled');
    } else {
        document.getElementById('mainNavbar').classList.remove('scrolled');
    }
});

// Update status pesanan
function updateStatus(orderId, newStatus) {
    const statusText = {
        'dikemas': 'Proses pesanan ini?',
        'dikirim': 'Kirim pesanan ini?',
        'selesai': 'Tandai pesanan selesai?'
    };

    if (!confirm(statusText[newStatus] || 'Update status pesanan?')) return;

    fetch('update_status_pesanan.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'order_id=' + orderId + '&status=' + newStatus
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Status pesanan berhasil diupdate!');
            location.reload();
        } else {
            alert('✗ ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
}