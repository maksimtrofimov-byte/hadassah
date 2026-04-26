<?php
require_once '../config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$doctorId = $input['doctor_id'] ?? 0;
$date = $input['date'] ?? '';

if (!$doctorId || !$date) {
    echo json_encode(['available' => []]);
    exit;
}

// Получить уже занятые времена
$stmt = $pdo->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status != 'cancelled'");
$stmt->execute([$doctorId, $date]);
$booked = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Все возможные времена (09:00 - 18:00)
$allTimes = [];
for ($h = 9; $h <= 17; $h++) {
    $allTimes[] = sprintf('%02d:00:00', $h);
    $allTimes[] = sprintf('%02d:30:00', $h);
}

$available = array_diff($allTimes, $booked);
echo json_encode(['available' => array_values($available)]);
?>