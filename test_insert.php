<?php
require 'db.php';

echo "<pre>";
echo "1. Подключение к БД: " . (isset($pdo) ? '✅' : '❌') . "\n";

$name = "Тест Тест Тест";
$phone = "+79991234567";
$email = "test@test.ru";
$dob = "2000-01-01";
$gender = "male";
$bio = "Тестовая биография";

$stmt = $pdo->prepare("INSERT INTO application (name, phone, email, dob, gender, bio) VALUES (?, ?, ?, ?, ?, ?)");
$result = $stmt->execute([$name, $phone, $email, $dob, $gender, $bio]);

if ($result) {
    $appId = $pdo->lastInsertId();
    echo "2. Вставка в application: ✅, ID = $appId\n";
    
    $username = 'test_user_' . time();
    $password = 'test123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, application_id) VALUES (?, ?, ?)");
    $result2 = $stmt->execute([$username, $hash, $appId]);
    
    if ($result2) {
        echo "3. Вставка в users: ✅\n";
        echo "Логин: $username\n";
        echo "Пароль: $password\n";
    } else {
        echo "3. Вставка в users: ❌\n";
        print_r($stmt->errorInfo());
    }
} else {
    echo "2. Вставка в application: ❌\n";
    print_r($stmt->errorInfo());
}
echo "</pre>";
?>
