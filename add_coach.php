<?php
include "includes/auth.php";
include "includes/db.php";

if(isset($_POST['save'])){
    $stmt = $conn->prepare("INSERT INTO coaches
        (first_name,last_name,specialization,phone,email,added_by)
        VALUES (?,?,?,?,?,?)");

    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['specialization'],
        $_POST['phone'],
        $_POST['email'],
        $_SESSION['user_id']
    ]);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Coach - Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST">
<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>
<input type="text" name="specialization" placeholder="Specialization" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="email" name="email" placeholder="Email" required>
<button type="submit" name="save">Save Coach</button>
</form>

</body>
</html>