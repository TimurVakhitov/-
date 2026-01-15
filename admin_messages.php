<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Пометить как прочитанное
if (isset($_GET['mark_read'])) {
    try {
        $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = TRUE WHERE id = ?");
        $stmt->execute([$_GET['mark_read']]);
        $success = "✅ Сообщение помечено как прочитанное";
    } catch(PDOException $e) {
        $error = "❌ Ошибка: " . $e->getMessage();
    }
}

// Удаление сообщения
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $success = "✅ Сообщение удалено";
    } catch(PDOException $e) {
        $error = "❌ Ошибка удаления: " . $e->getMessage();
    }
}

// Получаем все сообщения
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Статистика
$stats = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN is_read = FALSE THEN 1 ELSE 0 END) as unread FROM contact_messages")->fetch(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>📨 Обратная связь</h1>
    <p>Просмотр сообщений от клиентов</p>
</div>

<div class="admin-container">
    <!-- Статистика -->
    <div class="admin-stats">
        <div class="stat-card">
            <span class="stat-number"><?= $stats['total'] ?></span>
            <span class="stat-label">Всего сообщений</span>
        </div>
        <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
            <span class="stat-number"><?= $stats['unread'] ?></span>
            <span class="stat-label">Непрочитанных</span>
        </div>
    </div>

    <!-- Список сообщений -->
    <div class="admin-card">
        <h2>📋 Сообщения от клиентов</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <div class="services-list">
            <?php if ($messages): ?>
                <?php foreach ($messages as $message): ?>
                <div class="service-item" style="border-left-color: <?= $message['is_read'] ? '#95a5a6' : '#e74c3c'; ?>;">
                    <div class="service-info">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <div>
                                <h3 style="color: <?= $message['is_read'] ? '#95a5a6' : '#e67e22'; ?>; margin: 0;">
                                    <?= htmlspecialchars($message['name']) ?>
                                    <?php if (!$message['is_read']): ?>
                                        <span style="background: #e74c3c; color: white; padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.7rem; margin-left: 0.5rem;">НОВОЕ</span>
                                    <?php endif; ?>
                                </h3>
                                <p style="color: #3498db; margin: 0.2rem 0 0 0;">📧 <?= htmlspecialchars($message['email']) ?></p>
                            </div>
                            <small style="color: #b0b0b0;">
                                📅 <?= date('d.m.Y H:i', strtotime($message['created_at'])) ?>
                            </small>
                        </div>
                        <p style="color: #e0e0e0; line-height: 1.5; background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 5px;">
                            <?= nl2br(htmlspecialchars($message['message'])) ?>
                        </p>
                    </div>
                    <div class="service-actions">
                        <?php if (!$message['is_read']): ?>
                            <a href="?mark_read=<?= $message['id'] ?>" class="toggle-btn">✅ Прочитано</a>
                        <?php endif; ?>
                        <a href="?delete_id=<?= $message['id'] ?>" class="delete-btn" 
                           onclick="return confirm('Удалить сообщение?')">🗑️ Удалить</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem; color: #95a5a6;">
                    <p>📭 Сообщений пока нет</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>