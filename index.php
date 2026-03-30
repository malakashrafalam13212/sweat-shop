<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get products from database
$db = getDB();
$products = $db->query("SELECT * FROM products ORDER BY featured DESC, created_at DESC")->fetchAll();
$categories = $db->query("SELECT DISTINCT category FROM products")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweets Shop - Fresh Baked Goods</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fefaf5;
            color: #4a3728;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
            color: #c49a6c;
        }

        .logo-icon {
            font-size: 28px;
        }

        .nav {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-link {
            text-decoration: none;
            color: #5a3e2e;
            font-weight: 500;
            transition: color 0.3s;
            cursor: pointer;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #c49a6c;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 8px 35px 8px 12px;
            border: 1px solid #e0d6ce;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            width: 200px;
        }

        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b9a28c;
        }

        .cart-btn {
            background: #c49a6c;
            border: none;
            padding: 8px 16px;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
        }

        .cart-btn:hover {
            background: #a87b4e;
        }

        .cart-count {
            background: #4a3728;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* Hero */
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #f9e5d8 0%, #fefaf5 100%);
            border-radius: 0 0 30px 30px;
            margin-bottom: 40px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .hero h1 span {
            color: #c49a6c;
        }

        .hero p {
            color: #7a5a44;
            margin-bottom: 20px;
        }

        .hero-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-badges span {
            background: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        /* Products */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .products-header h2 {
            font-size: 28px;
        }

        .category-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: white;
            border: 1px solid #e0d6ce;
            padding: 6px 16px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: #c49a6c;
            border-color: #c49a6c;
            color: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            height: 200px;
            background: #f5ede5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            position: relative;
        }

        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #c49a6c;
            color: white;
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 15px;
        }

        .product-info {
            padding: 15px;
        }

        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .product-category {
            font-size: 12px;
            color: #b9a28c;
            margin-bottom: 8px;
        }

        .product-desc {
            font-size: 13px;
            color: #7a5a44;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: #c49a6c;
            margin-bottom: 12px;
        }

        .add-to-cart {
            width: 100%;
            background: #f5ede5;
            border: none;
            padding: 10px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .add-to-cart:hover {
            background: #c49a6c;
            color: white;
        }

        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            max-width: 90vw;
            height: 100vh;
            background: white;
            z-index: 1000;
            transition: right 0.3s;
            display: flex;
            flex-direction: column;
            box-shadow: -2px 0 20px rgba(0, 0, 0, 0.1);
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        .cart-overlay.open {
            display: block;
        }

        .cart-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .cart-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0e8e0;
        }

        .cart-item-img {
            width: 60px;
            height: 60px;
            background: #f5ede5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .cart-item-price {
            font-size: 13px;
            color: #c49a6c;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            background: #f0e8e0;
            border: none;
            border-radius: 50%;
            cursor: pointer;
        }

        .cart-item-total {
            font-weight: 600;
            min-width: 70px;
            text-align: right;
        }

        .remove-item {
            color: #c49a6c;
            cursor: pointer;
            font-size: 18px;
        }

        .cart-footer {
            padding: 20px;
            border-top: 1px solid #eee;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .checkout-btn {
            width: 100%;
            background: #c49a6c;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Modals */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1100;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal.open {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-body input,
        .modal-body textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #e0d6ce;
            border-radius: 10px;
            font-family: inherit;
        }

        .modal-body textarea {
            resize: vertical;
            min-height: 80px;
        }

        .submit-order {
            width: 100%;
            background: #c49a6c;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
        }

        .success-content {
            text-align: center;
            padding: 40px;
        }

        .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .order-number {
            display: none;
            background: #f5ede5;
            padding: 10px;
            border-radius: 10px;
            font-family: monospace;
            margin: 15px 0;
        }

        /* Footer */
        .footer {
            background: #4a3728;
            color: #d4c4b8;
            padding: 40px 0 20px;
            margin-top: 50px;
        }

        .footer-inner {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-col h4 {
            color: #c49a6c;
            margin-bottom: 15px;
        }

        .footer-col a {
            display: block;
            color: #d4c4b8;
            text-decoration: none;
            margin-bottom: 8px;
            cursor: pointer;
        }

        .footer-col a:hover {
            color: #c49a6c;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #5e4232;
            font-size: 13px;
        }

        .loading,
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #b9a28c;
            grid-column: 1/-1;
        }

        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #4a3728;
            color: #c49a6c;
            padding: 10px 20px;
            border-radius: 25px;
            z-index: 2000;
            animation: fadeOut 2s forwards;
        }

        @keyframes fadeOut {
            0% {
                opacity: 1;
            }

            70% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                visibility: hidden;
            }
        }

        @media (max-width: 768px) {
            .header-inner {
                flex-direction: column;
            }

            .nav {
                justify-content: center;
            }

            .hero h1 {
                font-size: 32px;
            }

            .products-header {
                flex-direction: column;
                text-align: center;
            }

            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="#" class="logo" onclick="resetFilters(); return false;">
                    <span class="logo-icon">🍰</span>
                    <span class="logo-text">Sweets Shop</span>
                </a>

                <nav class="nav">
                    <a href="#" class="nav-link active" data-cat="" onclick="filterCategory(''); return false;">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="#" class="nav-link" data-cat="<?= htmlspecialchars($cat) ?>" onclick="filterCategory('<?= htmlspecialchars($cat) ?>'); return false;"><?= htmlspecialchars($cat) ?></a>
                    <?php endforeach; ?>
                </nav>

                <div class="header-actions">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Search sweets..." onkeyup="handleSearch()">
                        <span class="search-icon">🔍</span>
                    </div>
                    <button class="cart-btn" onclick="openCart()">
                        🛒 <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="hero">
                <h1>Freshly Baked <span>with Love</span></h1>
                <p>Delicious cakes, cookies, and pastries made fresh daily. Order now for same-day delivery!</p>
                <div class="hero-badges">
                    <span>🍰 Fresh Daily</span>
                    <span>🚚 Fast Delivery</span>
                    <span>💳 Cash on Delivery</span>
                </div>
            </div>

            <div class="products-header">
                <h2>Our Sweet Treats</h2>
                <div class="category-filters">
                    <button class="filter-btn active" data-cat="" onclick="filterCategory('')">All</button>
                    <?php foreach ($categories as $cat): ?>
                        <button class="filter-btn" data-cat="<?= htmlspecialchars($cat) ?>" onclick="filterCategory('<?= htmlspecialchars($cat) ?>')"><?= htmlspecialchars($cat) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="products-grid" id="productsGrid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?= htmlspecialchars($product['category']) ?>" data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>" data-desc="<?= htmlspecialchars(strtolower($product['description'])) ?>">
                        <div class="product-image">
                            🍰
                            <?php if ($product['featured']): ?>
                                <span class="product-badge">Featured</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                            <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
                            <div class="product-desc"><?= htmlspecialchars(substr($product['description'], 0, 60)) ?>...</div>
                            <div class="product-price">EGP <?= number_format($product['price'], 2) ?></div>
                            <button class="add-to-cart" onclick="addToCart(<?= $product['id'] ?>, '<?= addslashes($product['name']) ?>', <?= $product['price'] ?>)">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-inner">
                <div class="footer-col">
                    <h4>Sweets Shop</h4>
                    <p>Freshly baked goods delivered to your doorstep. Made with love daily.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <a onclick="filterCategory(''); return false;">Home</a>
                    <?php foreach ($categories as $cat): ?>
                        <a onclick="filterCategory('<?= htmlspecialchars($cat) ?>'); return false;"><?= htmlspecialchars($cat) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p>📞 +20 123 456 7890</p>
                    <p>✉️ hello@sweetshop.com</p>
                    <p>📍 Cairo, Egypt</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Sweets Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Your Cart 🛒</h3>
            <button class="close-cart" onclick="closeCart()">×</button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="empty-state">Your cart is empty 🍰</div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <strong id="cartTotal">EGP 0.00</strong>
            </div>
            <button class="checkout-btn" onclick="openCheckout()">Checkout</button>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal" id="checkoutModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Complete Your Order</h3>
                <button class="close-cart" onclick="closeCheckout()">×</button>
            </div>
            <div class="modal-body">
                <form id="checkoutForm" onsubmit="return false;">
                    <input type="text" id="name" placeholder="Full Name" required>
                    <input type="email" id="email" placeholder="Email" required>
                    <input type="tel" id="phone" placeholder="Phone Number" required>
                    <input type="text" id="address" placeholder="Delivery Address" required>
                    <input type="text" id="city" placeholder="City" required>
                    <textarea id="notes" placeholder="Special instructions (optional)"></textarea>
                    <button type="button" class="submit-order" onclick="placeOrder()">Place Order</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal" id="successModal">
        <div class="modal-content success-content">
            <div class="success-icon">🎉</div>
            <h3>Order Confirmed!</h3>
            <p>Your order has been placed successfully.</p>
            <p class="order-number" id="orderNumber"></p>
            <button class="submit-order mt-3" onclick="closeSuccess()">Continue Shopping</button>
        </div>
    </div>

    <script>
        // Cart state
        let cart = JSON.parse(localStorage.getItem('sweetCart') || '{}');

        // Current filters
        let currentCategory = '';

        // Update cart display
        function updateCartBadge() {
            const count = Object.values(cart).reduce((sum, item) => sum + item.quantity, 0);
            const cartCount = document.getElementById('cartCount');
            if (cartCount) cartCount.textContent = count;
            localStorage.setItem('sweetCart', JSON.stringify(cart));
            renderCart();
        }

        // Render cart sidebar
        function renderCart() {
            const container = document.getElementById('cartItems');
            const cartTotalEl = document.getElementById('cartTotal');

            if (!container) return;

            const cartItems = Object.values(cart);

            if (cartItems.length === 0) {
                container.innerHTML = '<div class="empty-state">Your cart is empty 🍰</div>';
                if (cartTotalEl) cartTotalEl.textContent = 'EGP 0.00';
                return;
            }

            let total = 0;
            container.innerHTML = cartItems.map(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                return `
                    <div class="cart-item">
                        <div class="cart-item-img">🍰</div>
                        <div class="cart-item-info">
                            <div class="cart-item-name">${escapeHtml(item.name)}</div>
                            <div class="cart-item-price">EGP ${formatPrice(item.price)}</div>
                            <div class="cart-item-qty">
                                <button class="qty-btn" onclick="updateQty(${item.product_id}, ${item.quantity - 1})">-</button>
                                <span>${item.quantity}</span>
                                <button class="qty-btn" onclick="updateQty(${item.product_id}, ${item.quantity + 1})">+</button>
                            </div>
                        </div>
                        <div class="cart-item-total">EGP ${formatPrice(itemTotal)}</div>
                        <span class="remove-item" onclick="removeFromCart(${item.product_id})">🗑️</span>
                    </div>
                `;
            }).join('');

            if (cartTotalEl) cartTotalEl.textContent = `EGP ${formatPrice(total)}`;
        }

        // Add to cart
        function addToCart(productId, name, price) {
            if (cart[productId]) {
                cart[productId].quantity++;
            } else {
                cart[productId] = {
                    product_id: productId,
                    name: name,
                    price: price,
                    quantity: 1
                };
            }
            updateCartBadge();
            showToast('Added to cart! 🍰');
        }

        function updateQty(productId, qty) {
            if (qty <= 0) {
                removeFromCart(productId);
            } else if (cart[productId]) {
                cart[productId].quantity = qty;
                updateCartBadge();
            }
        }

        function removeFromCart(productId) {
            delete cart[productId];
            updateCartBadge();
            showToast('Item removed');
        }

        // Filter products
        function filterProducts() {
            const searchTerm = document.getElementById('searchInput')?.value.toLowerCase() || '';
            const cards = document.querySelectorAll('.product-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const category = card.dataset.category;
                const name = card.dataset.name;
                const desc = card.dataset.desc;

                const matchesCategory = !currentCategory || category === currentCategory;
                const matchesSearch = !searchTerm || name.includes(searchTerm) || desc.includes(searchTerm);

                if (matchesCategory && matchesSearch) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const grid = document.getElementById('productsGrid');
            const emptyMsg = document.querySelector('.empty-state-msg');

            if (visibleCount === 0 && grid && !document.querySelector('.empty-state-msg')) {
                const emptyDiv = document.createElement('div');
                emptyDiv.className = 'empty-state empty-state-msg';
                emptyDiv.innerHTML = '<p>No sweets found 🍰</p>';
                grid.appendChild(emptyDiv);
            } else if (visibleCount > 0) {
                const emptyMsgEl = document.querySelector('.empty-state-msg');
                if (emptyMsgEl) emptyMsgEl.remove();
            }
        }

        function filterCategory(cat) {
            currentCategory = cat;

            // Update active states
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.cat === cat);
            });
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.toggle('active', link.dataset.cat === cat);
            });

            filterProducts();
        }

        function resetFilters() {
            currentCategory = '';
            document.getElementById('searchInput').value = '';
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.cat === '');
            });
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.toggle('active', link.dataset.cat === '');
            });
            filterProducts();
        }

        function handleSearch() {
            filterProducts();
        }

        // Cart functions
        function openCart() {
            document.getElementById('cartSidebar').classList.add('open');
            document.getElementById('cartOverlay').classList.add('open');
        }

        function closeCart() {
            document.getElementById('cartSidebar').classList.remove('open');
            document.getElementById('cartOverlay').classList.remove('open');
        }

        function openCheckout() {
            if (Object.keys(cart).length === 0) {
                showToast('Your cart is empty!');
                return;
            }
            closeCart();
            document.getElementById('checkoutModal').classList.add('open');
        }

        function closeCheckout() {
            document.getElementById('checkoutModal').classList.remove('open');
        }

        function closeSuccess() {
            document.getElementById('successModal').classList.remove('open');
            cart = {};
            updateCartBadge();
            location.reload();
        }

        async function placeOrder() {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();
            const city = document.getElementById('city').value.trim();
            const notes = document.getElementById('notes').value.trim();

            if (!name || !email || !phone || !address || !city) {
                showToast('Please fill all required fields');
                return;
            }

            const orderData = {
                name,
                email,
                phone,
                address,
                city,
                notes,
                items: Object.values(cart)
            };

            try {
                const res = await fetch('api/checkout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(orderData)
                });

                const data = await res.json();

                if (data.success) {
                    closeCheckout();
                    document.getElementById('orderNumber').textContent = `Order #${data.order_number}`;
                    document.getElementById('successModal').classList.add('open');
                    cart = {};
                    updateCartBadge();
                } else {
                    showToast(data.message || 'Order failed');
                }
            } catch (e) {
                showToast('Error: ' + e.message);
            }
        }

        function showToast(msg) {
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = msg;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        function formatPrice(price) {
            return parseFloat(price).toLocaleString('en', {
                minimumFractionDigits: 2
            });
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateCartBadge();
            filterProducts();
        });
    </script>
</body>

</html>