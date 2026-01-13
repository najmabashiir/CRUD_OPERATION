<?php
require_once __DIR__ . '/config.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM `user` WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { header('Location: index.php'); exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name === '') { $errors[] = 'Name is required.'; }
    if ($email === '') { $errors[] = 'Email is required.'; }
    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE `user` SET name = ?, email = ?, phone = ? WHERE id = ?');
        $stmt->execute([$name, $email, $phone, $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit User</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Edit User</h1>
    <?php if ($errors): ?>
      <div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Name<br><input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']) ?>"></label>
      <label>Email<br><input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']) ?>"></label>
      <label>Phone<br><input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone']) ?>"></label>
      <p><button class="btn" type="submit">Update</button> <a href="index.php">Cancel</a></p>
    </form>
  </div>
</body>
</html>
