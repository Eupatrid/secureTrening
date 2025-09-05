<?php
require_once __DIR__ . '/../../connection/connection.php';

$name = trim($_POST["name"] ?? '');
$age  = trim($_POST["age"] ?? '');
$sex  = trim($_POST["sex"] ?? '');

// простая проверка
if ($name === '' || $age === '' || $sex === '') {
    http_response_code(400);
    exit('Bad request');
}

$sql = 'INSERT INTO newtable(name, age, sex) VALUES (?, ?, ?)';
$stmt = $pdo->prepare($sql);
$stmt->execute([$name, $age, $sex]);

header('Location: /watch', true, 302); // вернись на страницу просмотра
exit;
