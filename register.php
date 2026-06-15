<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ Safe input handling
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($fullname) || empty($email) || empty($phone) || empty($password)) {
        $message = "All fields are required!";
    } else {

        /* -------- DATABASE CONNECTION -------- */
        $servername = "sql100.infinityfree.com";
        $username   = "if0_41512354";
        $dbpassword = "Krushika65";
        $database   = "if0_41512354_farmer";

        $conn = new mysqli($servername, $username, $dbpassword, $database);

        if ($conn->connect_error) {
            die("Database connection failed");
        }

        /* -------- CHECK EMAIL -------- */
        $check = $conn->prepare(
            "SELECT `Email` FROM `Farmer` WHERE `Email` = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered!";
        } else {

            /* -------- INSERT FARMER -------- */
            $stmt = $conn->prepare(
                "INSERT INTO `Farmer`
                (`Full Name`, `Email`, `Password`, `Phone Number`)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $fullname,
                $email,
                $password,   // ✅ plain text password
                $phone
            );

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed!";
            }

            $stmt->close();
        }

        $check->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>AgroKart | Farmer Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .container {
            background: white;
            width: 360px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c7a2c;
        }
        label { font-weight: bold; }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2c7a2c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: #246622; }
        .toggle-link {
            text-align: center;
            margin-top: 15px;
        }
        .msg {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Farmer Registration</h2>

    <?php if ($message): ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" required>

        <button type="submit">Register</button>
    </form>

    <div class="toggle-link">
        <a href="login.php">Already have account? Login</a>
    </div>
</div>

</body>
</html>
