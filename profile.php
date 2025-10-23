<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE fullname = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Профиль пользователя</h1>
        <div>
            <a href="profile.php"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
        </div>
</div>
    <div class="sidebar">
        <h2>Меню</h2>
        <ul>
            <li><a href="index.php">Главная</a></li>
            <li><a href="all_books.php">Все книги</a></li>
            <li><a href="genres.php">Жанры</a></li>
            <li><a href="authors.php">Авторы</a></li>
            <li><a href="new_books.php">Новинки</a></li>
            <li><a href="popular_books.php">Популярные</a></li>
            <li><a href="recommendations.php">Рекомендации</a></li>
            <li><a href="my_shelf.php">Моя полка</a></li>
        </ul>
    </div>
    <div class="content">
        <h2>Данные пользователя</h2>
        <p><strong>СНИЛС:</strong> <?php echo htmlspecialchars($user['snils']); ?></p>
        <p><strong>Почта:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Номер:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
        <p><strong>ФИО:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
        <a href="logout.php">Выйти</a>
    </div>
</body>
</html>
