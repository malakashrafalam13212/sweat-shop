<?php
// Turn off error display for JSON responses
error_reporting(0);
ini_set('display_errors', 0);

// Set JSON header first
header('Content-Type: application/json');

// Include database
require_once __DIR__ . '/../config/database.php';

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid data received']);
    exit;
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$address = trim($input['address'] ?? '');
$city = trim($input['city'] ?? '');
$notes = trim($input['notes'] ?? '');
$items = $input['items'] ?? [];

// Validate required fields
if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($city)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

// Calculate total
$total = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $items));

// Generate order number
$order_number = 'SWT-' . strtoupper(substr(uniqid(), -6)) . '-' . date('dmy');

try {
    $db = getDB();
    $db->beginTransaction();
    
    // Insert order
    $stmt = $db->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, address, city, total, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $result = $stmt->execute([$order_number, $name, $email, $phone, $address, $city, $total, $notes]);
    
    if (!$result) {
        throw new Exception('Failed to insert order');
    }
    
    $order_id = $db->lastInsertId();
    
    // Insert order items
    $item_stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($items as $item) {
        $item_stmt->execute([
            $order_id,
            $item['product_id'],
            $item['name'],
            $item['price'],
            $item['quantity'],
            ''
        ]);
    }
    
    $db->commit();
    
    // Clear session cart
    session_start();
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'order_number' => $order_number,
        'total' => number_format($total, 2)
    ]);
    
} catch (Exception $e) {
    if (isset($db)) $db->rollBack();
    echo json_encode(['success' => false, 'message' => 'Order failed: ' . $e->getMessage()]);
}
?>