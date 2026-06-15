<?php
session_start();

if (!isset($_SESSION['email'])) {
    die("Please login first");
}

$farmer_email = $_SESSION['email'];

/* -------- GET PRODUCT DATA -------- */
$product_name = $_POST['product_name'] ?? '';
$price        = $_POST['price'] ?? 0;
$quantity     = $_POST['quantity'] ?? 1;

/* -------- VALIDATION -------- */
if ($product_name == '' || $price <= 0) {
    die("Invalid product data");
}

/* -------- SESSION CART -------- */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If product already exists → increase quantity
if (isset($_SESSION['cart'][$product_name])) {
    $_SESSION['cart'][$product_name]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$product_name] = [
        'price' => $price,
        'quantity' => $quantity
    ];
}

/* -------- DATABASE INSERT -------- */
$servername = "sql100.infinityfree.com";
$username   = "if0_41512354";
$dbpassword = "Krushika65";
$database   = "if0_41512354_farmer";

$con = new mysqli($servername, $username, $dbpassword, $database);

if ($con->connect_error) {
    die("DB error");
}

// Check if already exists in DB
$check = $con->prepare("SELECT id, quantity FROM Cart WHERE farmer_email=? AND product_name=?");
$check->bind_param("ss", $farmer_email, $product_name);
$check->execute();
$result = $check->get_result();

if ($row = $result->fetch_assoc()) {
    // Update quantity
    $newQty = $row['quantity'] + $quantity;

    $update = $con->prepare("UPDATE Cart SET quantity=? WHERE id=?");
    $update->bind_param("ii", $newQty, $row['id']);
    $update->execute();

} else {
    // Insert new
    $stmt = $con->prepare("INSERT INTO Cart (farmer_email, product_name, price, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $farmer_email, $product_name, $price, $quantity);
    $stmt->execute();
}

$con->close();

/* -------- REDIRECT -------- */
header("Location: cart.php");
exit();
?>