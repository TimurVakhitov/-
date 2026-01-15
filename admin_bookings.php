<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Изменение статуса записи
if (isset($_GET['update_status'])) {
    $booking_id = $_GET['update_status'];
    $new_status = $_GET['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $booking_id]);
        $success = "✅ Статус записи обновлен!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка: " . $e->getMessage();
    }
}

// Получаем все записи с информацией о пользователях и услугах
$bookings = $pdo->query("
    SELECT b.*, u.login as user_login, u.phone, s.name as service_name, s.price 
    FROM bookings b 
    LEFT JOIN users u ON b.user_id = u.id 
    LEFT JOIN services s ON b.service_id = s.id 
    ORDER BY b.desired_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Статистика
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new,
        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
    FROM bookings
")->fetch(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>📅 Управление записями</h1>
    <p>Просмотр и управление записями клиентов на сервис</p>
</div>

<div class="admin-container">
    <!-- Статистика -->
    <div class="admin-stats">
        <div class="stat-card">
            <span class="stat-number"><?= $stats['total'] ?></span>
            <span class="stat-label">Всего записей</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <span class="stat-number"><?= $stats['new'] ?></span>
            <span class="stat-label">Новые</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
            <span class="stat-number"><?= $stats['confirmed'] ?></span>
            <span class="stat-label">Подтвержденные</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #27ae60, #229954);">
            <span class="stat-number"><?= $stats['completed'] ?></span>
            <span class="stat-label">Выполненные</span>
        </div>
    </div>

    <!-- Список записей -->
    <div class="admin-card">
        <h2>📋 Список записей</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <div class="bookings-list">
            <?php foreach ($bookings as $booking): ?>
            <div class="booking-item">
                <div class="booking-info">
                    <h3>🛠️ <?= htmlspecialchars($booking['service_name']) ?></h3>
                    <div class="booking-meta">
                        <span><strong>👤 Клиент:</strong> <?= htmlspecialchars($booking['user_login']) ?></span>
                        <span><strong>📞 Телефон:</strong> <?= htmlspecialchars($booking['phone']) ?></span>
                        <span><strong>📅 Дата:</strong> <?= date('d.m.Y H:i', strtotime($booking['desired_date'])) ?></span>
                        <span><strong>💵 Цена:</strong> <?= htmlspecialchars($booking['price']) ?> сом</span>
                        <span class="status-<?= $booking['status'] ?>">
                            <strong>📊 Статус:</strong> 
                            <?php 
                                $status_text = [
                                    'new' => '🆕 Новая',
                                    'confirmed' => '✅ Подтверждена', 
                                    'completed' => '✅ Выполнена'
                                ];
                                echo $status_text[$booking['status']];
                            ?>
                        </span>
                    </div>
                    <div class="booking-date">
                        <small>📝 Запись создана: <?= date('d.m.Y H:i', strtotime($booking['created_at'])) ?></small>
                    </div>
                </div>
                <div class="booking-actions">
                    <div class="status-buttons">
                        <strong>Изменить статус:</strong>
                        <a href="?update_status=<?= $booking['id'] ?>&status=new" 
                           class="<?= $booking['status'] == 'new' ? 'active' : '' ?>">🆕 Новая</a>
                        <a href="?update_status=<?= $booking['id'] ?>&status=confirmed" 
                           class="<?= $booking['status'] == 'confirmed' ? 'active' : '' ?>">✅ Подтвердить</a>
                        <a href="?update_status=<?= $booking['id'] ?>&status=completed" 
                           class="<?= $booking['status'] == 'completed' ? 'active' : '' ?>">✅ Выполнено</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($bookings)): ?>
                <div class="no-bookings">
                    <p>📭 Записей на сервис пока нет</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.status-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.status-buttons a {
    display: block;
    padding: 0.5rem 1rem;
    background: rgba(255,255,255,0.1);
    border-radius: 5px;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.status-buttons a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
}

.status-buttons a.active {
    background: #e67e22;
    color: white;
    border-color: #e67e22;
}

.booking-meta {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.booking-date {
    margin-top: 0.5rem;
    padding-top: 0.5rem;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.no-bookings {
    text-align: center;
    padding: 3rem;
    color: #95a5a6;
    font-size: 1.2rem;
}
</style>

<?php include_once 'includes/footer.php'; ?>