<?php
ini_set('display_errors', 1);
ini_set('log_errors', 0);
error_reporting(E_ALL);

echo "1. PHP работает<br>";

require 'db.php';
echo "2. База данных подключена<br>";

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
echo "3. Пользователей в БД: " . $stmt->fetchColumn() . "<br>";

echo "4. Всё работает!";
?>
