<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Нет доступа']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? 0;
$status = $input['status'] ?? '';

if (!$id || !$status) {
    echo json_encode(['success' => false, 'message' => 'Не все данные']);
    exit;
}

$stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
$success = $stmt->execute([$status, $id]);

echo json_encode(['success' => $success]);
?>