<?php
session_start();
include 'db.php';

$stmt = $pdo->query("SELECT * FROM books WHERE DATE(added_date) >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) ORDER BY added_date DESC");
$new_books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новинки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Новинки</h1>
        <div>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="profile.php"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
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
        <h2>Недавние добавления</h2>
        <?php if (!empty($new_books)): ?>
            <ul>
                <?php foreach ($new_books as $book): ?>
                    <li><?php echo htmlspecialchars($book['title']); ?> - <?php echo htmlspecialchars($book['author']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Нет новинок.</p>
        <?php endif; ?>
    </div>
</body>
</html>