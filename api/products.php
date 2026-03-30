<?php
require_once '../config/database.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$db = getDB();

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY featured DESC, created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

echo json_encode([
    'success' => true,
    'products' => $products,
    'count' => count($products)
]);
?>