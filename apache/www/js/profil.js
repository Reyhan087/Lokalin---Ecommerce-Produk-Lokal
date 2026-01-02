// Preview foto profil sebelum upload
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
        // Validasi ukuran file (max 2MB)
        if (file.size > 2097152) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            this.value = '';
            return;
        }
        
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan JPG, JPEG, atau PNG');
            this.value = '';
            return;
        }
        
        // Preview gambar
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewAvatar = document.getElementById('previewAvatar');
            if (previewAvatar) {
                previewAvatar.src = e.target.result;
            } else {
                // Jika belum ada gambar, buat element img
                const avatarDiv = document.querySelector('.profile-avatar');
                avatarDiv.innerHTML = '<img src="' + e.target.result + '" alt="Preview" id="previewAvatar" style="width: 100%; height: 100%; object-fit: cover;">';
            }
        };
        reader.readAsDataURL(file);
        
        // Update upload label
        const uploadLabel = document.querySelector('.upload-label span');
        uploadLabel.textContent = file.name;
    }
});

// Validasi form sebelum submit
document.querySelector('form').addEventListener('submit', function(e) {
    const passwordLama = document.querySelector('input[name="password_lama"]').value;
    const passwordBaru = document.querySelector('input[name="password_baru"]').value;
    const passwordKonfirmasi = document.querySelector('input[name="password_konfirmasi"]').value;
    
    // Jika ada input password
    if (passwordLama || passwordBaru || passwordKonfirmasi) {
        // Validasi semua field password harus diisi
        if (!passwordLama || !passwordBaru || !passwordKonfirmasi) {
            e.preventDefault();
            alert('Harap isi semua field password!');
            return false;
        }
        
        // Validasi password baru minimal 6 karakter
        if (passwordBaru.length < 6) {
            e.preventDefault();
            alert('Password baru minimal 6 karakter!');
            return false;
        }
        
        // Validasi password baru dan konfirmasi harus sama
        if (passwordBaru !== passwordKonfirmasi) {
            e.preventDefault();
            alert('Password baru dan konfirmasi password tidak sama!');
            return false;
        }
    }
    
    // Validasi nama tidak boleh kosong
    const nama = document.querySelector('input[name="nama"]').value.trim();
    if (nama === '') {
        e.preventDefault();
        alert('Nama tidak boleh kosong!');
        return false;
    }
    
    // Validasi email
    const email = document.querySelector('input[name="email"]').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Format email tidak valid!');
        return false;
    }
    
    return true;
});

// Auto hide alert setelah 5 detik
const alerts = document.querySelectorAll('.alert');
alerts.forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    }, 5000);
});