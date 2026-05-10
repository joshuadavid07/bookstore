<?php
// books/create.php — Add new book
require '../includes/db.php';

$error = '';
$preselect_author = isset($_GET['author_id']) ? (int)$_GET['author_id'] : 0;

// Fetch all authors for dropdown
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
            INSERT INTO books (author_id, title, genre, price, stock, published_year)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$author_id, $title, $genre, $price, $stock, $published_year]);
        header('Location: index.php?added=1' . ($author_id ? '&author_id='.$author_id : ''));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book — Bookstore</title>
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
    <h2>Add New Book</h2>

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
                        <?= ((int)($_POST['author_id'] ?? $preselect_author) === (int)$a['author_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Book Title <span style="color:red">*</span></label>
                <input type="text" name="title" required
                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Genre <span style="color:red">*</span></label>
                <input type="text" name="genre" required
                       value="<?= htmlspecialchars($_POST['genre'] ?? '') ?>"
                       placeholder="e.g. Fantasy, Romance, Thriller">
            </div>
            <div class="form-group">
                <label>Price (PHP) <span style="color:red">*</span></label>
                <input type="number" name="price" step="0.01" min="0" required
                       value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Stock <span style="color:red">*</span></label>
                <input type="number" name="stock" min="0" required
                       value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>">
            </div>
            <div class="form-group">
                <label>Published Year <span style="color:red">*</span></label>
                <input type="number" name="published_year" min="1000" max="2099" required
                       value="<?= htmlspecialchars($_POST['published_year'] ?? date('Y')) ?>">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">Save Book</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
