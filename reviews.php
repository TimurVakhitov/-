<?php include_once 'includes/header.php'; 

// Добавление отзыва
if (isset($_POST['add_review'])) {
    $rating = (int)$_POST['rating'];
    $text = trim($_POST['text']);
    
    if (!empty($text) && $rating >= 1 && $rating <= 5) {
        try {
            $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
            $user_name = isset($_SESSION['user_login']) ? $_SESSION['user_login'] : 'Аноним';
            
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, rating, text) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $rating, $text]);
            
            $success = "✅ Спасибо за ваш отзыв!";
            $_POST = array();
            
        } catch(PDOException $e) {
            $error = "❌ Ошибка при добавлении отзыва: " . $e->getMessage();
        }
    } else {
        $error = "❌ Заполните текст отзыва и выберите оценку";
    }
}

// Получаем все отзывы
$reviews = $pdo->query("
    SELECT r.*, u.login as user_name 
    FROM reviews r 
    LEFT JOIN users u ON r.user_id = u.id 
    ORDER BY r.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Статистика отзывов
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        AVG(rating) as avg_rating,
        SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_stars
    FROM reviews
")->fetch(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>⭐ Отзывы клиентов</h1>
    <p>Мнения наших клиентов о качестве обслуживания</p>
</div>

<div class="admin-container">
    <!-- Статистика -->
    <div class="admin-stats">
        <div class="stat-card">
            <span class="stat-number"><?= $stats['total'] ?></span>
            <span class="stat-label">Всего отзывов</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
            <span class="stat-number"><?= number_format($stats['avg_rating'], 1) ?></span>
            <span class="stat-label">Средняя оценка</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #27ae60, #229954);">
            <span class="stat-number"><?= $stats['five_stars'] ?></span>
            <span class="stat-label">Оценок 5⭐</span>
        </div>
    </div>

    <!-- Форма добавления отзыва -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="admin-card">
        <h2>💬 Оставить отзыв</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label>Ваша оценка:</label>
                <div style="display: flex; gap: 0.5rem;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <label style="font-size: 1.5rem; cursor: pointer;">
                            <input type="radio" name="rating" value="<?= $i ?>" 
                                   <?= ($_POST['rating'] ?? 0) == $i ? 'checked' : '' ?> style="display: none;">
                            <?= $i <= ($_POST['rating'] ?? 0) ? '⭐' : '☆' ?>
                        </label>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="text">Текст отзыва:</label>
                <textarea id="text" name="text" rows="4" required 
                          placeholder="Поделитесь вашими впечатлениями о нашем сервисе..."><?= $_POST['text'] ?? '' ?></textarea>
            </div>
            <button type="submit" name="add_review" class="cta-button">📝 Оставить отзыв</button>
        </form>
    </div>
    <?php else: ?>
    <div class="admin-card">
        <h2>💬 Хотите оставить отзыв?</h2>
        <p>Пожалуйста, <a href="auth.php" style="color: #e67e22;">войдите в систему</a>, чтобы оставить отзыв о нашем сервисе.</p>
    </div>
    <?php endif; ?>

    <!-- Список отзывов -->
    <div class="admin-card">
        <h2>📋 Все отзывы</h2>
        <div class="services-list">
            <?php if ($reviews): ?>
                <?php foreach ($reviews as $review): ?>
                <div class="service-item">
                    <div class="service-info">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <h3 style="margin: 0; color: #e67e22;">
                                <?= htmlspecialchars($review['user_name'] ?? 'Аноним') ?>
                            </h3>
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
                    <p>😔 Отзывов пока нет. Будьте первым!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>