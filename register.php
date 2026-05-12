<?php
include "includes/db.php";
    

if(isset($_POST['register'])){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users
        (first_name,last_name,email,password,role)
        VALUES (?,?,?,?,?)");

    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['email'],
        $password,
        $_POST['role']
    ]);

    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="POST">
<input type="text" name="first_name" placeholder="first name" required>
<input type="text" name="last_name" placeholder="last name" required>
<input type="email" name="email" placeholder="email" required>
<input type="password" name="password" placeholder="password" required>

<select name="role">
<option value="admin">Admin</option>
<option value="coach">Coach</option>
<option value="staff">Staff</option>
</select>

<button type="submit" name="register">Register</button>
</form>
</body>
</html>