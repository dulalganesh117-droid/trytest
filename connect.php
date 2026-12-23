<?php
// Creates the $pdo connection used by every page.
require __DIR__ . '/config.php';

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    // While learning you can show the real reason instead: exit($e->getMessage());
    exit('Database connection failed.');
}
