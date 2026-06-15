<?php
$servername = "sql100.infinityfree.com";
$username   = "if0_41512354";   // ✅ no spaces
$password   = "Krushika65";
$dbname     = "if0_41512354_farmer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>