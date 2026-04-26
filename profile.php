<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser($pdo);

// Получение записей пользователя
$stmt = $pdo->prepare("
    SELECT a.*, d.name as doctor_name, s.name as service_name 
    FROM appointments a 
    LEFT JOIN doctors d ON a.doctor_id = d.id 
    LEFT JOIN services s ON a.service_id = s.id 
    WHERE a.user_id = ? OR a.patient_phone = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$_SESSION['user_id'], $user['phone']]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | H.</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="profile-container">
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <div class="avatar"><?= mb_substr($user['name'], 0, 1) ?></div>
                <h3><?= htmlspecialchars($user['name']) ?></h3>
                <p><?= htmlspecialchars($user['email']) ?></p>
                <p><?= htmlspecialchars($user['phone']) ?></p>
            </div>
            <div class="profile-stats">
                <div class="stat">
                    <span class="stat-number"><?= count($appointments) ?></span>
                    <span class="stat-label">Записей</span>
                </div>
            </div>
        </div>
        
        <div class="profile-content">
            <h2>Мои записи</h2>
            <?php if (empty($appointments)): ?>
                <div class="empty-state">
                    <p>У вас пока нет записей к врачу</p>
                    <a href="index.php#doctors" class="btn-primary">Записаться сейчас</a>
                </div>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($appointments as $app): ?>
                        <div class="appointment-card">
                            <div class="appointment-status status-<?= $app['status'] ?>">
                                <?php 
                                    $statuses = ['pending' => 'Ожидает', 'confirmed' => 'Подтверждена', 'completed' => 'Завершена', 'cancelled' => 'Отменена'];
                                    echo $statuses[$app['status']];
                                ?>
                            </div>
                            <div class="appointment-info">
                                <h4><?= htmlspecialchars($app['doctor_name']) ?></h4>
                                <?php if ($app['service_name']): ?>
                                    <p>Услуга: <?= htmlspecialchars($app['service_name']) ?></p>
                                <?php endif; ?>
                                <p>📅 <?= date('d.m.Y', strtotime($app['appointment_date'])) ?> в <?= substr($app['appointment_time'], 0, 5) ?></p>
                                <?php if ($app['comment']): ?>
                                    <p>📝 <?= htmlspecialchars($app['comment']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>