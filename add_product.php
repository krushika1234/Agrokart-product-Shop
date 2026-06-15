<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $host = "sql100.infinityfree.com";   // usually localhost
    $user = "if0_41512354";        // your DB username
    $pass = "Krushika65";            // your DB password
    $dbname = "if0_41512354_farmer"; // your DB name

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "INSERT INTO products (name, category, price, quantity, description)
            VALUES ('$name', '$category', '$price', '$quantity', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product added successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f4f8f2;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: green;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
        }

        button:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Product</h2>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Product Name" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option>Vegetable</option>
            <option>Fruit</option>
            <option>Fertilizer</option>
            <option>Seeds</option>
            <option>Saplings</option>
        </select>

        <input type="number" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>

        <textarea name="description" placeholder="Description"></textarea>

        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>