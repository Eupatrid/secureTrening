<?php
// Подключение к MySQL через PDO
$host = "localhost";   // сервер БД
$db   = "newdb";       // имя базы
$user = "root";        // логин (по умолчанию в XAMPP root)
$pass = "";            // пароль (в XAMPP у root обычно пустой)
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    // Включаем выброс ошибок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Отключаем эмуляцию prepared statements
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}
