<?php include_once 'includes/header.php'; 

// Получаем категории для фильтра
$categories = $pdo->query("SELECT DISTINCT category FROM used_parts WHERE category IS NOT NULL ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// Фильтрация
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';

// Формируем SQL запрос
$sql = "SELECT * FROM used_parts WHERE is_sold = FALSE";
$params = [];

if ($category_filter) {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
}

if ($search_query) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$parts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>🔧 Б/У Запчасти</h1>
    <p>Качественные запчасти с разборок по доступным ценам</p>
</div>

<div class="admin-container">
    <!-- Фильтры и поиск -->
    <div class="admin-card">
        <h2>🔍 Поиск и фильтрация</h2>
        <form method="GET" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="search">Поиск по названию:</label>
                    <input type="text" id="search" name="search" value="<?= htmlspecialchars($search_query) ?>" 
                           placeholder="Введите название запчасти...">
                </div>
                <div class="form-group">
                    <label for="category">Категория:</label>
                    <select id="category" name="category">
                        <option value="">Все категории</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" 
                                <?= $category_filter == $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center; margin-top: 1rem;">
                <button type="submit" class="cta-button">🔍 Применить фильтры</button>
                <a href="used_parts.php" class="delete-btn">🔄 Сбросить</a>
            </div>
        </form>
    </div>

    <!-- Результаты -->
    <div class="admin-card">
        <h2>📦 Найдено запчастей: <?= count($parts) ?></h2>
        
        <div class="services-list">
            <?php if ($parts): ?>
                <?php foreach ($parts as $part): ?>
                <div class="service-item">
                    <div class="service-info">
                        <h3><?= htmlspecialchars($part['name']) ?></h3>
                        <p><?= htmlspecialchars($part['description']) ?></p>
                        <div class="service-meta">
                            <span class="price">💵 <?= htmlspecialchars($part['price']) ?> сом</span>
                            <span class="duration">🏷️ <?= htmlspecialchars($part['category']) ?></span>
                            <span style="color: #27ae60;">✅ В наличии</span>
                        </div>
                    </div>
                    <div class="service-actions">
                        <a href="contacts.php" class="cta-button">📞 Узнать подробности</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #95a5a6;">
                    <h3>😔 Ничего не найдено</h3>
                    <p>Попробуйте изменить параметры поиска или посмотрите другие категории</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>