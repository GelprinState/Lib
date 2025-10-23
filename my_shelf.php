<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Получение книг из полки пользователя
$stmt = $pdo->prepare("SELECT * FROM user_shelf WHERE user_id = (SELECT id FROM users WHERE fullname = ?)");
$stmt->execute([$_SESSION['username']]);
$shelf_books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моя полка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Моя полка</h1>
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
        <h2>Книги на вашей полке</h2>
        <?php if (!empty($shelf_books)): ?>
            <ul>
                <?php foreach ($shelf_books as $book): ?>
                    <li><?php echo htmlspecialchars($book['book_title']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Ваша полка пуста.</p>
        <?php endif; ?>
    </div>
</body>
</html>