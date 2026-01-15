<?php include_once 'includes/header.php'; 

// Получаем услуги из БД
$services = $pdo->query("SELECT * FROM services ORDER BY price ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-header">
    <h1>🛠️ Наши услуги</h1>
    <p>Полный спектр услуг по ремонту и обслуживанию автомобилей</p>
</div>

<div class="admin-container">
    <div class="admin-card">
        <h2>💎 Качественные услуги по доступным ценам</h2>
        
        <div class="services-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 2rem;">
            <?php foreach ($services as $service): ?>
            <div class="service-card" style="background: linear-gradient(135deg, rgba(45,45,45,0.9), rgba(30,30,30,0.9)); border: 1px solid #444; border-radius: 15px; padding: 2rem; transition: all 0.3s ease; border-left: 4px solid #e67e22;">
                <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                    <h3 style="color: #e67e22; margin: 0; flex: 1;"><?= htmlspecialchars($service['name']) ?></h3>
                    <div style="background: #27ae60; color: white; padding: 0.5rem 1rem; border-radius: 25px; font-weight: bold; font-size: 1.1rem;">
                        <?= htmlspecialchars($service['price']) ?> сом
                    </div>
                </div>
                
                <p style="color: #b0b0b0; margin-bottom: 1.5rem; line-height: 1.5;"><?= htmlspecialchars($service['description']) ?></p>
                
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #3498db; font-size: 0.9rem;">
                        ⏱️ <?= htmlspecialchars($service['duration']) ?>
                    </span>
                    <a href="booking.php" class="cta-button" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">
                        📅 Записаться
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #333;">
            <h3>🚗 Не нашли нужную услугу?</h3>
            <p style="color: #b0b0b0; margin-bottom: 1.5rem;">Свяжитесь с нами для консультации</p>
            <a href="contacts.php" class="cta-button">📞 Связаться с нами</a>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>