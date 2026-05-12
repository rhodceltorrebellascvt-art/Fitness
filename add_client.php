<?php
include "includes/auth.php";
include "includes/db.php";

if(isset($_POST['save'])){
    $stmt = $conn->prepare("INSERT INTO clients
        (first_name,last_name,membership_type,phone,added_by)
        VALUES (?,?,?,?,?)");

    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['membership_type'],
        $_POST['phone'],
        $_SESSION['user_id']
    ]);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Client - Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST">
<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>
<input type="text" name="membership_type" placeholder="Membership Type">
<input type="text" name="phone" placeholder="Phone">
<button type="submit" name="save">Save</button>
</form>

</body>
</html>