<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO Basanta (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}
?>
<form method="post">
    <input type="text" name="title" placeholder="title" required>
    <input type="number" name="pages" placeholder="pages" required>
    <button type="submit">Add</button>
</form>