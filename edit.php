<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE Basanta SET title = ?, pages = ? WHERE bookID = ?');
    $stmt->execute([$_POST['title'], $_POST['pages'], $_GET['id']]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Basanta WHERE bookID = ?');
$stmt->execute([$_GET['id']]);
$book = $stmt->fetch();
?>
<form method="post">
    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
    <input type="number" name="pages" value="<?= htmlspecialchars($book['pages']) ?>" required>
    <button type="submit">Save</button>
</form>