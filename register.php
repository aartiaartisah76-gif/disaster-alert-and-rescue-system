<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
include 'conn.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $type     = $_POST['disaster_type'];
    $address  = trim($_POST['address']);

    // Validation
    if ($name=="" || $email=="" || $phone=="" || $password=="" || $confirm=="" || $type=="" || $address=="") {
        $message = "All fields are required!";
    }
    elseif (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        $message = "Name must contain only alphabets!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    }
    elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";
    }
    elseif ($password !== $confirm) {
        $message = "Passwords do not match!";
    }
    else {

        // Duplicate email check
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered!";
        } 
        else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users 
                (full_name, email, phone, password, address, disaster_type) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssss",
                $name,
                $email,
                $phone,
                $hashedPassword,
                $address,
                $type
            );

            if ($stmt->execute()) {
                $message = "Registered Successfully ✅";
            } else {
                $message = "Error occurred ❌";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Disaster Alert System</title>

<style>
body {
    font-family: Arial;
    background: #f2f2f2;
}
form {
    background: #fff;
    width: 350px;
    padding: 20px;
    margin: 50px auto;
    border-radius: 5px;
}
input, select, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    font-size: 1em;
}
button {
    background: #28a745;
    color: #fff;
    border: none;
    cursor: pointer;
}
.msg {
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
}
.error { color: red; }
.success { color: green; }
</style>
</head>

<body>

<h2 style="text-align:center;">Register for Disaster Alert System</h2>

<form method="POST" autocomplete="off">

<?php if($message!=""){ ?>
<div class="msg <?= ($message=="Registered Successfully ✅")?'success':'error' ?>">
    <?= $message ?>
</div>
<?php } ?>

<label>Name *</label>
<input type="text" name="name" placeholder="Full Name" required>

<label>Email *</label>
<input type="email" name="email" placeholder="example@gmail.com" required>

<label>Phone *</label>
<input type="text" name="phone" placeholder="98XXXXXXXX" required>

<label>Password *</label>
<input type="password" name="password" placeholder="Create Password" required>

<label>Confirm Password *</label>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<label>Disaster Type *</label>
<select name="disaster_type" required>
    <option value="">-- Select --</option>
    <option value="Earthquake">Earthquake</option>
    <option value="Flood">Flood</option>
    <option value="Fire">Fire</option>
</select>

<label>Address / Location *</label>
<input type="text" name="address" placeholder="Your Area / City" required>

<button type="submit">Register</button>

</form>

</body>
</html>
