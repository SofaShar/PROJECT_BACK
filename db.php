<?php
//файл соединения с базой данных mysql
$host   = 'localhost';
$dbname = 'u82255';
$user   = 'u82255';
$pass   = '7423606';
//Подключаемся к базе
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
?>