<?php
// index.php — Dashboard
require 'includes/db.php';

$totalAuthors = $pdo->query("SELECT COUNT(*) FROM authors")->fetchColumn();
$totalBooks   = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookstore System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <a class="brand" href="index.php">Bookstore System</a>
    <a href="index.php" class="active">Dashboard</a>
    <a href="authors/index.php">Authors</a>
    <a href="books/index.php">Books</a>
</nav>

<div class="container">
    <h2>Dashboard</h2>

    <div style="display:flex; gap:20px; margin-bottom:32px;">
        <div style="background:#fff;border-radius:10px;padding:24px 32px;box-shadow:0 1px 4px rgba(0,0,0,0.08);flex:1;text-align:center;">
            <div style="font-size:42px;font-weight:700;color:#2980b9;"><?= $totalAuthors ?></div>
            <div style="font-size:15px;color:#777;margin-top:6px;">Registered Authors</div>
            <a href="authors/index.php" class="btn btn-primary" style="margin-top:14px;">Manage Authors</a>
        </div>
        <div style="background:#fff;border-radius:10px;padding:24px 32px;box-shadow:0 1px 4px rgba(0,0,0,0.08);flex:1;text-align:center;">
            <div style="font-size:42px;font-weight:700;color:#27ae60;"><?= $totalBooks ?></div>
            <div style="font-size:15px;color:#777;margin-top:6px;">Books in Catalog</div>
            <a href="books/index.php" class="btn btn-success" style="margin-top:14px;">Manage Books</a>
        </div>
    </div>

    <h2>Recent Authors &amp; Their Books</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Author Name</th>
                <th>Nationality</th>
                <th>Email</th>
                <th>Total Books</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $pdo->query("
            SELECT a.author_id, a.first_name, a.last_name, a.nationality, a.email,
                   COUNT(b.book_id) AS total_books
            FROM authors a
            LEFT JOIN books b ON a.author_id = b.author_id
            GROUP BY a.author_id
            ORDER BY a.created_at DESC
        ");
        $authors = $stmt->fetchAll();
        foreach ($authors as $i => $a): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?></strong></td>
            <td><?= htmlspecialchars($a['nationality']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td><span class="badge"><?= $a['total_books'] ?> book(s)</span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
