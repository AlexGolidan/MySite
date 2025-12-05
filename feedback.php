<?php
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $text    = htmlspecialchars($_POST['text']);
    $to      = "admin@ваш-домен.ru"; // ←←← ПОМЕНЯЙТЕ НА СВОЮ ПОЧТУ!!!
    $subject = "Новое сообщение с сайта от $name";
    $body    = "Имя: $name\nEmail: $email\n\nСообщение:\n$text";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        $message = "Сообщение отправлено!";
    } else {
        $message = "Ошибка отправки.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обратная связь</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Обратная связь</h1>
    <form method="POST">
        <input type="text" name="name" placeholder="Ваше имя" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <textarea name="text" placeholder="Ваше сообщение" rows="6" required></textarea><br>
        <button type="submit">Отправить</button>
    </form>
    <p style="color:green;"><?php echo $message; ?></p>
    <br><a href="index.php">← На главную</a>
</div>
</body>
</html>