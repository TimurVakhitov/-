<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

// Получаем данные пользователя
$user_id = $_SESSION['user_id'];
$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Получаем историю записей пользователя
$bookings = $pdo->prepare("
    SELECT b.*, s.name as service_name, s.price 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    WHERE b.user_id = ? 
    ORDER BY b.desired_date DESC
");
$bookings->execute([$user_id]);
$user_bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);

// Получаем отзывы пользователя
$reviews = $pdo->prepare("
    SELECT * FROM reviews 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$reviews->execute([$user_id]);
$user_reviews = $reviews->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>👤 Личный кабинет</h1>
    <p>Добро пожаловать, <?= htmlspecialchars($_SESSION['user_login']) ?>!</p>
</div>

<div class="admin-container">
    <!-- Информация о пользователе -->
    <div class="admin-card">
        <h2>📊 Мои данные</h2>
        <div class="services-list">
            <div class="service-item">
                <div class="service-info">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <p><strong>👤 Логин:</strong> <?= htmlspecialchars($user['login']) ?></p>
                            <p><strong>📧 Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                        </div>
                        <div>
                            <p><strong>📞 Телефон:</strong> <?= htmlspecialchars($user['phone'] ?? 'Не указан') ?></p>
                            <p><strong>🎯 Роль:</strong> <?= $user['role'] == 'admin' ? '👑 Администратор' : '👤 Пользователь' ?></p>
                        </div>
                    </div>
                    <p><strong>📅 Дата регистрации:</strong> <?= date('d.m.Y', strtotime($user['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- История записей -->
    <div class="admin-card">
        <h2>📅 Мои записи на сервис</h2>
        <div class="services-list">
            <?php if ($user_bookings): ?>
                <?php foreach ($user_bookings as $booking): ?>
                <div class="service-item">
                    <div class="service-info">
                        <h3>🛠️ <?= htmlspecialchars($booking['service_name']) ?></h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin: 0.5rem 0;">
                            <div>
                                <p><strong>📅 Дата:</strong> <?= date('d.m.Y H:i', strtotime($booking['desired_date'])) ?></p>
                                <p><strong>🚗 Авто:</strong> <?= htmlspecialchars($booking['car_model'] ?? 'Не указано') ?></p>
                            </div>
                            <div>
                                <p><strong>💵 Цена:</strong> <?= htmlspecialchars($booking['price']) ?> сом</p>
                                <p><strong>📊 Статус:</strong> 
                                    <span style="color: 
                                        <?= $booking['status'] == 'new' ? '#f39c12' : 
                                           ($booking['status'] == 'confirmed' ? '#27ae60' : '#95a5a6') ?>">
                                        <?= $booking['status'] == 'new' ? '🆕 Новая' : 
                                           ($booking['status'] == 'confirmed' ? '✅ Подтверждена' : '✅ Выполнена') ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <?php if (!empty($booking['comments'])): ?>
                            <p><strong>💬 Комментарий:</strong> <?= htmlspecialchars($booking['comments']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem; color: #95a5a6;">
                    <p>📭 У вас пока нет записей на сервис</p>
                    <a href="booking.php" class="cta-button" style="margin-top: 1rem;">📅 Записаться</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Мои отзывы -->
    <div class="admin-card">
        <h2>⭐ Мои отзывы</h2>
        <div class="services-list">
            <?php if ($user_reviews): ?>
                <?php foreach ($user_reviews as $review): ?>
                <div class="service-item">
                    <div class="service-info">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <h3 style="margin: 0; color: #e67e22;">Мой отзыв</h3>
                            <div style="color: #f39c12;">
                                <?= str_repeat('⭐', $review['rating']) ?>
                                <small style="color: #b0b0b0; margin-left: 0.5rem;">
                                    <?= date('d.m.Y', strtotime($review['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                        <p style="margin: 0; color: #e0e0e0; line-height: 1.5;"><?= htmlspecialchars($review['text']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem; color: #95a5a6;">
                    <p>💬 Вы еще не оставляли отзывов</p>
                    <a href="reviews.php" class="cta-button" style="margin-top: 1rem;">⭐ Оставить отзыв</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>