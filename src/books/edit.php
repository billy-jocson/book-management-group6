<?php
// src/books/edit.php: load existing book details and categories
require_once __DIR__ . '/../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: index.php');
    exit;
}

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
</head>

<body>
    <h1>Edit Book</h1>
    <p><a href="index.php">&larr; Back to Books</a></p>

    <?php if (!empty($errors)): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int)$book['id'] ?>">
        <p>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" required maxlength="200"
                value="<?= htmlspecialchars($book['title']) ?>">
        </p>

        <p>
            <label for="author">Author:</label><br>
            <input type="text" id="author" name="author" required maxlength="150"
                value="<?= htmlspecialchars($book['author']) ?>">
        </p>

        <p>
            <label for="isbn">ISBN:</label><br>
            <input type="text" id="isbn" name="isbn" required maxlength="20"
                value="<?= htmlspecialchars($book['isbn']) ?>">
        </p>

        <p>
            <label for="category_id">Category:</label><br>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"
                        <?= ((int)$c['id'] === (int)$book['category_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="year_published">Year Published:</label><br>
            <input type="number" id="year_published" name="year_published" min="1000" max="2099"
                value="<?= $book['year_published'] !== null ? htmlspecialchars((string)$book['year_published']) : '' ?>">
        </p>

        <p>
            <label for="quantity">Quantity:</label><br>
            <input type="number" id="quantity" name="quantity" required min="0"
                value="<?= (int)$book['quantity'] ?>">
        </p>

        <p>
            <button type="submit">Update Book</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
</body>

</html>