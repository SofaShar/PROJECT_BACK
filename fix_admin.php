<?php
require 'db.php';

// Новый логин и пароль
$username = 'admin';
$password = 'admin123';

// Хешируем пароль
$hash = password_hash($password, PASSWORD_DEFAULT);

// Удаляем старого админа, если есть
$pdo->prepare("DELETE FROM users WHERE username = ?")->execute([$username]);

// Вставляем нового
$stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
$stmt->execute([$username, $hash]);

echo "✅ Админ обновлён!<br>";
echo "Логин: admin<br>";
echo "Пароль: admin123<br>";
echo "Хеш: " . $hash;
?>
