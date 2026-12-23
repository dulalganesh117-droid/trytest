<?php
require __DIR__ . '/connect.php';

$messages = [
    'added'   => 'Book successfully added.',
    'updated' => 'Book successfully updated.',
    'deleted' => 'Book successfully deleted.'
];
$msgKey = $_GET['msg'] ?? '';
$message = $messages[$msgKey] ?? '';

$books = $pdo->query('SELECT * FROM books ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Management</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header"><h1>Library Management System</h1></header>
  <nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="add.php">Add</a>
  </nav>
  <main class="container">
    <?php if ($message): ?>
      <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <h2>Book List</h2>

    <?php if (empty($books)): ?>
      <p>No records found.</p>
    <?php else: ?>
      <table class="data">
        <thead>
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Published Date</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($books as $book): ?>
            <tr>
              <td><?php echo htmlspecialchars($book['id']); ?></td>
              <td><?php echo htmlspecialchars($book['title']); ?></td>
              <td><?php echo htmlspecialchars($book['author']); ?></td>
              <td><?php echo htmlspecialchars($book['published_date']); ?></td>
              <td><?php echo htmlspecialchars($book['status']); ?></td>
              <td><?php echo htmlspecialchars($book['notes'] ?? ''); ?></td>
              <td>
                <a href="edit.php?id=<?php echo $book['id']; ?>" class="btn">Edit</a>
                <a href="delete.php?id=<?php echo $book['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this book?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </main>
  <footer class="site-footer"><p>&copy; 2026</p></footer>
</body>
</html>
