<?php
require_once '../config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$doctorId = $input['doctor_id'] ?? 0;
$doctorName = $input['doctor_name'] ?? '';
$patientName = $input['patient_name'] ?? '';
$patientPhone = $input['patient_phone'] ?? '';
$date = $input['date'] ?? '';
$time = $input['time'] ?? '';

if (!$doctorId || !$patientName || !$patientPhone || !$date || !$time) {
    echo json_encode(['success' => false, 'message' => 'Не все поля заполнены']);
    exit;
}

// Проверка на двойную запись
$stmt = $pdo->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'");
$stmt->execute([$doctorId, $date, $time]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Это время уже занято']);
    exit;
}

$userId = $_SESSION['user_id'] ?? null;

$stmt = $pdo->prepare("INSERT INTO appointments (user_id, doctor_id, patient_name, patient_phone, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
$success = $stmt->execute([$userId, $doctorId, $patientName, $patientPhone, $date, $time]);

if ($success) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
}
?>