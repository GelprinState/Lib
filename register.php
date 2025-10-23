<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $snils = $_POST['snils'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $fullname = $_POST['fullname'];

    // Проверка на существование пользователя
    $stmt = $pdo->prepare("SELECT * FROM users WHERE snils = ? OR email = ?");
    $stmt->execute([$snils, $email]);
    if ($stmt->fetch()) {
        $error = "Пользователь с таким СНИЛСом или почтой уже существует.";
    } else {
        // Добавление нового пользователя
        $stmt = $pdo->prepare("INSERT INTO users (snils, email, phone, fullname) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$snils, $email, $phone, $fullname])) {
            $_SESSION['username'] = $fullname;
            header("Location: index.php");
            exit;
        } else {
            $error = "Ошибка при регистрации. Пожалуйста, попробуйте еще раз.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Регистрация</h1>
    </div>
    <div class="content">
        <form method="POST">
            <input type="text" name="snils" placeholder="СНИЛС" required>
            <input type="email" name="email" placeholder="Почта" required>
            <input type="tel" name="phone" placeholder="Номер телефона" required>
            <input type="text" name="fullname" placeholder="ФИО" required>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
