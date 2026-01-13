<?php
require_once __DIR__ . '/config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
$
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare('DELETE FROM `user` WHERE id = ?');
  $stmt->execute([$id]);
  header('Location: index.php');
  exit;
}
$stmt = $pdo->prepare('SELECT * FROM `user` WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Delete User</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Delete User</h1>
    <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($user['name']); ?></strong>?</p>
        <form method="post">
          <button class="btn btn-danger" type="submit">Yes, delete</button>
          <a class="btn btn-secondary" href="index.php">Cancel</a>
        </form>
  </div>
</body>
</html>
