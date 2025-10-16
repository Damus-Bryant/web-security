<?php

$dns = "mysql:host=localhost;dbname=secure_app;charset=utf8mb4";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dns, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}