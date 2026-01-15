<?php
// includes/config.php

$host = 'localhost';
$dbname = 'autoservice_db';
$username = 'root';    // стандартный пользователь WAMP
$password = '';        // стандартно пустой пароль в WAMP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// Стартуем сессию для авторизации
session_start();
?>