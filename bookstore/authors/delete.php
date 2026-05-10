<?php
// authors/delete.php — Delete an author (and their books via CASCADE)
require '../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM authors WHERE author_id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php?deleted=1');
exit;
