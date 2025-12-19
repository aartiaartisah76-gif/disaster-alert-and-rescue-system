<?php
session_start();

if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "myproject");
if ($conn->connect_error) {
    die("Database connection failed");
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_SESSION['admin_email'];
    $disaster = $_POST['disaster_type'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    if ($disaster == "" || $location == "") {
        $msg = "Please fill all required fields ❌";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO alerts (user_email, disaster_type, location, description)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $email, $disaster, $location, $description);

        if ($stmt->execute()) {
            $msg = "Alert submitted successfully ✅";
        } else {
            $msg = "Something went wrong ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Alert</title>
<style>
body { font-family: Arial; background:#f2f2f2; }
.form-box {
    width:400px;
    background:white;
    padding:20px;
    margin:80px auto;
    border-radius:5px;
}
input, select, textarea {
    width:100%;
    padding:10px;
    margin-top:10px;
}
button {
    width:100%;
    padding:10px;
    background:#e74c3c;
    color:white;
    border:none;
    margin-top:15px;
    cursor:pointer;
}
.msg { text-align:center; color:green; margin-bottom:10px; }
a { text-decoration:none; color:#e74c3c; }
</style>
</head>

<body>
<a href="logout.php">Logout</a>

<div class="form-box">

<h2>Report Disaster</h2>

<?php if($msg!="") echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">

    <label>Your Email</label>
    <input type="email" value="<?= $_SESSION['admin_email']; ?>" readonly>

    <label>Disaster Type *</label>
    <select name="disaster_type" required>
        <option value="">-- Select --</option>
        <option>Flood</option>
        <option>Fire</option>
        <option>Earthquake</option>
        <option>Landslide</option>
    </select>

    <label>Location *</label>
    <input type="text" name="location" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <button type="submit">Submit Alert</button>
</form>

<br>
<a href="dashboard.php">← Back to Dashboard</a>

</div>

</body>
</html>
