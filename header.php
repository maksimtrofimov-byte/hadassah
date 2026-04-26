<?php
// header.php - Общая шапка сайта
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>H. | Hadassah Medical - Премиальная медицина</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo" onclick="window.location.href='index.php'">H<span>.</span></div>
    <nav>
        <ul>
            <li><a href="index.php">Главная</a></li>
            <li><a href="index.php#services">Услуги</a></li>
            <li><a href="index.php#doctors">Врачи</a></li>
            <li><a href="index.php#promotions">Акции</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="profile.php">Личный кабинет</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="admin/">Админ-панель</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Выйти</a></li>
            <?php else: ?>
                <li><a href="login.php">Вход</a></li>
                <li><a href="register.php">Регистрация</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="cart-icon" id="cartIcon">
        🛒 <span id="cartCount">0</span>
    </div>
</header>

<main>