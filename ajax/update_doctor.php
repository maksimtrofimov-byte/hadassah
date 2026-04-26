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
$specialty = $input['specialty'] ?? '';
$experience = $input['experience'] ?? '';
$education = $input['education'] ?? '';
$achievements = $input['achievements'] ?? '';
$icon = $input['icon'] ?? '👨‍⚕️';

if (!$id || !$name || !$specialty) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

$stmt = $pdo->prepare("UPDATE doctors SET name = ?, specialty = ?, experience = ?, education = ?, achievements = ?, icon = ? WHERE id = ?");
$success = $stmt->execute([$name, $specialty, $experience, $education, $achievements, $icon, $id]);

echo json_encode(['success' => $success]);
?>