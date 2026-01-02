// Update quantity
function updateCartQty(cartId, action, maxStock = 999) {
    const qtyInput = document.getElementById('qty-' + cartId);
    let qty = parseInt(qtyInput.value);
            
    if (action === 'plus' && qty < maxStock) {
        qty++;
    } else if (action === 'minus' && qty > 1) {
        qty--;
    } else {
        return;
    }

// Send AJAX request
fetch('update_keranjang.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'cart_id=' + cartId + '&action=update&qty=' + qty
})
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload page to update prices
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Remove from cart
function removeFromCart(cartId) {
    if (!confirm('Hapus produk ini dari keranjang?')) return;

    fetch('update_keranjang.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'cart_id=' + cartId + '&action=remove'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}