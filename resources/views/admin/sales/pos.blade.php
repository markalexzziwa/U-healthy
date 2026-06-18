@extends('layouts.app')

@section('title', 'Point of Sale - THE MATRIX')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT COLUMN: Products -->
            <div class="lg:col-span-2 space-y-4">

                <!-- Search bar -->
                <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" id="product-search" placeholder="Search medicines..."
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-matrix-green focus:border-transparent transition-all">
                    </div>
                </div>

                <!-- Product grid -->
                <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Products</h3>
                        <span id="product-count" class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Loading...</span>
                    </div>
                    <div id="product-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-4 max-h-[28rem] overflow-y-auto pr-1">
                        <div class="col-span-full text-center text-gray-500 py-8">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Loading products...
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Cart & Checkout -->
            <div class="space-y-4">
                <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20 border border-gray-100">

                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">Current Sale</h3>
                        <span id="cart-count" class="text-xs bg-matrix-green text-white px-2 py-1 rounded-full">0 items</span>
                    </div>

                    <!-- Cart items list -->
                    <div id="cart-items" class="space-y-3 max-h-72 overflow-y-auto mb-4 pr-1">
                        <div class="text-center text-gray-500 py-8">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Cart is empty
                        </div>
                    </div>

                    <!-- Checkout summary -->
                    <div class="border-t border-gray-200 pt-4 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span id="subtotal" class="font-medium text-gray-800">UGX 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tax (0%)</span>
                            <span class="text-gray-800">UGX 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold pt-3 border-t border-gray-200">
                            <span class="text-gray-900">Total</span>
                            <span id="cart-total" class="text-matrix-green">UGX 0</span>
                        </div>
                    </div>

                    <!-- Customer & payment -->
                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Customer name <span class="text-gray-400 font-normal">(optional)</span></label>
                            <input type="text" id="customer-name" placeholder="Walk-in customer"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-matrix-green focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount paid <span class="text-gray-400">(UGX)</span></label>
                            <input type="number" id="amount-received" placeholder="0" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-matrix-green focus:border-transparent transition-all">
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 rounded-lg px-3 py-2">
                            <span class="text-sm text-gray-600">Change</span>
                            <span class="text-sm font-bold text-gray-900"><span id="change-amount">0</span> UGX</span>
                        </div>
                        <button id="checkout-btn" class="w-full bg-matrix-green text-white py-3 rounded-lg font-semibold hover:opacity-90 transition-opacity shadow-md active:scale-[0.98]">
                            Complete Sale
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="checkout-form" method="POST" action="{{ route('sales.store') }}" class="hidden">
        @csrf
        <input type="hidden" name="items" id="cart-items-json">
        <input type="hidden" name="customer_name" id="form-customer-name">
    </form>

    <script>
        let cart = [];
        let products = [];

        function loadProducts() {
            fetch('/api/products/search?q=')
                .then(res => res.json())
                .then(data => {
                    products = data;
                    renderProductGrid(products);
                    document.getElementById('product-count').innerText = `${products.length} products`;
                })
                .catch(err => {
                    console.error('Failed to load products:', err);
                    document.getElementById('product-grid').innerHTML = `
                        <div class="col-span-full text-center text-red-500 py-8">
                            <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Error loading products
                        </div>`;
                    document.getElementById('product-count').innerText = '0 products';
                });
        }

        function renderProductGrid(productList) {
            const container = document.getElementById('product-grid');
            if (!productList.length) {
                container.innerHTML = `
                    <div class="col-span-full text-center text-gray-500 py-8">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        No products available
                    </div>`;
                return;
            }
            container.innerHTML = productList.map(p => `
                <div class="product-card border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-matrix-green hover:shadow-md transition-all duration-200 bg-white group"
                     data-id="${p.id}"
                     data-name="${p.name.replace(/'/g, "\\'")}"
                     data-price="${p.price}"
                     data-stock="${p.quantity}">
                    <div class="font-semibold text-gray-800 group-hover:text-matrix-green transition-colors">${p.name}</div>
                    <div class="text-xs text-gray-500 mt-1">${p.category?.name || 'General'}</div>
                    <div class="text-sm font-bold text-matrix-green mt-2">UGX ${Number(p.price).toLocaleString()}</div>
                    <div class="text-xs mt-1 ${p.quantity <= 10 ? 'text-red-500 font-medium' : 'text-gray-400'}">
                        ${p.quantity <= 10 ? '⚠ Low stock: ' : 'Stock: '}${p.quantity}
                    </div>
                </div>
            `).join('');

            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', () => {
                    const id = parseInt(card.dataset.id);
                    const name = card.dataset.name;
                    const price = parseFloat(card.dataset.price);
                    let stock = parseInt(card.dataset.stock) || 0;
                    addToCart({ id, name, price, maxStock: stock });
                });
            });
        }

        function addToCart(product) {
            const existing = cart.find(item => item.id == product.id);
            if (existing) {
                if (existing.quantity < existing.maxStock) {
                    existing.quantity++;
                } else {
                    alert(`Only ${existing.maxStock} units available for ${product.name}`);
                }
            } else {
                if (product.maxStock > 0) {
                    cart.push({
                        id: product.id,
                        name: product.name,
                        price: product.price,
                        quantity: 1,
                        maxStock: product.maxStock
                    });
                } else {
                    alert(`${product.name} is out of stock`);
                }
            }
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const totalSpan = document.getElementById('cart-total');
            const subtotalSpan = document.getElementById('subtotal');
            const cartCount = document.getElementById('cart-count');

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-gray-500 py-8">
                        <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Cart is empty
                    </div>`;
                totalSpan.innerText = 'UGX 0';
                subtotalSpan.innerText = 'UGX 0';
                cartCount.innerText = '0 items';
                updateChange();
                return;
            }

            let total = 0;
            let itemCount = 0;
            let html = '';
            cart.forEach((item, idx) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                itemCount += item.quantity;
                html += `
                    <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                        <div class="flex-1 min-w-0 mr-3">
                            <div class="font-medium text-gray-800 truncate">${item.name}</div>
                            <div class="text-xs text-gray-500">UGX ${item.price.toLocaleString()} each</div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <div class="flex items-center border border-gray-300 rounded-md bg-white shadow-sm">
                                <button onclick="updateQuantity(${idx}, -1)" class="w-7 h-7 flex items-center justify-center text-red-500 hover:bg-red-50 rounded-l transition-colors">−</button>
                                <span class="w-8 text-center text-sm font-medium text-gray-800">${item.quantity}</span>
                                <button onclick="updateQuantity(${idx}, 1)" class="w-7 h-7 flex items-center justify-center text-green-600 hover:bg-green-50 rounded-r transition-colors">+</button>
                            </div>
                            <div class="text-right min-w-[80px] font-semibold text-gray-800 text-sm">UGX ${subtotal.toLocaleString()}</div>
                            <button onclick="removeFromCart(${idx})" class="text-gray-400 hover:text-red-500 w-6 h-6 flex items-center justify-center transition-colors ml-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
            totalSpan.innerText = `UGX ${total.toLocaleString()}`;
            subtotalSpan.innerText = `UGX ${total.toLocaleString()}`;
            cartCount.innerText = `${itemCount} item${itemCount !== 1 ? 's' : ''}`;
            updateChange();
        }

        window.updateQuantity = function(idx, delta) {
            const newQty = cart[idx].quantity + delta;
            if (newQty <= 0) {
                cart.splice(idx, 1);
            } else if (newQty <= cart[idx].maxStock) {
                cart[idx].quantity = newQty;
            } else {
                alert(`Only ${cart[idx].maxStock} units available for ${cart[idx].name}`);
            }
            renderCart();
        };

        window.removeFromCart = function(idx) {
            cart.splice(idx, 1);
            renderCart();
        };

        function updateChange() {
            const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            const received = parseFloat(document.getElementById('amount-received').value) || 0;
            const change = received - total;
            document.getElementById('change-amount').innerText = change >= 0 ? change.toLocaleString() : '0';
        }

        // Event listeners
        document.getElementById('amount-received').addEventListener('input', updateChange);
        document.getElementById('product-search').addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            const filtered = products.filter(p =>
                p.name.toLowerCase().includes(term) ||
                (p.generic_name && p.generic_name.toLowerCase().includes(term)) ||
                (p.batch_number && p.batch_number.toLowerCase().includes(term))
            );
            renderProductGrid(filtered);
            document.getElementById('product-count').innerText = `${filtered.length} product${filtered.length !== 1 ? 's' : ''}`;
        });
        document.getElementById('checkout-btn').addEventListener('click', () => {
            if (cart.length === 0) { alert('Cart is empty'); return; }
            const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            const received = parseFloat(document.getElementById('amount-received').value) || 0;
            if (received < total) { alert('Insufficient amount received'); return; }
            const itemsToSend = cart.map(i => ({ id: i.id, quantity: i.quantity }));
            document.getElementById('cart-items-json').value = JSON.stringify(itemsToSend);
            document.getElementById('form-customer-name').value = document.getElementById('customer-name').value;
            document.getElementById('checkout-form').submit();
        });

        loadProducts();
    </script>
@endsection
