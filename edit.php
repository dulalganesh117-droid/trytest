<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$errors = [];
$message = '';

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
$stmt->execute([':id' => $id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    // Book not found
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Not Found</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Library Management System</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <p>Record not found.</p>
    <a href="index.php" class="btn">Back to list</a>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
<?php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $published_date = trim($_POST['published_date'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if ($author === '') {
        $errors[] = 'Author is required.';
    }
    if ($published_date === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $published_date)) {
        $errors[] = 'Published date must be in YYYY-MM-DD format.';
    }
    $valid_statuses = ['Available', 'Checked Out', 'Reserved'];
    if (!in_array($status, $valid_statuses, true)) {
        $errors[] = 'Invalid status selected.';
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare('UPDATE books SET title = :title, author = :author, published_date = :published_date, status = :status, notes = :notes WHERE id = :id');
        $updateStmt->execute([
            ':title' => $title,
            ':author' => $author,
            ':published_date' => $published_date,
            ':status' => $status,
            ':notes' => $notes === '' ? null : $notes,
            ':id' => $id
        ]);
        header('Location: index.php?msg=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Library Management System</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <h2>Edit Book</h2>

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
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? $book['title']); ?>">
      </div>

      <div class="field">
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($_POST['author'] ?? $book['author']); ?>">
      </div>

      <div class="field">
        <label for="published_date">Published Date</label>
        <input type="date" id="published_date" name="published_date" value="<?php echo htmlspecialchars($_POST['published_date'] ?? $book['published_date']); ?>">
      </div>

      <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php
          foreach ($valid_statuses as $option) {
              $selected = (($_POST['status'] ?? $book['status']) === $option) ? ' selected' : '';
              echo '<option value="'.htmlspecialchars($option).'"'.$selected.'>'.htmlspecialchars($option).'</option>';
          }
          ?>
        </select>
      </div>

      <div class="field">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"><?php echo htmlspecialchars($_POST['notes'] ?? $book['notes']); ?></textarea>
      </div>

      <button type="submit" class="btn">Save</button>
      <a href="index.php" class="btn">Cancel</a>
    </form>
  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
