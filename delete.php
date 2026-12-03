<?php require 'session.php'; require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
check_csrf(); $matric = $_POST['matric'];
$stmt = $conn->prepare('DELETE FROM users WHERE matric=?');
$stmt->bind_param('s',$matric); $stmt->execute();
if ($matric === $_SESSION['matric']) { session_destroy(); header('Location: login.php'); exit; }
header('Location: index.php'); exit;
