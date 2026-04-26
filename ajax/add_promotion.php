<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Нет доступа']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$title = $input['title'] ?? '';
$description = $input['description'] ?? '';
$discount_percent = $input['discount_percent'] ?? 0;
$end_date = $input['end_date'] ?? null;
$is_active = isset($input['is_active']) ? 1 : 0;

if (!$title || !$discount_percent) {
    echo json_encode(['success' => false, 'message' => 'Заполните название и скидку']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO promotions (title, description, discount_percent, end_date, is_active) VALUES (?, ?, ?, ?, ?)");
$success = $stmt->execute([$title, $description, $discount_percent, $end_date, $is_active]);

echo json_encode(['success' => $success]);
?>