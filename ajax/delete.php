<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Нет доступа']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$type = $input['type'] ?? '';
$id = $input['id'] ?? 0;

$tableMap = [
    'appointment' => 'appointments',
    'service' => 'services',
    'doctor' => 'doctors',
    'promotion' => 'promotions'
];

if (!isset($tableMap[$type]) || !$id) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM {$tableMap[$type]} WHERE id = ?");
$success = $stmt->execute([$id]);

echo json_encode(['success' => $success]);
?>