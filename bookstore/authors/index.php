<?php
// authors/index.php — List all authors
require '../includes/db.php';

$msg = '';
if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    $msg = '<div class="alert alert-success">Author and their books have been deleted successfully.</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authors — Bookstore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <a class="brand" href="../index.php">Bookstore System</a>
    <a href="../index.php">Dashboard</a>
    <a href="index.php" class="active">Authors</a>
    <a href="../books/index.php">Books</a>
</nav>

<div class="container">
    <?= $msg ?>
    <div class="top-bar">
        <h2>Authors</h2>
        <a href="create.php" class="btn btn-primary">+ Add New Author</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Nationality</th>
                <th>Books</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $pdo->query("
            SELECT a.*, COUNT(b.book_id) AS total_books
            FROM authors a
            LEFT JOIN books b ON a.author_id = b.author_id
            GROUP BY a.author_id
            ORDER BY a.last_name ASC
        ");
        $authors = $stmt->fetchAll();
        foreach ($authors as $i => $a): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?></strong></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td><?= htmlspecialchars($a['nationality']) ?></td>
            <td><span class="badge"><?= $a['total_books'] ?></span></td>
            <td style="display:flex;gap:6px;">
                <a href="../books/index.php?author_id=<?= $a['author_id'] ?>" class="btn btn-secondary btn-sm">Books</a>
                <a href="edit.php?id=<?= $a['author_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $a['author_id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this author and ALL their books?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
