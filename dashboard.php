<?php
include 'include/rbac.php';
authorize('admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Dashboard</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome to the admin dashboard. Here you can manage users and courses.</p>
</body>
</html>