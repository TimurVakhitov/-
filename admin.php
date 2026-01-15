<?php include_once 'includes/header.php'; 

// Проверяем права админа
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Статистика для админки
$services_count = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$parts_count = $pdo->query("SELECT COUNT(*) FROM used_parts WHERE is_sold = FALSE")->fetchColumn();
$bookings_count = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'new'")->fetchColumn();
$messages_count = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = FALSE")->fetchColumn();
?>

<div class="page-header">
    <h1>⚙️ Панель администратора</h1>
    <p>Управление контентом сайта</p>
</div>

<div class="admin-container">
    <!-- Статистика -->
    <div class="admin-stats">
        <div class="stat-card">
            <span class="stat-number"><?= $services_count ?></span>
            <span class="stat-label">Услуг</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
            <span class="stat-number"><?= $parts_count ?></span>
            <span class="stat-label">Запчастей в наличии</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <span class="stat-number"><?= $bookings_count ?></span>
            <span class="stat-label">Новых записей</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
            <span class="stat-number"><?= $messages_count ?></span>
            <span class="stat-label">Новых сообщений</span>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-section">
            <h2>Управление услугами</h2>
            <p>Добавление и редактирование услуг автосервиса</p>
            <a href="admin_services.php" class="admin-button">📋 Редактировать услуги</a>
        </div>
        
        <div class="admin-section">
            <h2>Управление запчастями</h2>
            <p>Добавление и управление б/у запчастями</p>
            <a href="admin_parts.php" class="admin-button">🔧 Редактировать запчасти</a>
        </div>
        
        <div class="admin-section">
            <h2>Управление вакансиями</h2>
            <p>Добавление и управление вакансиями</p>
            <a href="admin_vacancies.php" class="admin-button">💼 Редактировать вакансии</a>
        </div>
        
        <div class="admin-section">
            <h2>Просмотр записей</h2>
            <p>Просмотр и управление записями клиентов</p>
            <a href="admin_bookings.php" class="admin-button">📅 Просмотреть записи</a>
        </div>
        
        <div class="admin-section">
            <h2>Обратная связь</h2>
            <p>Просмотр сообщений от клиентов</p>
            <a href="admin_messages.php" class="admin-button">📨 Просмотреть сообщения</a>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>