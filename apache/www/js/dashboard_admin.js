// Konfirmasi sebelum delete
function confirmDelete(type, id) {
    let message = '';
    let warningMessage = '';
    
    if (type === 'user') {
        message = 'Apakah Anda yakin ingin menghapus user ini?';
        warningMessage = 'PERHATIAN: Semua data terkait user ini akan ikut terhapus:\n' +
                        '• Semua pesanan (sebagai pembeli & penjual)\n' +
                        '• Semua produk yang dijual\n' +
                        '• Semua item di keranjang\n\n' +
                        'Aksi ini tidak dapat dibatalkan!';
    } else if (type === 'produk') {
        message = 'Apakah Anda yakin ingin menghapus produk ini?';
        warningMessage = 'PERHATIAN: Semua data terkait produk ini akan ikut terhapus:\n' +
                        '• Semua pesanan produk ini\n' +
                        '• Item di keranjang yang berisi produk ini\n' +
                        '• Foto produk\n\n' +
                        'Aksi ini tidak dapat dibatalkan!';
    }
    
    // Tampilkan warning terlebih dahulu
    if (confirm(warningMessage)) {
        // Jika setuju, tanya sekali lagi untuk konfirmasi final
        if (confirm(message)) {
            if (type === 'user') {
                window.location.href = '?delete_user=' + id;
            } else if (type === 'produk') {
                window.location.href = '?delete_produk=' + id;
            }
        }
    }
}

// Auto dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});