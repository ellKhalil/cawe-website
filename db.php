<?php
// db.php
// Configuration for Database connection

$db_host = 'localhost;port=8889'; // MAMP MySQL port is usually 8889
$db_name = 'cawe_db';   
$db_user = 'root';      // MAMP default username
$db_pass = 'root';      // MAMP default password

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch objects by default for easier syntax
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>
