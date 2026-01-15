<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Добавление услуги
if (isset($_POST['add_service'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $duration = trim($_POST['duration']);
    
    if (!empty($name) && !empty($price)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO services (name, description, price, duration) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $duration]);
            $success = "✅ Услуга успешно добавлена!";
        } catch(PDOException $e) {
            $error = "❌ Ошибка: " . $e->getMessage();
        }
    } else {
        $error = "❌ Заполните название и цену";
    }
}

// Удаление услуги
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $success = "✅ Услуга удалена!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка удаления: " . $e->getMessage();
    }
}

// Получаем все услуги
$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>📋 Управление услугами</h1>
    <p>Добавление и редактирование услуг автосервиса</p>
</div>

<div class="admin-container">
    <!-- Форма добавления -->
    <div class="admin-card">
        <h2>➕ Добавить новую услугу</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Название услуги:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="price">Цена (сом):</label>
                    <input type="number" id="price" name="price" step="0.01" required>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Описание:</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="duration">Время выполнения:</label>
                <input type="text" id="duration" name="duration" placeholder="например: 1-2 часа">
            </div>
            <button type="submit" name="add_service" class="cta-button">➕ Добавить услугу</button>
        </form>
    </div>

    <!-- Список услуг -->
    <div class="admin-card">
        <h2>📊 Список услуг</h2>
        <div class="services-list">
            <?php foreach ($services as $service): ?>
            <div class="service-item">
                <div class="service-info">
                    <h3><?= htmlspecialchars($service['name']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <div class="service-meta">
                        <span class="price">💵 <?= htmlspecialchars($service['price']) ?> сом</span>
                        <span class="duration">⏱️ <?= htmlspecialchars($service['duration']) ?></span>
                    </div>
                </div>
                <div class="service-actions">
                    <a href="?delete_id=<?= $service['id'] ?>" class="delete-btn" 
                       onclick="return confirm('Удалить услугу?')">🗑️ Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>