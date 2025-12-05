<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Админ-панель</h1>

    <?php
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        echo "<h2>Таблица: $table</h2>";

        // Удаление
        if (isset($_GET['del']) && $_GET['table'] == $table && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $pdo->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);
            echo "<p style='color:red;'>Запись удалена</p>";
        }

        // Редактирование / добавление
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['table'] == $table) {
            $data = $_POST;
            unset($data['table']);
            if (isset($data['id']) && $data['id']) {
                $id = $data['id'];
                unset($data['id']);
                $sets = [];
                $vals = [];
                foreach ($data as $k => $v) {
                    $sets[] = "$k = ?";
                    $vals[] = $v;
                }
                $vals[] = $id;
                $sql = "UPDATE $table SET " . implode(', ', $sets) . " WHERE id = ?";
                $pdo->prepare($sql)->execute($vals);
                echo "<p style='color:green;'>Запись обновлена</p>";
            } else {
                unset($data['id']);
                $cols = array_keys($data);
                $placeholders = str_repeat('?,', count($cols)-1) . '?';
                $sql = "INSERT INTO $table (" . implode(',', $cols) . ") VALUES ($placeholders)";
                $pdo->prepare($sql)->execute(array_values($data));
                echo "<p style='color:green;'>Запись добавлена</p>";
            }
        }

        $stmt = $pdo->query("SELECT * FROM $table");
        $rows = $stmt->fetchAll();
        $cols = $pdo->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_COLUMN);

        echo "<table><tr>";
        foreach ($cols as $c) echo "<th>$c</th>";
        echo "<th>Действия</th></tr>";

        foreach ($rows as $row) {
            echo "<tr>";
            foreach ($cols as $c) {
                echo "<td>" . htmlspecialchars($row[$c]) . "</td>";
            }
            echo "<td>
                <a href='?edit={$row['id']}&table=$table'>Изменить</a> |
                <a href='?del=1&id={$row['id']}&table=$table' onclick='return confirm(\"Удалить?\")'>Удалить</a>
            </td></tr>";
        }
        echo "</table><br>";

        // Форма добавления / редактирования
        $edit_data = [];
        if (isset($_GET['edit']) && $_GET['table'] == $table) {
            $id = (int)$_GET['edit'];
            $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
            $stmt->execute([$id]);
            $edit_data = $stmt->fetch();
        }

        echo "<h3>" . (isset($_GET['edit']) ? "Редактировать" : "Добавить новую запись") . "</h3>";
        echo "<form method='POST'>";
        echo "<input type='hidden' name='table' value='$table'>";
        if ($edit_data) echo "<input type='hidden' name='id' value='{$edit_data['id']}'>";

        foreach ($cols as $c) {
            if ($c === 'id' && empty($edit_data)) continue;
            $val = $edit_data[$c] ?? '';
            if ($c === 'password' && $val) $val = ''; // не показываем хеш
            echo "$c: <input type='text' name='$c' value='" . htmlspecialchars($val) . "'><br><br>";
        }
        echo "<button type='submit'>" . (isset($_GET['edit']) ? "Сохранить" : "Добавить") . "</button>";
        echo "</form><hr>";
    }
    ?>

    <br><a href="index.php">← На главную</a>
</div>
</body>
</html>