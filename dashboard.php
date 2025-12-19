<?php
session_start();

/* ---------- SECURITY CHECK ---------- */
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "myproject");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- FETCH USER INFO ---------- */
$user_sql = "SELECT name, email FROM users WHERE email=?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

/* ---------- COUNTS ---------- */
$total_alerts = $conn->query("SELECT COUNT(*) AS total FROM alerts")->fetch_assoc()['total'];

/* ---------- FETCH ALERTS ---------- */
$alerts_sql = "SELECT * FROM alerts ORDER BY created_at DESC";
$alerts_result = $conn->query($alerts_sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body { font-family: Arial; background:#f2f2f2; margin:0; }
.header {
    background:#e74c3c;
    color:white;
    padding:15px;
    overflow:hidden;
}
.header h2 { float:left; margin:0; }
.navbar a {
    color:white;
    text-decoration:none;
    font-weight:bold;
    margin-left:20px;
}
.navbar { float:right; }
.container { width:90%; margin:auto; }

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
    margin-top:20px;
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
th { background:#e74c3c; color:white; }

.logout {
    float:right;
    color:white;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="header">
    <h2>Dashboard</h2>
    <div class="navbar">
        <a href="add_alert.php">➕ Add Alert</a>
        <a href="view_alerts.php">📋 View Alerts</a>
        <a href="update_status.php">⚙️ Update Status</a>
        <?php if($email=='admin@gmail.com'){ ?>
            <a href="admin_panel.php">🔒 Admin Panel</a>
        <?php } ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- USER INFO -->
    <div class="card">
        <h3>User Info</h3>
        <p><b>Name:</b> <?= htmlspecialchars($user['name']); ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($user['email']); ?></p>
    </div>

    <!-- SUMMARY -->
    <div class="cards">
        <div class="card">
            <h3>Total Alerts</h3>
            <h2><?= $total_alerts; ?></h2>
        </div>
    </div>

    <!-- ALERT TABLE -->
    <div class="table-box">
        <h3>Disaster Alerts</h3>
        <table>
            <tr>
                <th>S.N</th>
                <th>User Email</th>
                <th>Problem</th>
                <th>Location</th>
                <th>Date</th>
            </tr>

            <?php
            if ($alerts_result->num_rows > 0) {
                $sn = 1;
                while ($row = $alerts_result->fetch_assoc()) {
                    echo "<tr>
                        <td>$sn</td>
                        <td>".htmlspecialchars($row['user_email'])."</td>
                        <td>".htmlspecialchars($row['disaster_type'])."</td>
                        <td>".htmlspecialchars($row['location'])."</td>
                        <td>".htmlspecialchars($row['created_at'])."</td>
                    </tr>";
                    $sn++;
                }
            } else {
                echo "<tr><td colspan='5'>No alerts found</td></tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>
