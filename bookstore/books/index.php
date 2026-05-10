<?php
// books/index.php — List all books (optionally filtered by author)
require '../includes/db.php';

$author_id = isset($_GET['author_id']) ? (int)$_GET['author_id'] : 0;
$msg = '';

if (isset($_GET['deleted']) && $_GET['deleted'] == 1)
    $msg = '<div class="alert alert-success">Book deleted successfully.</div>';
if (isset($_GET['added']) && $_GET['added'] == 1)
    $msg = '<div class="alert alert-success">Book added successfully.</div>';
if (isset($_GET['updated']) && $_GET['updated'] == 1)
    $msg = '<div class="alert alert-success">Book updated successfully.</div>';

// If filtering by author, fetch author info
$filterAuthor = null;
if ($author_id) {
    $s = $pdo->prepare("SELECT * FROM authors WHERE author_id = ?");
    $s->execute([$author_id]);
    $filterAuthor = $s->fetch();
}

// Build query
if ($author_id) {
    $stmt = $pdo->prepare("
        SELECT b.*, CONCAT(a.first_name,' ',a.last_name) AS author_name
        FROM books b
        JOIN authors a ON b.author_id = a.author_id
        WHERE b.author_id = ?
        ORDER BY b.title ASC
    ");
    $stmt->execute([$author_id]);
} else {
    $stmt = $pdo->query("
        SELECT b.*, CONCAT(a.first_name,' ',a.last_name) AS author_name
        FROM books b
        JOIN authors a ON b.author_id = a.author_id
        ORDER BY b.title ASC
    ");
}
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books — Bookstore</title>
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
    <?= $msg ?>

    <div class="top-bar">
        <h2>
            <?php if ($filterAuthor): ?>
                Books by <?= htmlspecialchars($filterAuthor['first_name'] . ' ' . $filterAuthor['last_name']) ?>
            <?php else: ?>
                All Books
            <?php endif; ?>
        </h2>
        <div style="display:flex;gap:8px;">
            <?php if ($author_id): ?>
                <a href="index.php" class="btn btn-secondary">View All Books</a>
            <?php endif; ?>
            <a href="create.php<?= $author_id ? '?author_id='.$author_id : '' ?>" class="btn btn-primary">+ Add New Book</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Price (PHP)</th>
                <th>Stock</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $i => $b): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($b['title']) ?></strong></td>
            <td><?= htmlspecialchars($b['author_name']) ?></td>
            <td><span class="badge"><?= htmlspecialchars($b['genre']) ?></span></td>
            <td>₱<?= number_format($b['price'], 2) ?></td>
            <td><?= $b['stock'] ?></td>
            <td><?= $b['published_year'] ?></td>
            <td style="display:flex;gap:6px;">
                <a href="edit.php?id=<?= $b['book_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $b['book_id'] ?><?= $author_id ? '&author_id='.$author_id : '' ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this book?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($books)): ?>
        <tr><td colspan="8" style="text-align:center;color:#999;padding:20px;">No books found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
