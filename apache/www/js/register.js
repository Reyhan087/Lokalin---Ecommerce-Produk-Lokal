/* =========================================
   Register Page JavaScript
   ========================================= */

document.addEventListener('DOMContentLoaded', function() {
    
    // Form validation
    const form = document.querySelector('form');
    const password = document.querySelector('input[name="password"]');
    const confirmPassword = document.querySelector('input[name="confirm_password"]');
    
    // Real-time password match validation
    if (confirmPassword) {
        confirmPassword.addEventListener('input', function() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Password tidak cocok!');
            } else {
                confirmPassword.setCustomValidity('');
            }
        });
    }
    
    // Form submit validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const nama = document.querySelector('input[name="nama"]').value;
            const email = document.querySelector('input[name="email"]').value;
            const telepon = document.querySelector('input[name="telepon"]').value;
            const pass = password.value;
            const confirmPass = confirmPassword.value;
            
            // Validation checks
            if (nama.trim() === '' || email.trim() === '' || pass === '') {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }
            
            if (pass.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            if (pass !== confirmPass) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return false;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Format email tidak valid!');
                return false;
            }
            
            // Phone validation (Indonesian format)
            const phoneRegex = /^[0-9]{10,13}$/;
            if (!phoneRegex.test(telepon.replace(/[\s-]/g, ''))) {
                e.preventDefault();
                alert('Nomor telepon harus 10-13 digit angka!');
                return false;
            }
        });
    }
    
    // Auto-hide success message after 3 seconds
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(function() {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(function() {
                successAlert.remove();
            }, 500);
        }, 3000);
    }
    
    // Input focus animation
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(function(input) {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#f39c12';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#999';
        });
    });
    
    // Password strength indicator
    if (password) {
        password.addEventListener('input', function() {
            const strength = checkPasswordStrength(this.value);
        });
    }
    
});

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z\d]/.test(password)) strength++;
    return strength; // 0-5
}