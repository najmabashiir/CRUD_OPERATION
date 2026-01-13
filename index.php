<?php
require_once __DIR__ . '/config.php';
$stmt = $pdo->query('SELECT * FROM `user` ORDER BY id DESC');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Users - CRUD</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Users</h1>
    <p><a class="btn" href="create.php">Create New</a></p>
    <table>
      <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php if ($users): ?>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?php echo htmlspecialchars($u['id']); ?></td>
            <td><?php echo htmlspecialchars($u['name']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['phone']); ?></td>
            <td>
              <a href="edit.php?id=<?php echo $u['id']; ?>">Edit</a>
              <a href="delete.php?id=<?php echo $u['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5">No users found.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
