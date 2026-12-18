<?php
// src/books/add.php: form to add a new book
require_once __DIR__ . '/../config/db.php';

$errors = [];
$old = ['title' => '', 'author' => '', 'isbn' => '', 'category_id' => '', 'year_published' => '', 'quantity' => '0'];

// Load categories for the dropdown
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $default) {
        $old[$field] = trim($_POST[$field] ?? '');
    }

    // Server-side validation
    if ($old['title'] === '')  $errors[] = 'Title is required.';
    if ($old['author'] === '') $errors[] = 'Author is required.';
    if ($old['isbn'] === '')   $errors[] = 'ISBN is required.';
    if (!ctype_digit($old['category_id'])) $errors[] = 'Please choose a category.';
    if (
        $old['year_published'] !== '' &&
        (!ctype_digit($old['year_published']) || (int)$old['year_published'] < 1000 || (int)$old['year_published'] > (int)date('Y') + 1)
    ) {
        $errors[] = 'Year published must be a valid year.';
    }
    if (!ctype_digit($old['quantity'])) $errors[] = 'Quantity must be 0 or more.';

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
             VALUES (:title, :author, :isbn, :category_id, :year_published, :quantity)"
        );
        $stmt->execute([
            ':title'          => $old['title'],
            ':author'         => $old['author'],
            ':isbn'           => $old['isbn'],
            ':category_id'    => (int)$old['category_id'],
            ':year_published' => $old['year_published'] === '' ? null : (int)$old['year_published'],
            ':quantity'       => (int)$old['quantity'],
        ]);
        header('Location: index.php?added=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
</head>


<body>
    <h1>Add Book</h1>
    <p><a href="index.php">&larr; Back to book list</a></p>

    <?php if ($errors): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" action="add.php">
        <p>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" maxlength="200" value="<?= htmlspecialchars($old['title']) ?>" required>
        </p>
        <p>
            <label for="author">Author</label><br>
            <input type="text" id="author" name="author" maxlength="150" value="<?= htmlspecialchars($old['author']) ?>" required>
        </p>
        <p>
            <label for="isbn">ISBN</label><br>
            <input type="text" id="isbn" name="isbn" maxlength="20" value="<?= htmlspecialchars($old['isbn']) ?>" required>
        </p>
        <p>
            <label for="category_id">Category</label><br>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                        <?= $old['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="year_published">Year published</label><br>
            <input type="number" id="year_published" name="year_published" max="<?= date('Y') + 1 ?>" value="<?= htmlspecialchars($old['year_published']) ?>" min="1000">
        </p>
        <p>
            <label for="quantity">Quantity</label><br>
            <input type="number" id="quantity" name="quantity" min="0" value="<?= htmlspecialchars($old['quantity']) ?>" required>
        </p>
        <button type="submit">Save Book</button>
    </form>
    <script src="/assets/js/validate.js"></script>
</body>

</html>