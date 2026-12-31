<?php
require 'connect.php';
$books = $pdo->query('SELECT * FROM Basanta')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Book</h1>
    <a href="add.php">Add a Book</a>

    <div class="cards">
        <?php foreach ($books as $book): ?>
            <div class="card">
                <p>bookID: <?= htmlspecialchars($book['bookID']) ?></p>
                <p>title: <?= htmlspecialchars($book['title']) ?></p>
                <p>pages: <?= htmlspecialchars($book['pages']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($book['bookID']) ?>">Edit</a>

                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($book['bookID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>