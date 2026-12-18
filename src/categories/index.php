<?php
// src/categories/index.php: list all categories
require_once __DIR__ . '/../config/db.php';

$categories = $pdo->query(
    "SELECT c.id, c.name, COUNT(b.id) AS book_count
     FROM categories c
     LEFT JOIN books b ON b.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.name"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
</head>
<body>
    <h1>Categories</h1>
    <p><a href="../index.php">&larr; Home</a> | <a href="add.php">Add Category</a></p>

    <?php if (isset($_GET['added'])): ?>
        <p style="color:green;">Category added.</p>
    <?php endif; ?>

    <?php if (!$categories): ?>
        <p>No categories yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr><th>ID</th><th>Name</th><th>Books</th></tr>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= (int)$c['book_count'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>