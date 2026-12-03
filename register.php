<?php
require 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric = trim($_POST['matric']); $name = trim($_POST['name']);
    $password = $_POST['password']; $role = $_POST['role'];
    if ($matric === '' || $name === '' || $password === '' || strlen($matric)>10 || strlen($name)>100 || !in_array($role, ['student','lecturer'], true)) {
        $message = 'Please enter valid information.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (matric,name,password,role) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss', $matric,$name,$hash,$role);
        try { $stmt->execute(); $message = 'Registration successful.'; }
        catch (mysqli_sql_exception $ex) { $message = 'Registration failed. Matric may already exist.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Registration</title><link rel="stylesheet" href="style.css"></head><body><main><h1>Registration</h1>
<p><?= e($message) ?></p>
<form method="post">
<label>Matric<input name="matric" maxlength="10" required></label>
<label>Name<input name="name" maxlength="100" required></label>
<label>Password<input type="password" name="password" required></label>
<label>Role<select name="role" required><option value="">Please select</option><option>student</option><option>lecturer</option></select></label>
<button>Submit</button></form><p><a href="login.php">Login</a></p></main></body></html>
