<?php
require_once 'db.php';

$new_hash = password_hash('adminpassword', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = 'admin'");
$stmt->execute([$new_hash]);

echo "Password updated successfully.";
?>
