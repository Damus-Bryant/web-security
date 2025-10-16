<?php
require ('../include/db.php');
 
function createUser($name,$email,$password,$role='student'){
    global $pdo;
    $hashed_password =  password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password, role)
        VALUES (:name, :email, :password, :role)
    ");
 
    $stmt->execute(
        [
            ':name'=> $name,
            ':email' => $email,
            ':password' => $hashed_password,
            ':role' => $role
        ]
        );
 
    echo "User '$name' created successfull with role '$role' ";
}
 
// Seed some users
createUser('Admin User','admin@lms.edu.au','pass123!','admin');
createUser('Fiona Teacher','fiona@lms.edu.au','pass123!','teacher');
createUser('Damus Student','damus@lms.edu.au','pass123!');