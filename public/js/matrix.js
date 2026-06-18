// THE MATRIX Pharmacy – Main JS

document.addEventListener('DOMContentLoaded', function() {
    // Mobile sidebar toggle
    const toggleBtn = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    // Auto-hide flash messages after 5 seconds
    document.querySelectorAll('.alert').forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }, 5000);
    });

    // Delete confirmation
    document.querySelectorAll('[data-delete]').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm('Are you sure?')) e.preventDefault();
        });
    });

    // ============================================
    // POS functionality removed – now handled by the
    // dedicated POS blade (admin/sales/pos.blade.php)
    // ============================================
    /*
    // POS: product search & cart (simplified – you can enhance)
    const searchInput = document.getElementById('search-product');
    const productListDiv = document.getElementById('product-list');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            let query = this.value.trim();
            if (query.length < 2) return;
            fetch(`/api/products/search?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(products => {
                    productListDiv.innerHTML = products.map(p => `
                        <div class="product-card" data-id="${p.id}" data-name="${p.name}" data-price="${p.price}" data-stock="${p.quantity}">
                            <div class="font-semibold">${p.name}</div>
                            <div class="text-sm text-gray-500">UGX ${p.price.toLocaleString()}</div>
                            <div class="text-xs ${p.quantity <= 10 ? 'text-red-500' : 'text-gray-400'}">Stock: ${p.quantity}</div>
                        </div>
                    `).join('');
                    document.querySelectorAll('.product-card').forEach(card => {
                        card.addEventListener('click', () => addToCart(card.dataset));
                    });
                });
        }, 300));
    }

    let cart = [];
    function addToCart(prod) {
        let existing = cart.find(i => i.id === prod.id);
        if (existing) existing.qty++;
        else cart.push({ id: prod.id, name: prod.name, price: parseFloat(prod.price), qty: 1, maxStock: parseInt(prod.stock) });
        renderCart();
    }
    window.addToCart = addToCart;

    function renderCart() {
        const container = document.getElementById('cart-items');
        if (!container) return;
        if (cart.length === 0) { container.innerHTML = '<div class="text-gray-500 text-center">Cart empty</div>'; document.getElementById('cart-total').innerText = '0'; return; }
        let total = 0;
        let html = '';
        cart.forEach((item, idx) => {
            let subtotal = item.price * item.qty;
            total += subtotal;
            html += `<div class="flex justify-between items-center border-b py-2">
                        <div><span class="font-medium">${item.name}</span> x ${item.qty}</div>
                        <div>UGX ${subtotal.toLocaleString()}</div>
                        <div><button onclick="updateCartItem(${idx}, -1)" class="text-red-500 px-2">-</button><button onclick="updateCartItem(${idx}, 1)" class="text-green-500 px-2">+</button></div>
                     </div>`;
        });
        container.innerHTML = html;
        document.getElementById('cart-total').innerText = total.toLocaleString();
    }
    window.updateCartItem = function(idx, delta) {
        let newQty = cart[idx].qty + delta;
        if (newQty <= 0) cart.splice(idx, 1);
        else if (newQty <= cart[idx].maxStock) cart[idx].qty = newQty;
        else alert('Not enough stock');
        renderCart();
    };
    window.renderCart = renderCart;

    function debounce(fn, delay) { let timer; return function() { clearTimeout(timer); timer = setTimeout(() => fn.apply(this, arguments), delay); }; }
    */
});
