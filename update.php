<?php require 'session.php'; require 'db.php';
$matric = $_GET['matric'] ?? $_POST['matric'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf(); $name = trim($_POST['name']); $role = $_POST['role'];
    if ($name === '' || strlen($name)>100 || !in_array($role,['student','lecturer'],true)) exit('Invalid information');
    $stmt = $conn->prepare('UPDATE users SET name=?,role=? WHERE matric=?');
    $stmt->bind_param('sss',$name,$role,$matric); $stmt->execute();
    header('Location: index.php'); exit;
}
$stmt = $conn->prepare('SELECT matric,name,role FROM users WHERE matric=?');
$stmt->bind_param('s',$matric); $stmt->execute(); $u=$stmt->get_result()->fetch_assoc();
if (!$u) { http_response_code(404); exit('User not found'); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Update User</title><link rel="stylesheet" href="style.css"></head><body><main><h1>Update User</h1><form method="post"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><label>Matric<input name="matric" value="<?= e($u['matric']) ?>" readonly></label><label>Name<input name="name" maxlength="100" value="<?= e($u['name']) ?>" required></label><label>Access Level<select name="role"><?php foreach (['student','lecturer'] as $r): ?><option <?= $u['role']===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?></select></label><button>Update</button> <a href="index.php">Cancel</a></form></main></body></html>
