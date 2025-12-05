<?php
$host = 'localhost';
$db   = 'mysite_db';     // Измените на имя вашей БД
$user = 'root';           // Измените на вашего пользователя БД
$pass = '';               // Измените на ваш пароль

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}
?>