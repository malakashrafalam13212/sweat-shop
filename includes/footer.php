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
                    <a href="index.php">Home</a>
                    <a href="#" onclick="showCategory('Cakes')">Cakes</a>
                    <a href="#" onclick="showCategory('Cookies')">Cookies</a>
                    <a href="#" onclick="showCategory('Pastries')">Pastries</a>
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
        <div class="cart-items" id="cartItems"></div>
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
                <button class="close-modal" onclick="closeCheckout()">×</button>
            </div>
            <div class="modal-body">
                <form id="checkoutForm">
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
            <button onclick="closeSuccess()">Continue Shopping</button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>