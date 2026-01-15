<?php include_once 'includes/header.php'; ?>

<div class="page-header">
    <h1>Личный кабинет</h1>
    <p>Войдите или зарегистрируйтесь для доступа к дополнительным возможностям</p>
</div>

<div class="auth-container">
    <div class="auth-form">
        <h2>Вход</h2>
        
        <?php
        // Обработка входа
        if (isset($_POST['login_submit'])) {
            $login = trim($_POST['login']);
            $password = trim($_POST['password']);
            
            if (!empty($login) && !empty($password)) {
                try {
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
                    $stmt->execute([$login]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($user && password_verify($password, $user['password_hash'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_login'] = $user['login'];
                        $_SESSION['user_role'] = $user['role'];
                        
                        echo '<div class="success-message">✅ Успешный вход! Перенаправление...</div>';
                        header("Refresh: 2; URL=index.php");
                    } else {
                        echo '<div class="error-message">❌ Неверный логин или пароль</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="error-message">❌ Ошибка: ' . $e->getMessage() . '</div>';
                }
            } else {
                echo '<div class="error-message">❌ Заполните все поля</div>';
            }
        }
        ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="login">Логин:</label>
                <input type="text" id="login" name="login" required>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" name="login_submit" class="cta-button">Войти</button>
        </form>
        
        <p style="margin-top: 1rem; text-align: center;">
            <strong>Тестовый админ:</strong><br>
            Логин: admin<br>
            Пароль: admin123
        </p>
    </div>
    
    <div class="auth-form">
        <h2>Регистрация</h2>
        
        <?php
        // Обработка регистрации
        if (isset($_POST['register_submit'])) {
            $login = trim($_POST['reg_login']);
            $email = trim($_POST['reg_email']);
            $password = trim($_POST['reg_password']);
            $phone = trim($_POST['reg_phone']);
            
            if (!empty($login) && !empty($email) && !empty($password)) {
                try {
                    // Проверяем нет ли такого логина
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
                    $stmt->execute([$login, $email]);
                    
                    if ($stmt->fetch()) {
                        echo '<div class="error-message">❌ Логин или email уже заняты</div>';
                    } else {
                        $password_hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("INSERT INTO users (login, email, password_hash, phone) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$login, $email, $password_hash, $phone]);
                        
                        echo '<div class="success-message">✅ Регистрация успешна! Теперь войдите.</div>';
                    }
                } catch(PDOException $e) {
                    echo '<div class="error-message">❌ Ошибка регистрации: ' . $e->getMessage() . '</div>';
                }
            } else {
                echo '<div class="error-message">❌ Заполните все обязательные поля</div>';
            }
        }
        ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="reg_login">Логин:</label>
                <input type="text" id="reg_login" name="reg_login" required>
            </div>
            
            <div class="form-group">
                <label for="reg_email">Email:</label>
                <input type="email" id="reg_email" name="reg_email" required>
            </div>
            
            <div class="form-group">
                <label for="reg_password">Пароль:</label>
                <input type="password" id="reg_password" name="reg_password" required>
            </div>
            
            <div class="form-group">
                <label for="reg_phone">Телефон:</label>
                <input type="tel" id="reg_phone" name="reg_phone" value="+996">
            </div>
            
            <button type="submit" name="register_submit" class="cta-button">Зарегистрироваться</button>
        </form>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>