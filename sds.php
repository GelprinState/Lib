<?php
session_start();
include 'db.php';

$genre = $_GET['genre'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM books WHERE genre = ?");
$stmt->execute([$genre]);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Книги жанра: <?php echo htmlspecialchars($genre); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Книги жанра: <?php echo htmlspecialchars($genre); ?></h1>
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
        <h2>Книги жанра: <?php echo htmlspecialchars($genre); ?></h2>
        <?php if (!empty($books)): ?>
            <ul>
                <?php foreach ($books as $book): ?>
                    <li><?php echo htmlspecialchars($book['title']); ?> - <?php echo htmlspecialchars($book['author']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Нет книг в этом жанре.</p>
        <?php endif; ?>
    </div>
</body>
</html>