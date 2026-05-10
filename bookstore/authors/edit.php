<?php
// authors/edit.php — Edit existing author
require '../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM authors WHERE author_id = ?");
$stmt->execute([$id]);
$author = $stmt->fetch();

if (!$author) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name  = trim($_POST['first_name']);
    $last_name   = trim($_POST['last_name']);
    $email       = trim($_POST['email']);
    $nationality = trim($_POST['nationality']);
    $bio         = trim($_POST['bio']);

    if (!$first_name || !$last_name || !$email || !$nationality) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE authors
                SET first_name=?, last_name=?, email=?, nationality=?, bio=?
                WHERE author_id=?
            ");
            $stmt->execute([$first_name, $last_name, $email, $nationality, $bio, $id]);
            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Author — Bookstore</title>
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
    <h2>Edit Author</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>First Name <span style="color:red">*</span></label>
                <input type="text" name="first_name" required
                       value="<?= htmlspecialchars($_POST['first_name'] ?? $author['first_name']) ?>">
            </div>
            <div class="form-group">
                <label>Last Name <span style="color:red">*</span></label>
                <input type="text" name="last_name" required
                       value="<?= htmlspecialchars($_POST['last_name'] ?? $author['last_name']) ?>">
            </div>
            <div class="form-group">
                <label>Email <span style="color:red">*</span></label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? $author['email']) ?>">
            </div>
            <div class="form-group">
                <label>Nationality <span style="color:red">*</span></label>
                <input type="text" name="nationality" required
                       value="<?= htmlspecialchars($_POST['nationality'] ?? $author['nationality']) ?>">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio"><?= htmlspecialchars($_POST['bio'] ?? $author['bio']) ?></textarea>
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-warning">Update Author</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
