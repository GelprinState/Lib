<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Библиотека МИИТ</h1>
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
        <h1>Добро пожаловать в библиотеку МИИТ!</h1>
        <p>В нашей библиотеке вы найдете множество книг по различным направлениям: от технической литературы до художественных произведений. Мы стремимся предоставить нашим читателям доступ к самым актуальным и интересным изданиям.</p>
    </div>
</body>
</html>