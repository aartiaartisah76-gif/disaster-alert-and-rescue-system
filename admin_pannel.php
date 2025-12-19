<?php
session_start();

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['email']) || $_SESSION['email'] != 'admin@gmail.com') {
    header("Location: login.php");
    exit();
}

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "myproject");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- UPDATE STATUS ---------- */
$msg = "";
if (isset($_POST['update_status'])) {
    $alert_id = $_POST['alert_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE alerts SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $alert_id);
    if ($stmt->execute()) {
        $msg = "Status updated successfully ✅";
    } else {
        $msg = "Failed to update status ❌";
    }
}

/* ---------- FETCH ALERTS ---------- */
$alerts_sql = "SELECT * FROM alerts ORDER BY created_at DESC";
$alerts_result = $conn->query($alerts_sql);

/* ---------- SUMMARY CARDS ---------- */
$total_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts")->fetch_assoc()['total'];
$pending_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts WHERE status='Pending'")->fetch_assoc()['total'];
$resolved_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts WHERE status='Resolved'")->fetch_assoc()['total'];
$inprogress_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts WHERE status='In Progress'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>
body { font-family: Arial; background:#f2f2f2; margin:0; }
.header {
    background:#e74c3c;
    color:white;
    padding:15px;
}
.header a { float:right; color:white; text-decoration:none; font-weight:bold; margin-left:20px; }
.container { width:90%; margin:auto; margin-top:20px; }

.cards { margin-top:20px; }
.card {
    display:inline-block;
    width:200px;
    background:white;
    padding:15px;
    margin:10px;
    text-align:center;
    border-radius:5px;
}

.table-box {
    background:white;
    padding:15px;
    border-radius:5px;
    margin-top:20px;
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
button { padding:5px 10px; background:#e74c3c; color:white; border:none; cursor:pointer; border-radius:3px; }
.msg { text-align:center; color:green; margin-bottom:10px; }
</style>
</head>

<body>

<div class="header">
    <h2>Admin Panel</h2>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<?php if($msg!="") echo "<div class='msg'>$msg</div>"; ?>

<!-- SUMMARY CARDS -->
<div class="cards">
    <div class="card">
        <h3>Total Alerts</h3>
        <h2><?= $total_alerts ?></h2>
    </div>
    <div class="card">
        <h3>Pending</h3>
        <h2><?= $pending_alerts ?></h2>
    </div>
    <div class="card">
        <h3>In Progress</h3>
        <h2><?= $inprogress_alerts ?></h2>
    </div>
    <div class="card">
        <h3>Resolved</h3>
        <h2><?= $resolved_alerts ?></h2>
    </div>
</div>

<!-- ALERT TABLE -->
<div class="table-box">
<h3>All Disaster Alerts</h3>
<table>
<tr>
    <th>S.N</th>
    <th>User Email</th>
    <th>Problem</th>
    <th>Location</th>
    <th>Description</th>
    <th>Date</th>
    <th>Status</th>
    <th>Update</th>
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
            <td>{$row['status']}</td>
            <td>
                <form method='POST' style='margin:0;'>
                    <input type='hidden' name='alert_id' value='{$row['id']}'>
                    <select name='status'>
                        <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                        <option value='In Progress' ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                        <option value='Resolved' ".($row['status']=='Resolved'?'selected':'').">Resolved</option>
                    </select>
                    <button type='submit' name='update_status'>Update</button>
                </form>
            </td>
        </tr>";
        $sn++;
    }
} else {
    echo "<tr><td colspan='8'>No alerts found</td></tr>";
}
?>
</table>
</div>

</div>
</body>
</html>
