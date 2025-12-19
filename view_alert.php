<?php
session_start();

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "myproject");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- FETCH ALERTS ---------- */
$alerts_sql = "SELECT * FROM alerts ORDER BY created_at DESC";
$alerts_result = $conn->query($alerts_sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Alerts</title>
<style>
body { font-family: Arial; background:#f2f2f2; margin:0; }
.header {
    background:#e74c3c;
    color:white;
    padding:15px;
}
.header a { float:right; color:white; text-decoration:none; font-weight:bold; }
.container { width:90%; margin:auto; margin-top:20px; }
.table-box {
    background:white;
    padding:15px;
    border-radius:5px;
}
table {
    width:100%;
    border-collapse: collapse;
}
th, td {
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th {
    background:#e74c3c;
    color:white;
}
</style>
</head>

<body>
<a href="logout.php">Logout</a>

<div class="header">
    <h2>All Disaster Alerts</h2>
    <a href="dashboard.php">← Dashboard</a>
    <a href="logout.php" style="margin-left:20px;">Logout</a>
</div>

<div class="container">
<div class="table-box">
<table>
    <tr>
        <th>S.N</th>
        <th>User Email</th>
        <th>Problem</th>
        <th>Location</th>
        <th>Description</th>
        <th>Date</th>
    </tr>

    <?php
    if ($alerts_result->num_rows > 0) {
        $sn = 1;
        while ($row = $alerts_result->fetch_assoc()) {
            echo "<tr>
                <td>$sn</td>
                <td>{$row['user_email']}</td>
                <td>{$row['disaster_type']}</td>
                <td>{$row['location']}</td>
                <td>{$row['description']}</td>
                <td>{$row['created_at']}</td>
            </tr>";
            $sn++;
        }
    } else {
        echo "<tr><td colspan='6'>No alerts found</td></tr>";
    }
    ?>
</table>
</div>
</div>

</body>
</html>
