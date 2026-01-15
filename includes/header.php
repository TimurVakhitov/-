<?php
include_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Автосервис "Курсач Тимура"</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>Автосервис "Курсач Тимура"</h1>
        </div>
        
        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="booking.php">Запись</a></li>
                <li><a href="used_parts.php">Б/У Запчасти</a></li>
                <li><a href="jobs.php">Вакансии</a></li>
                <li><a href="reviews.php">Отзывы</a></li>
                <li><a href="contacts.php">Контакты</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] == 'admin'): ?>
                        <li><a href="admin.php" style="color: #e67e22;">⚙️ Админка</a></li>
                    <?php endif; ?>
                    <li><a href="profile.php">👤 <?php echo htmlspecialchars($_SESSION['user_login']); ?></a></li>
                    <li><a href="logout.php">🚪 Выйти</a></li>
                <?php else: ?>
                    <li><a href="auth.php">Войти</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="main-content">