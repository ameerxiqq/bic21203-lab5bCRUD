<?php
$conn = new mysqli('localhost', 'root', '', 'Lab_5b');
$conn->set_charset('utf8mb4');
function e($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
