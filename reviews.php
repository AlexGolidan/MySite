<?php
session_start();
require 'db_connect.php';

if (isset($_POST['add_review']) && isset($_SESSION['user_id'])) {
    $text = htmlspecialchars($_POST['text']);
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, text) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $text]);
}

$reviews = $pdo->query("
    SELECT r.*, u.login 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Отзывы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Отзывы посетителей</h1>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" class="review-form">
            <textarea name="text" placeholder="Напишите ваш отзыв..." required></textarea><br>
            <button type="submit" name="add_review">Оставить отзыв</button>
        </form>
    <?php else: ?>
        <p>Войдите, чтобы оставить отзыв.</p>
    <?php endif; ?>

    <div class="reviews-list">
        <?php foreach ($reviews as $r): ?>
            <div class="review">
                <strong><?php echo htmlspecialchars($r['login']); ?></strong>
                <small><?php echo $r['created_at']; ?></small>
                <p><?php echo nl2br(htmlspecialchars($r['text'])); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <br><a href="index.php">← На главную</a>
</div>
</body>
</html>