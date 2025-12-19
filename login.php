<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "myproject";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

$message = "";

// If already logged in, redirect based on role
if (isset($_SESSION['email'])) {
    if($_SESSION['email'] == 'admin@gmail.com'){
        header("Location: admin_panel.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $message = "Email and Password are required!";
    } else {

        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {

            $stmt->bind_result($hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {

                $_SESSION['email'] = $email;

                // 🔗 Redirect based on admin or normal user
                if($email == 'admin@gmail.com'){
                    header("Location: admin_panel.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit();

            } else {
                $message = "Incorrect Password ❌";
            }

        } else {
            $message = "Email not registered ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body { font-family: Arial; background:#f2f2f2; }
form {
    background:#fff;
    width:350px;
    padding:20px;
    margin:80px auto;
    border-radius:5px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input {
    width:100%;
    padding:10px;
    margin-top:10px;
}
button {
    width:100%;
    padding:10px;
    margin-top:15px;
    background:#e74c3c;
    color:#fff;
    border:none;
    cursor:pointer;
}
.msg { text-align:center; color:red; margin-bottom:10px; }
.password-container { position: relative; }
.toggle-btn {
    position:absolute;
    top:50%;
    right:10px;
    transform:translateY(-50%);
    cursor:pointer;
    background:none;
    border:none;
}
</style>
</head>

<body>

<h2 style="text-align:center;">Login</h2>

<form method="POST">

    <?php if($message!="") echo "<div class='msg'>$message</div>"; ?>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <div class="password-container">
        <input type="password" id="password" name="password" required>
        <button type="button" class="toggle-btn" onclick="togglePassword()">Show</button>
    </div>

    <button type="submit">Login</button>
</form>

<script>
function togglePassword(){
    let pass = document.getElementById("password");
    let btn = document.querySelector(".toggle-btn");

    if(pass.type==="password"){
        pass.type="text";
        btn.innerHTML="Hide";
    } else {
        pass.type="password";
        btn.innerHTML="Show";
    }
}
</script>

</body>
</html>
