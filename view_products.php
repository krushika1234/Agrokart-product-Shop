<?php
// 🔧 DATABASE CONNECTION (EDIT THIS)
$host = "sql100.infinityfree.com";       // or your hosting DB host
$user = "if0_41512354";            // DB username
$pass = "Krushika65";                // DB password
$dbname = "if0_41512354_farmer"; // DB name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch products
$result = $conn->query("SELECT * FROM products1 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farm Products</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f8f2;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            background: green;
            color: white;
            padding: 15px;
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 0 10px #ccc;
        }

        .card h3 {
            margin: 0;
            color: green;
        }

        .category {
            font-size: 14px;
            color: gray;
        }

        .price {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .quantity {
            font-size: 14px;
            color: #555;
        }

        .desc {
            margin-top: 10px;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            font-size: 18px;
            color: gray;
        }
    </style>
</head>
<body>

<h1>🌾 Agricultural Products</h1>

<div class="container">
    <div class="grid">

        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='card'>
                        <h3>{$row['name']}</h3>
                        <div class='category'>{$row['category']}</div>
                        <div class='price'>₹ {$row['price']}</div>
                        <div class='quantity'>Stock: {$row['quantity']}</div>
                        <div class='desc'>{$row['description']}</div>
                      </div>";
            }
        } else {
            echo "<p class='empty'>No products available</p>";
        }
        ?>

    </div>
</div>

</body>
</html>