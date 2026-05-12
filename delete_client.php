<?php
include "includes/auth.php";
include "includes/db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM clients WHERE client_id=?");
$stmt->execute([$id]);

header("Location: index.php");
?>