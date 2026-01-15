<?php include_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: auth.php");
    exit();
}

// Добавление вакансии
if (isset($_POST['add_vacancy'])) {
    $job_title = trim($_POST['job_title']);
    $description = trim($_POST['description']);
    $requirements = trim($_POST['requirements']);
    $salary = trim($_POST['salary']);
    
    if (!empty($job_title)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vacancies (job_title, description, requirements, salary) VALUES (?, ?, ?, ?)");
            $stmt->execute([$job_title, $description, $requirements, $salary]);
            $success = "✅ Вакансия успешно добавлена!";
        } catch(PDOException $e) {
            $error = "❌ Ошибка: " . $e->getMessage();
        }
    } else {
        $error = "❌ Заполните название вакансии";
    }
}

// Удаление вакансии
if (isset($_GET['delete_id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM vacancies WHERE id = ?");
        $stmt->execute([$_GET['delete_id']]);
        $success = "✅ Вакансия удалена!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка удаления: " . $e->getMessage();
    }
}

// Активация/деактивация вакансии
if (isset($_GET['toggle_active'])) {
    try {
        $stmt = $pdo->prepare("UPDATE vacancies SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$_GET['toggle_active']]);
        $success = "✅ Статус вакансии изменен!";
    } catch(PDOException $e) {
        $error = "❌ Ошибка: " . $e->getMessage();
    }
}

// Получаем все вакансии
$vacancies = $pdo->query("SELECT * FROM vacancies ORDER BY is_active DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>💼 Управление вакансиями</h1>
    <p>Добавление и управление вакансиями автосервиса</p>
</div>

<div class="admin-container">
    <!-- Форма добавления -->
    <div class="admin-card">
        <h2>➕ Добавить новую вакансию</h2>
        <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
        <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
        
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label for="job_title">Название должности:</label>
                <input type="text" id="job_title" name="job_title" placeholder="например: Автомеханик" required>
            </div>
            <div class="form-group">
                <label for="description">Описание вакансии:</label>
                <textarea id="description" name="description" rows="3" placeholder="Обязанности и условия работы"></textarea>
            </div>
            <div class="form-group">
                <label for="requirements">Требования:</label>
                <textarea id="requirements" name="requirements" rows="3" placeholder="Опыт работы, навыки и т.д."></textarea>
            </div>
            <div class="form-group">
                <label for="salary">Зарплата:</label>
                <input type="text" id="salary" name="salary" placeholder="например: от 25000 сом">
            </div>
            <button type="submit" name="add_vacancy" class="cta-button">➕ Добавить вакансию</button>
        </form>
    </div>

    <!-- Список вакансий -->
    <div class="admin-card">
        <h2>📋 Список вакансий</h2>
        <div class="vacancies-list">
            <?php foreach ($vacancies as $vacancy): ?>
            <div class="vacancy-item" style="border-left-color: <?= $vacancy['is_active'] ? '#27ae60' : '#95a5a6' ?>;">
                <div class="vacancy-info">
                    <h3>
                        <?= htmlspecialchars($vacancy['job_title']) ?>
                        <?php if (!$vacancy['is_active']): ?>
                            <span style="color: #95a5a6; font-size: 0.8em;">(НЕ АКТИВНА)</span>
                        <?php endif; ?>
                    </h3>
                    <p><strong>Описание:</strong> <?= htmlspecialchars($vacancy['description']) ?></p>
                    <p><strong>Требования:</strong> <?= htmlspecialchars($vacancy['requirements']) ?></p>
                    <div class="vacancy-meta">
                        <span class="salary">💰 <?= htmlspecialchars($vacancy['salary']) ?></span>
                        <span class="status" style="color: <?= $vacancy['is_active'] ? '#27ae60' : '#95a5a6' ?>;">
                            <?= $vacancy['is_active'] ? '✅ Активна' : '❌ Не активна' ?>
                        </span>
                    </div>
                </div>
                <div class="vacancy-actions">
                    <a href="?toggle_active=<?= $vacancy['id'] ?>" class="toggle-btn">
                        <?= $vacancy['is_active'] ? '❌ Деактивировать' : '✅ Активировать' ?>
                    </a>
                    <a href="?delete_id=<?= $vacancy['id'] ?>" class="delete-btn" 
                       onclick="return confirm('Удалить вакансию?')">🗑️ Удалить</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>