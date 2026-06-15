<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$loginError = "";

/* ---------------- DATABASE CONFIG ---------------- */
$servername = "sql100.infinityfree.com";
$username   = "if0_41512354";
$dbpassword = "Krushika65";
$database   = "if0_41512354_farmer";

/* ---------------- CONNECT ---------------- */
$con = new mysqli($servername, $username, $dbpassword, $database);

if ($con->connect_error) {
    die("Something went wrong. Please try again later.");
}

/* ---------------- AUTO LOGIN (REMEMBER ME) ---------------- */
if (!isset($_SESSION['email']) && isset($_COOKIE['auth_token'])) {

    $token = $_COOKIE['auth_token'];

    $stmt = $con->prepare("SELECT Email, `Full Name` FROM Farmer WHERE remember_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($email, $fullName);
        $stmt->fetch();

        $_SESSION['email'] = $email;
        $_SESSION['fullName'] = $fullName;

        header("Location: index.php");
        exit();
    }
}

/* ---------------- LOGIN PROCESS ---------------- */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = filter_var(trim($_POST['Email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['Password']);
    $remember = isset($_POST['remember']);

    if (empty($email) || empty($password)) {
        $loginError = "Email and password are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loginError = "Invalid email format!";
    } else {

        $stmt = $con->prepare("SELECT Password, `Full Name` FROM Farmer WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {

            $stmt->bind_result($db_password, $fullName);
            $stmt->fetch();

            /* -------- PLAIN TEXT PASSWORD CHECK -------- */
            if ($password === $db_password) {

                session_regenerate_id(true);

                $_SESSION['email'] = $email;
                $_SESSION['fullName'] = $fullName;

                /* -------- REMEMBER ME -------- */
                if ($remember) {

                    $token = bin2hex(random_bytes(32));

                    // Save token in DB
                    $update = $con->prepare("UPDATE Farmer SET remember_token = ? WHERE Email = ?");
                    $update->bind_param("ss", $token, $email);
                    $update->execute();

                    // Save token in cookie
                    setcookie("auth_token", $token, time() + (86400 * 30), "/", "", false, true);
                }

                header("Location: index.php");
                exit();

            } else {
                $loginError = "Invalid password";
            }

        } else {
            $loginError = "Email not found";
        }

        $stmt->close();
    }
}

$con->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AgroKart Login</title>

<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f4f8;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding-top: 50px;
}
.container {
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  width: 360px;
  padding: 30px 40px;
}
h2 {
  text-align: center;
  color: #2c7a2c;
  margin-bottom: 20px;
}
form {
  display: flex;
  flex-direction: column;
}
label {
  margin-bottom: 6px;
  font-weight: bold;
  color: #333;
}
input[type="email"],
input[type="password"] {
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 1rem;
}
button {
  background-color: #2c7a2c;
  color: white;
  padding: 12px;
  font-size: 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
button:hover {
  background-color: #246622;
}
.error {
  color: #cc0000;
  font-size: 0.9rem;
  margin-bottom: 10px;
  text-align: center;
}
.toggle-link {
  margin-top: 15px;
  text-align: center;
  font-size: 0.9rem;
}
.toggle-link a {
  color: #2c7a2c;
  text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">
  <h2>Login to AgroKart</h2>

  <?php if ($loginError): ?>
      <div class="error"><?php echo $loginError; ?></div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <label>Email</label>
    <input type="email" name="Email" required>

    <label>Password</label>
    <input type="password" name="Password" required>

    <button type="submit">Login</button>
  </form>

  <div class="toggle-link">
    <a href="register.php">Don't have an account? Register</a>
  </div>
</div>

</body>
</html>