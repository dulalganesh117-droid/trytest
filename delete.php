<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
    if ($stmt->execute([':id' => $id])) {
        header('Location: index.php?msg=deleted');
        exit;
    } else {
        $errors[] = 'Failed to delete the record.';
    }
} else {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$book) {
        header('Location: index.php?msg=notfound');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Library Management System</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <h2>Delete Book</h2>

    <?php if (!empty($book)): ?>
      <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($book['title']); ?></strong>?</p>
      <form method="post">
        <div class="field">
          <button type="submit" class="btn btn-danger">Yes, delete</button>
          <a href="index.php" class="btn">Cancel</a>
        </div>
      </form>
    <?php endif; ?>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
