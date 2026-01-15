<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Добавление запчасти
if (isset($_POST['add_part'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $category = trim($_POST['category']);
    
    if (!empty($name) && !empty($price)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO used_parts (name, description, price, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $category]);
            $success = "✅ Запчасть успешно добавлена!";
        } catch(PDOException $e) {
            $error = "❌ Ошибка: " . $e->getMessage();
        }
    } else {
        $error = "❌ Заполните название и цену";
    }
}

// Удаление запчасти
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM used_parts WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $success = "✅ Запчасть удалена!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка удаления: " . $e->getMessage();
    }
}

// Пометить как проданную/доступную
if (isset($_GET['toggle_sold'])) {
    try {
        $stmt = $pdo->prepare("UPDATE used_parts SET is_sold = NOT is_sold WHERE id = ?");
        $stmt->execute([$_GET['toggle_sold']]);
        $success = "✅ Статус запчасти изменен!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка: " . $e->getMessage();
    }
}

// Получаем все запчасти
$parts = $pdo->query("SELECT * FROM used_parts ORDER BY is_sold ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>🔧 Управление запчастями</h1>
    <p>Добавление и управление б/у запчастями</p>
</div>

<div class="admin-container">
    <!-- Форма добавления -->
    <div class="admin-card">
        <h2>➕ Добавить новую запчасть</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Название запчасти:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="price">Цена (сом):</label>
                    <input type="number" id="price" name="price" step="0.01" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="category">Категория:</label>
                    <select id="category" name="category">
                        <option value="Двигатель">Двигатель</option>
                        <option value="КПП">Коробка передач</option>
                        <option value="Ходовая">Ходовая часть</option>
                        <option value="Тормоза">Тормозная система</option>
                        <option value="Электрика">Электрика</option>
                        <option value="Кузов">Кузовные детали</option>
                        <option value="Салон">Салон</option>
                        <option value="Оптика">Оптика</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Описание и состояние:</label>
                    <input type="text" id="description" name="description" placeholder="например: Состояние хорошее">
                </div>
            </div>
            <button type="submit" name="add_part" class="cta-button">➕ Добавить запчасть</button>
        </form>
    </div>

    <!-- Список запчастей -->
    <div class="admin-card">
        <h2>📦 Список запчастей</h2>
        <div class="parts-list">
            <?php foreach ($parts as $part): ?>
            <div class="part-item" style="border-left-color: <?= $part['is_sold'] ? '#e74c3c' : '#27ae60' ?>;">
                <div class="part-info">
                    <h3>
                        <?= htmlspecialchars($part['name']) ?>
                        <?php if ($part['is_sold']): ?>
                            <span style="color: #e74c3c; font-size: 0.8em;">(ПРОДАНА)</span>
                        <?php endif; ?>
                    </h3>
                    <p><?= htmlspecialchars($part['description']) ?></p>
                    <div class="part-meta">
                        <span class="price">💵 <?= htmlspecialchars($part['price']) ?> сом</span>
                        <span class="category">🏷️ <?= htmlspecialchars($part['category']) ?></span>
                        <span class="status" style="color: <?= $part['is_sold'] ? '#e74c3c' : '#27ae60' ?>;">
                            <?= $part['is_sold'] ? '❌ Продана' : '✅ В наличии' ?>
                        </span>
                    </div>
                </div>
                <div class="part-actions">
                    <a href="?toggle_sold=<?= $part['id'] ?>" class="toggle-btn">
                        <?= $part['is_sold'] ? '🔄 Вернуть в продажу' : '✅ Отметить проданной' ?>
                    </a>
                    <a href="?delete_id=<?= $part['id'] ?>" class="delete-btn" 
                       onclick="return confirm('Удалить запчасть?')">🗑️ Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>