<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Получение рекомендаций на основе просмотренных книг
$stmt = $pdo->prepare("SELECT * FROM books WHERE genre IN (SELECT genre FROM books WHERE title IN (SELECT book_title FROM user_shelf WHERE user_id = (SELECT id FROM users WHERE fullname = ?))) LIMIT 5");
$stmt->execute([$_SESSION['username']]);
$recommendations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Рекомендации</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Рекомендации</h1>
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
        <h2>Рекомендуемые книги для вас</h2>
        <?php if (!empty($recommendations)): ?>
            <ul>
                <?php foreach ($recommendations as $book): ?>
                    <li><?php echo htmlspecialchars($book['title']); ?> - <?php echo htmlspecialchars($book['author']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Нет рекомендаций.</p>
        <?php endif; ?>
    </div>
</body>
</html>
