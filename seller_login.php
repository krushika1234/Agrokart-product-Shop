<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, name, password FROM sellers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $stmt->bind_result($id, $name, $password_db);
        $stmt->fetch();

        if ($password === $password_db) {

            session_regenerate_id(true);

            $_SESSION['seller_id'] = $id;
            $_SESSION['seller_name'] = $name;

            header("Location: seller_dashboard.php");
            exit();

        } else {
            $error = "Invalid email or password!";
        }

    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AgroKart Seller Login</title>

<style>
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(to right, #e6f5ec, #f0f4f8);
  margin: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  background: #fff;
  padding: 30px;
  width: 350px;
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

h2 {
  text-align: center;
  color: #2c7a2c;
  margin-bottom: 20px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

input:focus {
  outline: none;
  border-color: #2c7a2c;
}

button {
  width: 100%;
  padding: 12px;
  background: #2c7a2c;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}

button:hover {
  background: #246622;
}

.error {
  color: red;
  text-align: center;
  margin-bottom: 10px;
}

.toggle-link {
  text-align: center;
  margin-top: 15px;
}

.toggle-link a {
  color: #2c7a2c;
  text-decoration: none;
  font-weight: bold;
}

.toggle-link a:hover {
  text-decoration: underline;
}
</style>

</head>
<body>

<div class="container">
  <h2>Seller Login</h2>

  <?php if(!empty($error)): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="Enter your email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" placeholder="Enter your password" required>

    <button type="submit">Login</button>
  </form>

  <div class="toggle-link">
    Don't have an account? <a href="become_seller.php">Register</a>
  </div>
</div>

</body>
</html>