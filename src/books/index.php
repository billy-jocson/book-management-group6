<?php
// src/books/index.php: list all books
require_once __DIR__ . '/../config/db.php';

$search = trim($_GET['q'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: null;

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT b.id, b.title, b.author, b.isbn, c.name AS category,
               b.year_published, b.quantity
        FROM books b
        JOIN categories c ON c.id = b.category_id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}

if ($categoryId !== null) {
    $sql .= " AND b.category_id = ?";
    $params[] = $categoryId;
}

$sql .= " ORDER BY b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books</title>
</head>

<body>
    <h1>Books</h1>
    <p><a href="../index.php">&larr; Home</a> | <a href="add.php">Add Book</a></p>
    <?php if (isset($_GET['added'])): ?>
        <p style="color:green;">Book added.</p>
    <?php endif; ?>

        <form method="GET" action="index.php" class="search-bar">
        <input type="text" name="q" placeholder="Search title or author"
            value="<?= htmlspecialchars($search) ?>">
        <select name="category_id">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>"
                    <?= ($categoryId === (int)$c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
    </form>

    <?php if (!$books): ?>
        <?php if ($search !== '' || $categoryId !== null): ?>
            <p>No books match your search. <a href="index.php">Clear filters</a></p>
        <?php else: ?>
            <p>No books yet. <a href="add.php">Add the first one.</a></p>
        <?php endif; ?>
    <?php else: ?>

        <table border="1" cellpadding="6">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Qty</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($books as $b): ?>
                <tr>
                    <td><?= (int)$b['id'] ?></td>
                    <td><?= htmlspecialchars($b['title']) ?></td>
                    <td><?= htmlspecialchars($b['author']) ?></td>
                    <td><?= htmlspecialchars($b['isbn']) ?></td>
                    <td><?= htmlspecialchars($b['category']) ?></td>
                    <td><?= $b['year_published'] !== null ? (int)$b['year_published'] : '' ?></td>
                    <td><?= (int)$b['quantity'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a> |
                        <a href="delete.php?id=<?= (int)$b['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>