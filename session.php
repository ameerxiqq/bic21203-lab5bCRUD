<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header('Location: login.php'); exit;
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403); exit('Invalid request');
    }
}
