<?php
require_once __DIR__ . '/config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($name === '') { $errors[] = 'Name is required.'; }
    if ($email === '') { $errors[] = 'Email is required.'; }
    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO `user` (name,email,phone) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $phone]);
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
  <title>Create User</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Create User</h1>
    <?php if ($errors): ?>
      <div class="errors"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Name<br><input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? '') ?>"></label>
      <label>Email<br><input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>"></label>
      <label>Phone<br><input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? '') ?>"></label>
      <p><button class="btn" type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
  </div>
</body>
</html>
