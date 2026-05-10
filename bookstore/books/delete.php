<?php
// books/delete.php — Delete a book
require '../includes/db.php';

$id        = isset($_GET['id'])        ? (int)$_GET['id']        : 0;
$author_id = isset($_GET['author_id']) ? (int)$_GET['author_id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->execute([$id]);
}

$redirect = 'index.php?deleted=1';
if ($author_id) $redirect .= '&author_id=' . $author_id;

header('Location: ' . $redirect);
exit;
