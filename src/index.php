<?php
$pageTitle = "Book Management System - Group 6";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="/assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>

<body>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>
    <p>Welcome! Manage the library's books and categories here.</p>

    <ul>
        <li><a href="books/index.php">View Books</a></li>
        <li><a href="books/add.php">Add Book</a></li>
        <li><a href="categories/index.php">Manage Categories</a></li>
    </ul>
</body>

</html>