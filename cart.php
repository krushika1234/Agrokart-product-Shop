<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    die("Please login first");
}

$email = $_SESSION['email'];

/* ---------------- REMOVE ITEM ---------------- */
if (isset($_GET['remove'])) {
    $item = $_GET['remove'];

    if (isset($_SESSION['cart'][$item])) {
        unset($_SESSION['cart'][$item]);
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

/* ---------------- PAYMENT LOGIC ---------------- */
$paymentSuccess = false;
$paymentError = "";
$paidTotal = 0;
$paidMethod = "";

if (isset($_POST['pay'])) {

    $name = htmlspecialchars(trim($_POST['name']));
    $address = htmlspecialchars(trim($_POST['address']));
    $method = $_POST['payment_method'];

    if ($name == "" || $address == "") {
        $paymentError = "Please fill all details.";
    } else {

        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['quantity'];
            }
        }

        if ($total > 0) {

            $conn->begin_transaction();

            try {

                $stmt = $conn->prepare("
                    INSERT INTO Orders 
                    (farmer_email, total_amount, payment_method, name, address) 
                    VALUES (?, ?, ?, ?, ?)
                ");

                if (!$stmt) {
                    throw new Exception($conn->error);
                }

                $stmt->bind_param("sdsss", $email, $total, $method, $name, $address);

                if (!$stmt->execute()) {
                    throw new Exception($stmt->error);
                }

                $conn->commit();

                $_SESSION['cart'] = [];

                $paymentSuccess = true;
                $paidTotal = $total;
                $paidMethod = $method;

            } catch (Exception $e) {
                $conn->rollback();
                $paymentError = $e->getMessage();
            }
        }
    }
}

/* ---------------- FETCH ORDERS ---------------- */
$orderSql = "SELECT * FROM Orders WHERE farmer_email = ? ORDER BY id DESC";
$orderStmt = $conn->prepare($orderSql);
$orderStmt->bind_param("s", $email);
$orderStmt->execute();
$orders = $orderStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Agrokart Cart</title>

<style>
body { font-family: Arial; background:#f1f8e9; margin:0; }
header { background:#2e7d32; color:white; padding:15px; text-align:center; }
.container { padding:20px; }

.card {
    background:white;
    padding:15px;
    margin:10px;
    display:inline-block;
    border-radius:8px;
}

.cart, .payment, .orders {
    background:white;
    padding:15px;
    margin-top:20px;
    border-radius:8px;
}

button {
    background:green;
    color:white;
    padding:8px;
    border:none;
    cursor:pointer;
}

a { color:red; margin-left:10px; }
</style>
</head>

<body>

<header>
<h1>🌾 Agrokart</h1>
</header>



<!-- CART -->
<div class="cart">
<h2>🛒 Your Cart</h2>

<?php
$total = 0;

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $name => $item) {

        $sub = $item['price'] * $item['quantity'];
        $total += $sub;

        echo "<p>
                $name - ₹{$item['price']} x {$item['quantity']} = ₹$sub
                <a href='?remove=$name'>❌ Remove</a>
              </p>";
    }

    echo "<h3>Total: ₹$total</h3>";

} else {
    echo "<p>Cart is empty</p>";
}
?>

</div>

<!-- PAYMENT -->
<?php if (!empty($_SESSION['cart'])): ?>
<div class="payment">
<h2>💳 Payment</h2>

<form method="POST">
<input type="text" name="name" placeholder="Your Name" required><br><br>
<input type="text" name="address" placeholder="Your Address" required><br><br>

<select name="payment_method">
<option>UPI</option>
<option>Card</option>
<option>Cash on Delivery</option>
</select><br><br>

<button type="submit" name="pay">Pay Now</button>
</form>

</div>
<?php endif; ?>

<!-- SUCCESS -->
<?php if ($paymentSuccess): ?>
<div class="cart">
<h2>✅ Payment Successful</h2>
<p>Total Paid: ₹<?php echo $paidTotal; ?></p>
<p>Payment Method: <?php echo $paidMethod; ?></p>
</div>
<?php endif; ?>

<!-- ORDER HISTORY -->
<div class="orders">
<h2>📦 Your Orders</h2>

<?php
if ($orders->num_rows > 0) {

    while ($row = $orders->fetch_assoc()) {

        echo "<div style='border-bottom:1px solid #ccc; padding:10px 0;'>";
        echo "<p><b>Order ID:</b> ".$row['id']."</p>";
        echo "<p><b>Total:</b> ₹".$row['total_amount']."</p>";
        echo "<p><b>Payment:</b> ".$row['payment_method']."</p>";
        echo "<p><b>Name:</b> ".$row['name']."</p>";
        echo "<p><b>Date:</b> ".$row['created_at']."</p>";
        echo "</div>";
    }

} else {
    echo "<p>No orders yet 😢</p>";
}
?>

</div>

</div>

</body>
</html>