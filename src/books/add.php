<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
</head>

<body>
    <h1>Add Book</h1>
    <p><a href="index.php">&larr; Back to book list</a></p>

    <form method="post" action="add.php">
        <p>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" maxlength="200" required>
        </p>
        <p>
            <label for="author">Author</label><br>
            <input type="text" id="author" name="author" maxlength="150" required>
        </p>
        <p>
            <label for="isbn">ISBN</label><br>
            <input type="text" id="isbn" name="isbn" maxlength="20" required>
        </p>
        <p>
            <label for="year_published">Year published</label><br>
            <input type="number" id="year_published" name="year_published" min="1000">
        </p>
        <p>
            <label for="quantity">Quantity</label><br>
            <input type="number" id="quantity" name="quantity" min="0" value="0" required>
        </p>
        <button type="submit">Save Book</button>
    </form>
</body>

</html>