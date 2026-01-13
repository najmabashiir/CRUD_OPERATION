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
  $stmt = $pdo->prepare('UPDATE `user` SET name = ?, email = ?, phone = ? WHERE id = ?');
  $stmt->execute([$name, $email, $phone, $id]);
  header('Location: index.php');
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container mt-4">
    <h1 class="h5">Edit User</h1>
    <form method="post" id="userForm">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input class="form-control" type="text" name="name" required maxlength="100" value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required maxlength="100" value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input class="form-control" type="text" name="phone" maxlength="20" value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone']) ?>">
      </div>
      <div>
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
