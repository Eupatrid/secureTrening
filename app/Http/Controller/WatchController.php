<?php

namespace App\Http\Controller;

use App\RMVC\Route\Route;
use App\RMVC\view\View;

class WatchController extends Controller
{

    public function index()
    {
        return View::view('watch.index');
    }

public function store() {
    require __DIR__ . '/../../../connection/connection.php';

    $name = trim($_POST["name"] ?? '');
    $age  = trim($_POST["age"] ?? '');
    $sex  = trim($_POST["sex"] ?? '');

    if ($name === '' || $age === '' || $sex === '') {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Bad request'], JSON_UNESCAPED_UNICODE);
        return;
    }

    $stmt = $pdo->prepare('INSERT INTO newtable(name, age, sex) VALUES (?, ?, ?)');
    $stmt->execute([$name, $age, $sex]);
    $id = $pdo->lastInsertId();

    header('Content-Type: application/json; charset=utf-8');
    http_response_code(201);
    echo json_encode(['status'=>'ok','id'=>$id,'name'=>$name], JSON_UNESCAPED_UNICODE);
}


    public function listNames()
    {
        require __DIR__ . '/../../../connection/connection.php';
        header('Content-Type: application/json; charset=utf-8');

        // вернём список уникальных имён (массив строк)
        $stmt = $pdo->query('SELECT DISTINCT name FROM newtable ORDER BY name');
        $names = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        echo json_encode($names, JSON_UNESCAPED_UNICODE);
    }

    public function findByName() {
    require __DIR__ . '/../../../connection/connection.php';
    header('Content-Type: application/json; charset=utf-8');

    $name = trim($_GET['name'] ?? '');

    if ($name === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Имя не передано']);
        return;
    }

    $stmt = $pdo->prepare('SELECT id, name, age, sex FROM newtable WHERE name = ? LIMIT 1');
    $stmt->execute([$name]);
    $person = $stmt->fetch(\PDO::FETCH_ASSOC);

    if (!$person) {
        http_response_code(404);
        echo json_encode(['error' => 'Не найден']);
        return;
    }

    echo json_encode($person, JSON_UNESCAPED_UNICODE);
}
}
