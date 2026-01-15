<?php include_once 'includes/header.php'; ?>

<div class="page-header">
    <h1>📅 Запись на сервис</h1>
    <p>Выберите услугу и удобное время для визита в наш автосервис</p>
</div>

<div class="booking-container">
    <?php
    // Получаем список услуг
    $services = $pdo->query("SELECT * FROM services ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    
    // Обработка формы записи
    if (isset($_POST['submit_booking'])) {
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $service_id = trim($_POST['service_id']);
        $desired_date = trim($_POST['desired_date']);
        $car_model = trim($_POST['car_model']);
        $comments = trim($_POST['comments']);
        
        if (!empty($name) && !empty($phone) && !empty($service_id) && !empty($desired_date)) {
            try {
                $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
                
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, service_id, desired_date, car_model, comments) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $service_id, $desired_date, $car_model, $comments]);
                
                $success = "✅ Запись успешно создана! Мы свяжемся с вами для подтверждения.";
                $_POST = array();
                
            } catch(PDOException $e) {
                $error = "❌ Ошибка при создании записи: " . $e->getMessage();
            }
        } else {
            $error = "❌ Заполните все обязательные поля";
        }
    }
    ?>
    
    <div class="booking-form-container">
        <div class="booking-form-card">
            <h2>📝 Форма записи</h2>
            
            <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
            <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
            
            <form method="POST" class="booking-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">👤 Ваше имя *</label>
                        <input type="text" id="name" name="name" value="<?= $_POST['name'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">📞 Телефон *</label>
                        <input type="tel" id="phone" name="phone" value="<?= $_POST['phone'] ?? '+996' ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="car_model">🚗 Модель автомобиля</label>
                    <input type="text" id="car_model" name="car_model" value="<?= $_POST['car_model'] ?? '' ?>" 
                           placeholder="например: Toyota Camry">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="service_id">🛠️ Услуга *</label>
                        <select id="service_id" name="service_id" required>
                            <option value="">-- Выберите услугу --</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= $service['id'] ?>" 
                                    <?= (($_POST['service_id'] ?? '') == $service['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($service['name']) ?> - <?= $service['price'] ?> сом
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="desired_date">📅 Желаемая дата *</label>
                        <input type="datetime-local" id="desired_date" name="desired_date" 
                               value="<?= $_POST['desired_date'] ?? '' ?>" required
                               min="<?= date('Y-m-d\TH:i') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="comments">💬 Дополнительные комментарии</label>
                    <textarea id="comments" name="comments" rows="3" 
                              placeholder="Опишите проблему или дополнительные пожелания"><?= $_POST['comments'] ?? '' ?></textarea>
                </div>
                
                <button type="submit" name="submit_booking" class="cta-button large">
                    📅 Записаться на сервис
                </button>
            </form>
        </div>
        
        <div class="booking-info-card">
            <h2>ℹ️ Информация</h2>
            <div class="info-list">
                <div class="info-item">
                    <h3>⏰ Режим работы</h3>
                    <p>Пн-Пт: 9:00 - 18:00</p>
                    <p>Сб: 10:00 - 16:00</p>
                    <p>Вс: выходной</p>
                </div>
                
                <div class="info-item">
                    <h3>📞 Контакты</h3>
                    <p>Телефон: +996 (702) 297-882</p>
                    <p>Адрес: г. Бишкек, ул. Джал 29</p>
                </div>
                
                <div class="info-item">
                    <h3>💡 Что взять с собой?</h3>
                    <p>• Водительское удостоверение</p>
                    <p>• Технический паспорт</p>
                    <p>• Ключи от автомобиля</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>