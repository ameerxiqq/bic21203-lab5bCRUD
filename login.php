<?php
session_start(); require 'db.php'; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('SELECT matric,password FROM users WHERE matric=?');
    $stmt->bind_param('s', $_POST['matric']); $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true); $_SESSION['matric'] = $user['matric'];
        header('Location: index.php'); exit;
    }
    $error = 'Invalid username or password, try login again.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Login</title><link rel="stylesheet" href="style.css"></head><body><main><h1>Login</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post"><label>Matric<input name="matric" required></label><label>Password<input type="password" name="password" required></label><button>Login</button></form><p><a href="register.php">Register</a> here if you have not.</p></main></body></html>
