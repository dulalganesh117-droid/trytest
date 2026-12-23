<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = $author = $published_date = $status = $notes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Trim inputs
    $title          = trim($_POST['title'] ?? '');
    $author         = trim($_POST['author'] ?? '');
    $published_date = trim($_POST['published_date'] ?? '');
    $status         = trim($_POST['status'] ?? '');
    $notes          = trim($_POST['notes'] ?? '');

    // Validation
    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (strlen($title) > 255) {
        $errors[] = 'Title must be less than 256 characters.';
    }

    if ($author === '') {
        $errors[] = 'Author is required.';
    } elseif (strlen($author) > 255) {
        $errors[] = 'Author must be less than 256 characters.';
    }

    if ($published_date === '') {
        $errors[] = 'Published date is required.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $published_date)) {
        $errors[] = 'Published date must be in YYYY-MM-DD format.';
    }

    $allowed_statuses = ['Available', 'Checked Out', 'Reserved'];
    if ($status === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($status, $allowed_statuses)) {
        $errors[] = 'Invalid status selected.';
    }

    // Notes can be any length; no validation needed

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, published_date, status, notes) VALUES (:title, :author, :published_date, :status, :notes)');
        $stmt->execute([
            ':title'          => $title,
            ':author'         => $author,
            ':published_date' => $published_date,
            ':status'         => $status,
            ':notes'          => $notes ?: null
        ]);
        header('Location: index.php?msg=added');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Library Management System</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">

    <h2>Add New Book</h2>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="">
      <div class="field">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required maxlength="255">
      </div>

      <div class="field">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>" required maxlength="255">
      </div>

      <div class="field">
        <label for="published_date">Published Date</label>
        <input type="date" id="published_date" name="published_date" value="<?php echo htmlspecialchars($published_date); ?>" required>
      </div>

      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
          <option value="">-- Select --</option>
          <?php foreach (['Available', 'Checked Out', 'Reserved'] as $opt): ?>
            <option value="<?php echo htmlspecialchars($opt); ?>" <?php if ($status === $opt) echo 'selected'; ?>>
              <?php echo htmlspecialchars($opt); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"><?php echo htmlspecialchars($notes); ?></textarea>
      </div>

      <button type="submit" class="btn">Add Book</button>
      <a href="index.php" class="btn">Cancel</a>
    </form>

  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
