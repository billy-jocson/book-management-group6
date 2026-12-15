<?php
// src/categories/add.php: add a new category
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
</head>

<body>
    <h1>Add Category</h1>
    <p><a href="index.php">&larr; Back to categories</a></p>

    <form method="post" action="add.php">
        <p>
            <label for="name">Category name</label><br>
            <input type="text" id="name" name="name" maxlength="100" required>
        </p>
        <button type="submit">Save Category</button>
    </form>
</body>

</html>