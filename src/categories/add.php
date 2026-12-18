<?php
// src/categories/add.php: add a new category
require_once __DIR__ . '/../config/db.php';

$error = '';
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $error = 'Category name must be 100 characters or fewer.';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = :name");
        $check->execute([':name' => $name]);

        if ($check->fetchColumn() > 0) {
            $error = 'That category already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
            $stmt->execute([':name' => $name]);
            header('Location: index.php?added=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
</head>

<body>
    <h1>Add Category</h1>
    <p><a href="index.php">&larr; Back to categories</a></p>

    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="add.php">
        <p>
            <label for="name">Category name</label><br>
            <input type="text" id="name" name="name" maxlength="100" required
                value="<?= htmlspecialchars($name) ?>">
        </p>
        <button type="submit">Save Category</button>
    </form>
</body>

</html>