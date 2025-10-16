<?php
function authorize($role){
    session_start();
    $user = $_SESSION['user'] ?? null;
    
    if(!$user || $user['role'] !== $role){
        http_response_code(403);
        die("Access denied");
    }  
}
?>