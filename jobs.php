<?php include_once 'includes/header.php'; 

// Получаем активные вакансии
$vacancies = $pdo->query("SELECT * FROM vacancies WHERE is_active = TRUE ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>💼 Работа у нас</h1>
    <p>Присоединяйтесь к команде профессионального автосервиса</p>
</div>

<div class="admin-container">
    <div class="admin-card">
        <h2>🌟 Станьте частью нашей команды</h2>
        <p style="color: #b0b0b0; text-align: center; margin-bottom: 2rem;">Мы предлагаем стабильную работу, достойную зарплату и профессиональный рост</p>
        
        <div class="vacancies-grid" style="display: grid; gap: 1.5rem;">
            <?php if ($vacancies): ?>
                <?php foreach ($vacancies as $vacancy): ?>
                <div class="vacancy-card" style="background: linear-gradient(135deg, rgba(45,45,45,0.9), rgba(30,30,30,0.9)); border: 1px solid #444; border-radius: 15px; padding: 2rem; transition: all 0.3s ease; border-left: 4px solid #3498db;">
                    <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                        <h3 style="color: #3498db; margin: 0; flex: 1; font-size: 1.3rem;"><?= htmlspecialchars($vacancy['job_title']) ?></h3>
                        <div style="background: #e67e22; color: white; padding: 0.5rem 1rem; border-radius: 25px; font-weight: bold;">
                            💰 <?= htmlspecialchars($vacancy['salary']) ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($vacancy['description'])): ?>
                    <div style="margin-bottom: 1rem;">
                        <h4 style="color: #e67e22; margin-bottom: 0.5rem;">📝 Описание вакансии:</h4>
                        <p style="color: #e0e0e0; line-height: 1.5;"><?= htmlspecialchars($vacancy['description']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($vacancy['requirements'])): ?>
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="color: #e67e22; margin-bottom: 0.5rem;">🎯 Требования:</h4>
                        <p style="color: #e0e0e0; line-height: 1.5;"><?= htmlspecialchars($vacancy['requirements']) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div style="text-align: center;">
                        <a href="contacts.php" class="cta-button" style="padding: 0.8rem 2rem;">
                            📨 Откликнуться на вакансию
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #95a5a6;">
                    <h3>😔 Сейчас нет открытых вакансий</h3>
                    <p>Но вы всегда можете отправить нам свое резюме</p>
                    <a href="contacts.php" class="cta-button" style="margin-top: 1rem;">📨 Отправить резюме</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>