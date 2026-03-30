<?php
session_start();

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'get') {
    echo json_encode([
        'items' => array_values($_SESSION['cart'] ?? []),
        'count' => array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')),
        'total' => array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $_SESSION['cart'] ?? []))
    ]);
    exit;
}

if ($action === 'add') {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = (int)($_POST['quantity'] ?? 1);
    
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
    
    echo json_encode(['success' => true]);
    exit;
}
?>