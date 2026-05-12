<?php
include "includes/auth.php";
include "includes/db.php";

$id = $_GET['id'];

if(isset($_POST['update'])){

    $stmt = $conn->prepare("
        UPDATE clients 
        SET first_name=?, last_name=?, membership_type=?, phone=?
        WHERE client_id=?
    ");

    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['membership_type'],
        $_POST['phone'],
        $id
    ]);

    header("Location: index.php");
}

$stmt = $conn->prepare("SELECT * FROM clients WHERE client_id=?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Client</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Client</h2>

<form method="POST">
    <input type="text" name="first_name" value="<?= $client['first_name'] ?>"><br>
    <input type="text" name="last_name" value="<?= $client['last_name'] ?>"><br>
    <input type="text" name="membership_type" value="<?= $client['membership_type'] ?>"><br>
    <input type="text" name="phone" value="<?= $client['phone'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>
</body>
</html>