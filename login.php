<?php
require 'include/db.php';
session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: dashboard.php');
            exit;
        } else {
            echo "Invalid email or password.";
        }
    }

?>

<form method="post">
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit" name="login">Login</button>
</form>