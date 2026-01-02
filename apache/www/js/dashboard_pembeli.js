// Navbar scroll effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
            document.getElementById('mainNavbar').classList.add('scrolled');
        } else {
            document.getElementById('mainNavbar').classList.remove('scrolled');
        }
    });

    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadCartCount();
        initializeFilters(); 
    });

    // Load cart count from server
    function loadCartCount() {
        fetch('get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('cartCount').textContent = data.count;
            })
            .catch(error => console.error('Error:', error));
    }

    // Add to cart function
    function addToCart(produkId) {
        fetch('tambah_keranjang.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'produk_id=' + produkId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                loadCartCount();
                    
                // Show success message
                alert('Produk berhasil ditambahkan ke keranjang!');
            } else {
                alert('✗ ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan!');
        });
    }

// ========================================
// FILTER, SEARCH & SORT FUNCTIONALITY
// ========================================

let allProducts = [];

// Initialize filters
function initializeFilters() {
    // Simpan semua produk ke array
    const productCards = document.querySelectorAll('.product-card');
    allProducts = Array.from(productCards).map(card => {
        const parent = card.closest('.col-lg-4');
        return {
            element: parent,
            name: card.querySelector('.product-title').textContent.trim().toLowerCase(),
            price: parseInt(card.querySelector('.product-price').textContent.replace(/[^0-9]/g, '')),
            category: getProductCategory(card),
            html: parent.outerHTML
        };
    });

    // Event listeners untuk filter kategori
    const categoryCheckboxes = document.querySelectorAll('.filter-section input[type="checkbox"]');
    categoryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', applyFilters);
    });

    // Event listeners untuk filter harga
    const priceRadios = document.querySelectorAll('.filter-section input[type="radio"]');
    priceRadios.forEach(radio => {
        radio.addEventListener('change', applyFilters);
    });

    // Event listener untuk search
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.querySelector('.btn-search');
    
    searchInput.addEventListener('input', applyFilters);
    searchBtn.addEventListener('click', applyFilters);
    
    // Enter key untuk search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    // Event listener untuk sort
    const sortSelect = document.getElementById('sortSelect');
    sortSelect.addEventListener('change', applyFilters);

    // Event listener untuk reset filter
    const resetBtn = document.getElementById('resetFilter');
    resetBtn.addEventListener('click', resetFilters);
}

// Fungsi untuk mendapatkan kategori produk (sesuaikan dengan struktur data Anda)
function getProductCategory(card) {
    // Jika kategori disimpan di data attribute
    const categoryAttr = card.getAttribute('data-category');
    if (categoryAttr) {
        return categoryAttr.toLowerCase();
    }
    
    // Alternatif: deteksi dari nama produk atau deskripsi
    const title = card.querySelector('.product-title').textContent.toLowerCase();
    
    if (title.includes('batik') || title.includes('kain') || title.includes('tenun')) {
        return 'fashion';
    } else if (title.includes('keripik') || title.includes('makanan') || title.includes('kue')) {
        return 'makanan';
    } else if (title.includes('kerajinan') || title.includes('anyaman') || title.includes('ukir')) {
        return 'kerajinan';
    } else if (title.includes('kosmetik') || title.includes('skincare') || title.includes('sabun')) {
        return 'kecantikan';
    }
    
    return 'lainnya';
}

// Apply all filters
function applyFilters() {
    // Ambil filter yang aktif
    const selectedCategories = getSelectedCategories();
    const priceRange = getSelectedPriceRange();
    const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
    const sortOption = document.getElementById('sortSelect').value;

    // Filter produk
    let filteredProducts = allProducts.filter(product => {
        // Filter kategori
        const categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(product.category);
        
        // Filter harga
        const priceMatch = checkPriceRange(product.price, priceRange);
        
        // Filter search
        const searchMatch = searchQuery === '' || product.name.includes(searchQuery);
        
        return categoryMatch && priceMatch && searchMatch;
    });

    // Sort produk
    filteredProducts = sortProducts(filteredProducts, sortOption);

    // Render produk
    renderProducts(filteredProducts);
    
    // Update count
    updateProductCount(filteredProducts.length);
}

// Get selected categories
function getSelectedCategories() {
    const categories = [];
    const checkboxes = document.querySelectorAll('.filter-section input[type="checkbox"]:checked');
    checkboxes.forEach(checkbox => {
        categories.push(checkbox.value);
    });
    return categories;
}

// Get selected price range
function getSelectedPriceRange() {
    const selectedRadio = document.querySelector('.filter-section input[type="radio"]:checked');
    return selectedRadio ? selectedRadio.value : 'all';
}

// Check if price is in range
function checkPriceRange(price, range) {
    if (range === 'all') return true;
    
    const [min, max] = range.split('-').map(Number);
    return price >= min && price <= max;
}

// Sort products
function sortProducts(products, sortOption) {
    const sorted = [...products];
    
    switch(sortOption) {
        case 'name-asc':
            sorted.sort((a, b) => a.name.localeCompare(b.name));
            break;
        case 'name-desc':
            sorted.sort((a, b) => b.name.localeCompare(a.name));
            break;
        case 'price-asc':
            sorted.sort((a, b) => a.price - b.price);
            break;
        case 'price-desc':
            sorted.sort((a, b) => b.price - a.price);
            break;
        default:
            // default order (tidak diubah)
            break;
    }
    
    return sorted;
}

// Render products to container
function renderProducts(products) {
    const container = document.getElementById('productsContainer');
    
    if (products.length === 0) {
        container.innerHTML = `
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Tidak ada produk yang sesuai dengan filter Anda.
                </div>
            </div>
        `;
        return;
    }
    
    container.innerHTML = products.map(p => p.html).join('');
}

// Update product count
function updateProductCount(count) {
    document.getElementById('productCount').textContent = count;
}

// Reset all filters
function resetFilters() {
    // Reset kategori checkboxes
    document.querySelectorAll('.filter-section input[type="checkbox"]').forEach(cb => {
        cb.checked = false;
    });
    
    // Reset harga ke "Semua Harga"
    document.getElementById('priceAll').checked = true;
    
    // Reset search
    document.getElementById('searchInput').value = '';
    
    // Reset sort
    document.getElementById('sortSelect').value = 'default';
    
    // Apply filters (akan menampilkan semua produk)
    applyFilters();
}