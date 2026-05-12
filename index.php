<?php
include "includes/auth.php";
include "includes/db.php";
include "includes/header.php";

$search = $_GET['search'] ?? '';
$membership = $_GET['membership'] ?? '';

$sql = "SELECT clients.*, users.first_name AS added_by_name
        FROM clients
        LEFT JOIN users ON clients.added_by = users.user_id
        WHERE 1=1";

$sql_coaches = "SELECT * FROM coaches"; // Adjust 'coaches' to your actual table name
$coaches = $conn->query($sql_coaches)->fetchAll(PDO::FETCH_ASSOC);

if($search){
    $sql .= " AND clients.first_name LIKE '%$search%'";
}

if($membership){
    $sql .= " AND clients.membership_type='$membership'";
}

$clients = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home Page - Fitness Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="add_client.php">Add Client</a> |
    <a href="add_coach.php">Add Coach</a> |
    <a href="logout.php">Logout</a>
</nav>

<h2>Search Clients</h2>
<form method="GET">
    <input type="text" name="search" placeholder="Search name">
    <select name="membership">
        <option value="">All Membership Types</option>
        <option value="Basic">Basic</option>
        <option value="Premium">Premium</option>
    </select>
    <button type="submit">Filter</button>
</form>


<h2>Clients List</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Membership</th>
            <th>Added By</th>
            <th>Last Updated</th>
            <th>Actions</th> 
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($clients)): ?>
            <?php foreach($clients as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['first_name'] . " " . $c['last_name']) ?></td>
                <td><?= htmlspecialchars($c['membership_type']) ?></td>
                <td><?= htmlspecialchars($c['added_by_name']) ?></td>
                <td><?= htmlspecialchars($c['last_updated']) ?></td>
                <td><a href="edit_client.php?id=<?= $c['client_id'] ?>">Edit</a> | 
                    <a href="delete_client.php?id=<?= $c['client_id'] ?>" 
                    onclick="return confirm('Are you sure?');" style="color:red;">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No clients found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<h2>Coaches List</h2>
<table>
    <thead>
        <tr>
            <th>Coach Name</th>
            <th>Specialization</th>
            <th>Actions</th> 
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($coaches)): ?>
            <?php foreach($coaches as $h): ?>
            <tr>
                <td><?= htmlspecialchars($h['first_name'] . " " . $h['last_name']) ?></td>
                <td><?= htmlspecialchars($h['specialization']) ?></td>
                <td> <a href="edit_coach.php?id=<?= $h['coach_id'] ?>">Edit</a> | 
                     <a href="delete_coach.php?id=<?= $h['coach_id'] ?>" 
                     onclick="return confirm('Delete this coach?');" 
                     style="color: red;">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2">No coaches found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>
</body>
</html>