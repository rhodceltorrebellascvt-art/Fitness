<?php
include "includes/auth.php";
include "includes/db.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM coaches WHERE coach_id=?");
$stmt->execute([$id]);

header("Location: index.php");
?>