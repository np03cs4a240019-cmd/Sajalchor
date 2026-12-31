<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM Basanta WHERE bookID = ?');
    $stmt->execute([$_POST['id']]);
}

header('Location: index.php');
exit;