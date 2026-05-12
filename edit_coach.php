<?php
include "includes/auth.php";
include "includes/db.php";

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

// 1. Fetch current coach data
$stmt = $conn->prepare("SELECT * FROM coaches WHERE coach_id = ?");
$stmt->execute([$id]);
$coach = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$coach) { die("Coach not found."); }

// 2. Handle the Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $spec  = $_POST['specialization'];

    $update = $conn->prepare("UPDATE coaches SET first_name = ?, last_name = ?, specialization = ? WHERE coach_id = ?");
    
    if ($update->execute([$fname, $lname, $spec, $id])) {
        header("Location: index.php?msg=Coach updated successfully");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Coach</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Coach Details</h2>
    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($coach['first_name']) ?>" required>
        
        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($coach['last_name']) ?>" required>
        
        <label>Specialization:</label>
        <input type="text" name="specialization" value="<?= htmlspecialchars($coach['specialization']) ?>" required>
        
        <br><br>
        <button type="submit">Save Changes</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>