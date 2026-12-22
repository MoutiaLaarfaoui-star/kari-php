<?php
$host = "127.0.0.1";
$port = "3306";
$db   = "kari";
$user = "root";
$pass = "MLaa201963$/"; 

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
 
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}  