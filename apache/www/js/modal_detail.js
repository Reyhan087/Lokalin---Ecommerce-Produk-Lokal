// =========================================
// PRODUCT DETAIL MODAL
// =========================================

let currentProductId = null;
let currentQuantity = 1;

// Open modal
function openProductDetail(produkId) {
    console.log('Opening product detail:', produkId);
    currentProductId = produkId;
    currentQuantity = 1;
    
    const modal = document.getElementById('productDetailModal');
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    loadProductDetail(produkId);
}

// Close modal
function closeProductDetail() {
    const modal = document.getElementById('productDetailModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    currentProductId = null;
    currentQuantity = 1;
}

// Load product detail dari server
function loadProductDetail(produkId) {
    const modalBody = document.querySelector('.modal-body-detail');
    
    // Show loading
    modalBody.innerHTML = `
        <div class="modal-loading">
            <i class="fas fa-spinner"></i>
            <div class="loading-text">Memuat detail produk...</div>
        </div>
    `;
    
    // Fetch data
    fetch('detail_produk.php?id=' + produkId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderProductDetail(data.data);
            } else {
                showErrorMessage(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorMessage('Terjadi kesalahan saat memuat data produk');
        });
}

// Render product detail
function renderProductDetail(produk) {
    const modalBody = document.querySelector('.modal-body-detail');
    
    const imageHTML = produk.foto && produk.foto !== '' ? 
        `<img src="${produk.foto}" alt="${produk.nama_produk}">` :
        `<div class="product-image-placeholder">
            <i class="fas fa-image"></i>
        </div>`;
    
    modalBody.innerHTML = `
        <div class="product-detail-container">
            <div class="product-detail-image">
                ${imageHTML}
                <span class="product-detail-badge">Baru</span>
            </div>
            
            <div class="product-detail-info">
                <span class="product-detail-category">
                    <i class="fas fa-tag"></i> ${produk.kategori || 'Produk Lokal'}
                </span>
                
                <h2 class="product-detail-title">${produk.nama_produk}</h2>
                
                <div class="product-detail-rating">
                    <span class="detail-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </span>
                    <span class="detail-rating-count">(4.5) • 120 penilaian</span>
                </div>
                
                <div class="product-detail-price">${produk.harga_formatted}</div>
                
                <div class="product-detail-stock">
                    <i class="fas fa-box"></i>
                    <div class="stock-info">
                        <span class="stock-label">Stok Tersedia</span>
                        <span class="stock-value">${produk.stok} Unit</span>
                    </div>
                </div>
                
                <div class="product-detail-divider"></div>
                
                <div class="product-detail-description">
                    <h4 class="description-title">
                        <i class="fas fa-info-circle"></i> Deskripsi Produk
                    </h4>
                    <p class="description-text">${produk.deskripsi}</p>
                </div>
    
                <div class="product-detail-seller">
                    <h4 class="seller-title">
                        <i class="fas fa-store"></i> Informasi Penjual
                    </h4>
                    <div class="seller-info-item">
                        <i class="fas fa-user"></i>
                        <span>${produk.nama_toko}</span>
                    </div>
                    ${produk.email_toko ? `
                    <div class="seller-info-item">
                        <i class="fas fa-envelope"></i>
                        <span>${produk.email_toko}</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
    
    renderActionButtons(produk.id);
}

// Render action buttons
function renderActionButtons(produkId) {
    const modalActions = document.querySelector('.modal-actions');
    
    // Check if user is logged in (from global variable)
    const isLoggedIn = typeof userIsLoggedIn !== 'undefined' && userIsLoggedIn;
    const isPembeli = typeof userRole !== 'undefined' && userRole === 'pembeli';
    
    if (isLoggedIn && isPembeli) {
        modalActions.innerHTML = `
            <button class="btn-modal-buy" onclick="buyNowFromModal()">
                <i class="fas fa-shopping-bag"></i>
                Beli Sekarang
            </button>
            <button class="btn-modal-cart" onclick="addToCartFromModal()">
                <i class="fas fa-cart-plus"></i>
                Tambah ke Keranjang
            </button>
        `;
    } else {
        modalActions.innerHTML = `
            <button class="btn-modal-buy" onclick="loginRedirectBuy()">
                <i class="fas fa-shopping-bag"></i>
                Beli Sekarang
            </button>
            <button class="btn-modal-cart" onclick="loginRedirectCart()">
                <i class="fas fa-cart-plus"></i>
                Tambah ke Keranjang
            </button>
        `;
    }
}

// Show error message
function showErrorMessage(message) {
    const modalBody = document.querySelector('.modal-body-detail');
    modalBody.innerHTML = `
        <div class="modal-loading">
            <i class="fas fa-exclamation-triangle" style="color: var(--primary-color);"></i>
            <div class="loading-text">${message}</div>
            <button class="btn btn-reset" onclick="closeProductDetail()" style="margin-top: 20px;">
                Tutup
            </button>
        </div>
    `;
}

// Buy now from modal
function buyNowFromModal() {
    if (currentProductId && currentQuantity) {
        window.location.href = `checkout.php?produk_id=${currentProductId}&qty=${currentQuantity}`;
    }
}

// Add to cart from modal
function addToCartFromModal() {
    if (!currentProductId) return;
    
    fetch('tambah_keranjang.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `produk_id=${currentProductId}&qty=${currentQuantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (typeof loadCartCount === 'function') {
                loadCartCount();
            }
            alert('✓ Produk berhasil ditambahkan ke keranjang!');
            closeProductDetail();
        } else {
            alert('✗ ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan!');
    });
}

// Login redirect functions
function loginRedirectBuy() {
    window.location.href = `login.php?redirect=checkout&produk_id=${currentProductId}&qty=${currentQuantity}`;
}

function loginRedirectCart() {
    alert('Silakan login terlebih dahulu untuk menambahkan ke keranjang!');
    window.location.href = 'login.php';
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modal = document.getElementById('productDetailModal');
    if (event.target === modal) {
        closeProductDetail();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('productDetailModal');
        if (modal && modal.style.display === 'block') {
            closeProductDetail();
        }
    }
});