<?php
function getCart() {
    return $_SESSION['cart'] ?? [];
}

function getCartCount() {
    return array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
}

function getCartTotal() {
    $total = 0;
    foreach ($_SESSION['cart'] ?? [] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function addToCart($product_id, $name, $price, $quantity = 1) {
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'product_id' => $product_id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }
    return true;
}

function updateCartItem($product_id, $quantity) {
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } elseif (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    }
}

function removeFromCart($product_id) {
    unset($_SESSION['cart'][$product_id]);
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function formatPrice($price) {
    return number_format($price, 2);
}

function generateOrderNumber() {
    return 'SWT-' . strtoupper(substr(uniqid(), -6)) . '-' . date('dmy');
}
?>