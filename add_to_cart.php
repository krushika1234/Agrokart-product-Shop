<?php
session_start();

// ✅ LOGIN CHECK
if (!isset($_SESSION['email'])) {
    echo "<h2>Please login first</h2>";
    exit();
}

$farmerEmail = $_SESSION['email'];
$productName = $_POST['product_name'] ?? '';
$price = $_POST['price'] ?? '';

$con = new mysqli("sql100.infinityfree.com", "if0_41512354", "Krushika65", "if0_41512354_farmer");

if ($con->connect_error) {
    die("DB Error");
}

$message = "";

if ($productName && $price) {

    $stmt = $con->prepare("SELECT quantity FROM Cart WHERE farmer_email=? AND product_name=?");
    $stmt->bind_param("ss", $farmerEmail, $productName);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $stmt->bind_result($qty);
        $stmt->fetch();
        $newQty = $qty + 1;

        $update = $con->prepare("UPDATE Cart SET quantity=? WHERE farmer_email=? AND product_name=?");
        $update->bind_param("iss", $newQty, $farmerEmail, $productName);
        $update->execute();
        $update->close();

        $message = "Quantity Updated!";
    } else {

        $insert = $con->prepare("INSERT INTO Cart (farmer_email, product_name, price, quantity) VALUES (?, ?, ?, 1)");
        $insert->bind_param("ssd", $farmerEmail, $productName, $price);
        $insert->execute();
        $insert->close();

        $message = "Product Added!";
    }

    $stmt->close();
}

$con->close();
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    text-align: center;
    padding-top: 100px;
}
.box {
    background: #fff;
    padding: 30px;
    margin: auto;
    width: 300px;
    box-shadow: 0 0 10px #ccc;
}
.btn {
    display: block;
    margin: 10px;
    padding: 10px;
    background: green;
    color: white;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="box">
    <h2><?php echo $message; ?></h2>
    <a href="cart.php" class="btn">View Cart</a>
    <a href="index.php" class="btn">Continue Shopping</a>
</div>

</body>
</html>