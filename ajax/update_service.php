<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Нет доступа']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$id = $input['id'] ?? 0;
$name = $input['name'] ?? '';
$description = $input['description'] ?? '';
$price = $input['price'] ?? 0;
$old_price = $input['old_price'] ?? null;
$is_promo = isset($input['is_promo']) ? 1 : 0;
$promo_percent = $input['promo_percent'] ?? null;

if (!$id || !$name || !$price) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

$stmt = $pdo->prepare("UPDATE services SET name = ?, description = ?, price = ?, old_price = ?, is_promo = ?, promo_percent = ? WHERE id = ?");
$success = $stmt->execute([$name, $description, $price, $old_price, $is_promo, $promo_percent, $id]);

echo json_encode(['success' => $success]);
?>