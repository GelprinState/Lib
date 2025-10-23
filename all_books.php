<?php
session_start();
include 'db.php';

$search = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $search = $_POST['search'];
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE ? LIMIT 10");
$stmt->execute(['%' . $search . '%']);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все книги</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Все книги</h1>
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
        <form method="POST">
            <input type="text" name="search" placeholder="Поиск по книгам" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Поиск</button>
        </form>
        <h2>Книги</h2>
        <ul>
            <?php foreach ($books as $book): ?>
                <li><?php echo htmlspecialchars($book['title']); ?> - <?php echo htmlspecialchars($book['author']); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>