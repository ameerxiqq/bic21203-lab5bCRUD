<?php require 'session.php'; require 'db.php';
$result = $conn->query('SELECT matric,name,role FROM users ORDER BY matric'); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>User List</title><link rel="stylesheet" href="style.css"></head><body><main class="wide"><h1>User List</h1><p>Logged in as <?= e($_SESSION['matric']) ?></p>
<table><tr><th>Matric</th><th>Name</th><th>Level</th><th>Action</th></tr>
<?php while ($u = $result->fetch_assoc()): ?>
<tr><td><?= e($u['matric']) ?></td><td><?= e($u['name']) ?></td><td><?= e($u['role']) ?></td><td><a href="update.php?matric=<?= urlencode($u['matric']) ?>">Update</a>
<form class="inline" method="post" action="delete.php" onsubmit="return confirm('Delete this user?')"><input type="hidden" name="matric" value="<?= e($u['matric']) ?>"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><button class="danger">Delete</button></form></td></tr>
<?php endwhile; ?></table><p><a href="register.php">Register user</a></p><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><button>Logout</button></form></main></body></html>
