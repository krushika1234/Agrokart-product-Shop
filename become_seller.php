<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);
    $address = trim($_POST['address']);
    $product = trim($_POST['product']);

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {

        $check = $conn->prepare("SELECT id FROM sellers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        } else {

            $stmt = $conn->prepare("INSERT INTO sellers (name, email, phone, password, address, product) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $phone, $password, $address, $product);

            if ($stmt->execute()) {
                header("Location: seller_login.php");
                exit();
            } else {
                $error = "Error: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seller Registration</title>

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
  background: white;
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  width: 380px;
  padding: 30px;
}

h2 {
  text-align: center;
  color: #2c7a2c;
  margin-bottom: 20px;
}

label {
  font-weight: bold;
  margin-bottom: 5px;
  display: block;
}

input, textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

input:focus, textarea:focus {
  outline: none;
  border-color: #2c7a2c;
}

.password-box {
  position: relative;
}

.password-box span {
  position: absolute;
  right: 10px;
  top: 12px;
  cursor: pointer;
  font-size: 0.9rem;
  color: #555;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #2c7a2c;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}

button:hover {
  background-color: #246622;
}

.error {
  color: red;
  text-align: center;
  margin-bottom: 10px;
}

.toggle-link {
  margin-top: 15px;
  text-align: center;
}

.toggle-link a {
  color: #2c7a2c;
  text-decoration: none;
  font-weight: bold;
}
</style>

<script>
function togglePassword(id) {
  const input = document.getElementById(id);
  input.type = input.type === "password" ? "text" : "password";
}

function validateForm() {
  const pass = document.getElementById("password").value;
  const confirm = document.getElementById("confirm_password").value;

  if (pass !== confirm) {
    alert("Passwords do not match!");
    return false;
  }
  return true;
}
</script>

</head>
<body>

<div class="container">
  <h2>Seller Registration</h2>

  <!-- ERROR MESSAGE -->
  <?php if(!empty($error)): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- FORM -->
  <form method="POST" onsubmit="return validateForm()">

    <label>Full Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Phone</label>
    <input type="tel" name="phone" pattern="[0-9]{10}" placeholder="10-digit number" required>

    <label>Password</label>
    <div class="password-box">
      <input type="password" id="password" name="password" required>
      <span onclick="togglePassword('password')">👁️</span>
    </div>

    <label>Confirm Password</label>
    <div class="password-box">
      <input type="password" id="confirm_password" name="confirm_password" required>
      <span onclick="togglePassword('confirm_password')">👁️</span>
    </div>

    <label>Address</label>
    <textarea name="address" required></textarea>

    <label>Product Type</label>
    <input type="text" name="product" placeholder="e.g., Vegetables, Fruits" required>

    <button type="submit">Register</button>

  </form>

  <div class="toggle-link">
    <a href="seller_login.php">Already a seller? Login</a>
  </div>
</div>

</body>
</html>