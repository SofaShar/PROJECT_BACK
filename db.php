<?php
//файл соединения с базой данных mysql
$host   = 'localhost';
$dbname = 'u82256';
$user   = 'u82256';
$pass   = '2761420';
//Подключаемся к базе
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
?>
