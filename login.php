<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $identifier = $_POST['identifier'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE snils = ? OR email = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['username'] = $user['fullname'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Неверный СНИЛС или почта.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <h1>Вход</h1>
    </div>
    <div class="content">
        <form method="POST">
            <input type="text" name="identifier" placeholder="СНИЛС или почта" required>
            <button type="submit">Войти</button>
        </form>
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>