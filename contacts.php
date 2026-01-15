<?php include_once 'includes/header.php'; 

// Обработка формы обратной связи
if (isset($_POST['submit_contact'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = "✅ Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.";
            $_POST = array();
        } catch(PDOException $e) {
            $error = "❌ Ошибка при отправке сообщения: " . $e->getMessage();
        }
    } else {
        $error = "❌ Заполните все поля формы";
    }
}
?>

<div class="page-header">
    <h1>📞 Контакты</h1>
    <p>Свяжитесь с нами удобным для вас способом</p>
</div>

<div class="admin-container">
    <div class="admin-card">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <!-- Контактная информация -->
            <div>
                <h2>🏢 Наш автосервис</h2>
                
                <div style="display: grid; gap: 1.5rem; margin-top: 1.5rem;">
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="background: #e67e22; color: white; padding: 0.8rem; border-radius: 50%; font-size: 1.2rem;">
                            📍
                        </div>
                        <div>
                            <h3 style="color: #e67e22; margin: 0 0 0.3rem 0;">Адрес</h3>
                            <p style="color: #e0e0e0; margin: 0;">г. Бишкек, ул. Примерная, 123</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="background: #27ae60; color: white; padding: 0.8rem; border-radius: 50%; font-size: 1.2rem;">
                            📞
                        </div>
                        <div>
                            <h3 style="color: #27ae60; margin: 0 0 0.3rem 0;">Телефон</h3>
                            <p style="color: #e0e0e0; margin: 0; font-size: 1.1rem; font-weight: bold;">+996 (702) 297-882</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="background: #3498db; color: white; padding: 0.8rem; border-radius: 50%; font-size: 1.2rem;">
                            ⏰
                        </div>
                        <div>
                            <h3 style="color: #3498db; margin: 0 0 0.3rem 0;">Режим работы</h3>
                            <p style="color: #e0e0e0; margin: 0;">Пн-Пт: 9:00 - 18:00</p>
                            <p style="color: #e0e0e0; margin: 0;">Сб: 10:00 - 16:00</p>
                            <p style="color: #e0e0e0; margin: 0;">Вс: выходной</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="background: linear-gradient(135deg, #E4405F, #C13584); color: white; padding: 0.8rem; border-radius: 50%; font-size: 1.2rem;">
                            📸
                        </div>
                        <div>
                            <h3 style="color: #E4405F; margin: 0 0 0.3rem 0;">Instagram</h3>
                            <a href="https://instagram.com/vahitov.39" target="_blank" 
                               style="color: #e0e0e0; text-decoration: none; font-weight: bold; font-size: 1.1rem;">
                                @vahitov.39
                            </a>
                            <p style="color: #b0b0b0; margin: 0.2rem 0 0 0; font-size: 0.9rem;">Следите за нашими работами</p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 2rem; padding: 1.5rem; background: rgba(52, 152, 219, 0.1); border-radius: 10px; border-left: 4px solid #3498db;">
                    <h3 style="color: #3498db; margin-top: 0;">🚗 Как нас найти?</h3>
                    <p style="color: #e0e0e0; margin-bottom: 0.5rem;">Мы находимся в центре города, рядом с главной дорогой.</p>
                    <p style="color: #e0e0e0; margin: 0;">Большая вывеска "Автосервис Курсач Тимура"</p>
                </div>
            </div>

            <!-- Форма обратной связи -->
            <div>
                <h2>💌 Обратная связь</h2>
                <p style="color: #b0b0b0; margin-bottom: 1.5rem;">Заполните форму и мы свяжемся с вами в ближайшее время</p>
                
                <?php if (isset($error)) echo "<div class='error-message'>$error</div>"; ?>
                <?php if (isset($success)) echo "<div class='success-message'>$success</div>"; ?>
                
                <form method="POST" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">👤 Ваше имя *</label>
                            <input type="text" id="name" name="name" value="<?= $_POST['name'] ?? '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">📧 Email *</label>
                            <input type="email" id="email" name="email" value="<?= $_POST['email'] ?? '' ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">💬 Сообщение *</label>
                        <textarea id="message" name="message" rows="5" required placeholder="Опишите ваш вопрос или проблему..."><?= $_POST['message'] ?? '' ?></textarea>
                    </div>
                    <button type="submit" name="submit_contact" class="cta-button" style="width: 100%; padding: 1rem;">
                        📨 Отправить сообщение
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>