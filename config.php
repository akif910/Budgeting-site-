<?php
$host = 'localhost';
$username = 'warmth_zakat';
$password = 'Gl9TfH3az]}wnGq}';
$database = 'warmth_zakat';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>