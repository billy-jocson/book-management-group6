<?php
// src/books/delete.php: confirm and delete a book
require_once __DIR__ . '/../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($postId && $postId === $id) {
        $deleteStmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $deleteStmt->execute([$postId]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT b.id, b.title, b.author, b.isbn, c.name AS category
     FROM books b
     JOIN categories c ON c.id = b.category_id
     WHERE b.id = ?"
);
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Book</title>
</head>

<body>
    <h1>Delete Book</h1>
    <p>Are you sure you want to delete this book?</p>

    <ul>
        <li><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></li>
        <li><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></li>
        <li><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></li>
        <li><strong>Category:</strong> <?= htmlspecialchars($book['category']) ?></li>
    </ul>

    <form method="POST" action="delete.php?id=<?= (int)$book['id'] ?>">
        <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>

</html>