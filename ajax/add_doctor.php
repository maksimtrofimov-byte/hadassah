<?php
require_once '../config.php';
header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Нет доступа']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$name = $input['name'] ?? '';
$specialty = $input['specialty'] ?? '';
$experience = $input['experience'] ?? '';
$education = $input['education'] ?? '';
$achievements = $input['achievements'] ?? '';
$icon = $input['icon'] ?? '👨‍⚕️';

if (!$name || !$specialty) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя и специализацию']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO doctors (name, specialty, experience, education, achievements, icon) VALUES (?, ?, ?, ?, ?, ?)");
$success = $stmt->execute([$name, $specialty, $experience, $education, $achievements, $icon]);

echo json_encode(['success' => $success, 'id' => $pdo->lastInsertId()]);
?>