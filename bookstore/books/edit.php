<?php
// books/edit.php — Edit existing book
require '../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: index.php');
    exit;
}

$error = '';
$authors = $pdo->query("SELECT author_id, first_name, last_name FROM authors ORDER BY last_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $author_id      = (int)$_POST['author_id'];
    $title          = trim($_POST['title']);
    $genre          = trim($_POST['genre']);
    $price          = trim($_POST['price']);
    $stock          = (int)$_POST['stock'];
    $published_year = (int)$_POST['published_year'];

    if (!$author_id || !$title || !$genre || !$price || !$published_year) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("
            UPDATE books
            SET author_id=?, title=?, genre=?, price=?, stock=?, published_year=?
            WHERE book_id=?
        ");
        $stmt->execute([$author_id, $title, $genre, $price, $stock, $published_year, $id]);
        header('Location: index.php?updated=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book — Bookstore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <a class="brand" href="../index.php">Bookstore System</a>
    <a href="../index.php">Dashboard</a>
    <a href="../authors/index.php">Authors</a>
    <a href="index.php" class="active">Books</a>
</nav>

<div class="container">
    <h2>Edit Book</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Author <span style="color:red">*</span></label>
                <select name="author_id" required>
                    <option value="">-- Select Author --</option>
                    <?php foreach ($authors as $a): ?>
                    <option value="<?= $a['author_id'] ?>"
                        <?= ((int)($_POST['author_id'] ?? $book['author_id']) === (int)$a['author_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Book Title <span style="color:red">*</span></label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($_POST['title'] ?? $book['title']) ?>">
            </div>
            <div class="form-group">
                <label>Genre <span style="color:red">*</span></label>
                <input type="text" name="genre" required
                       value="<?= htmlspecialchars($_POST['genre'] ?? $book['genre']) ?>">
            </div>
            <div class="form-group">
                <label>Price (PHP) <span style="color:red">*</span></label>
                <input type="number" name="price" step="0.01" min="0" required
                       value="<?= htmlspecialchars($_POST['price'] ?? $book['price']) ?>">
            </div>
            <div class="form-group">
                <label>Stock <span style="color:red">*</span></label>
                <input type="number" name="stock" min="0" required
                       value="<?= htmlspecialchars($_POST['stock'] ?? $book['stock']) ?>">
            </div>
            <div class="form-group">
                <label>Published Year <span style="color:red">*</span></label>
                <input type="number" name="published_year" min="1000" max="2099" required
                       value="<?= htmlspecialchars($_POST['published_year'] ?? $book['published_year']) ?>">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-warning">Update Book</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
