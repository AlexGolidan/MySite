<?php
session_start();
require 'db_connect.php';

$message = '';

if (isset($_POST['register'])) {
    $login = trim($_POST['login']);
    $pass  = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
    try {
        $stmt->execute([$login, $pass]);
        $message = "Регистрация успешна!";
    } catch (PDOException $e) {
        $message = "Такой логин уже существует!";
    }
}

if (isset($_POST['login_btn'])) {
    $login = trim($_POST['login']);
    $pass  = $_POST['pass'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login']   = $user['login'];
        $_SESSION['role']    = $user['role'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Неверный логин или пароль!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Добро пожаловать!</h1>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="form-block">
            <h2>Регистрация</h2>
            <form method="POST">
                <input type="text" name="login" placeholder="Логин" required>
                <input type="password" name="pass" placeholder="Пароль" required>
                <button type="submit" name="register">Зарегистрироваться</button>
            </form>
        </div>

        <div class="form-block">
            <h2>Вход</h2>
            <form method="POST">
                <input type="text" name="login" placeholder="Логин" required>
                <input type="password" name="pass" placeholder="Пароль" required>
                <button type="submit" name="login_btn">Войти</button>
            </form>
        </div>
        <p style="color:red;"><?php echo $message; ?></p>

    <?php else: ?>
        <p>Привет, <b><?php echo $_SESSION['login']; ?></b>! (<?php echo $_SESSION['role']; ?>)</p>
        <nav>
            <a href="feedback.php">Обратная связь</a><br><br>
            <a href="reviews.php">Отзывы</a><br><br>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="admin-btn">Админ-панель</a><br><br>
            <?php endif; ?>
            <a href="logout.php">Выйти</a>
        </nav>
    <?php endif; ?>
</div>
</body>
</html>