<?php
session_start();

if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

$seller_name = htmlspecialchars($_SESSION['seller_name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Seller Dashboard</title>

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f4f7fb;
}

/* Navbar */
.navbar {
  background: #2c7a2c;
  color: white;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.navbar h2 {
  margin: 0;
}

.logout-btn {
  background: white;
  color: #2c7a2c;
  border: none;
  padding: 8px 15px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
}

.logout-btn:hover {
  background: #e6f5ec;
}

/* Container */
.container {
  padding: 30px;
}

/* Welcome */
.welcome {
  font-size: 22px;
  margin-bottom: 20px;
}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.1);
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card h3 {
  margin: 0;
  color: #2c7a2c;
}

.card p {
  color: #555;
}

.card button {
  margin-top: 10px;
  padding: 10px;
  width: 100%;
  border: none;
  border-radius: 5px;
  background: #2c7a2c;
  color: white;
  cursor: pointer;
}

.card button:hover {
  background: #246622;
}

/* Footer */
.footer {
  text-align: center;
  margin-top: 40px;
  color: #777;
}
</style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h2>🌾 AgroKart Seller Panel</h2>
  <form action="seller_logout.php" method="POST">
    <button class="logout-btn">Logout</button>
  </form>
</div>

<!-- Main -->
<div class="container">

  <div class="welcome">
    Welcome, <strong><?php echo $seller_name; ?></strong> 👋
  </div>

  <div class="cards">

    <div class="card">
      <h3>➕ Add Product</h3>
      <p>Add new items to your store.</p>
      <button onclick="location.href='add_product.php'">Add Product</button>
    </div>

    <div class="card">
      <h3>📦 View Products</h3>
      <p>Check and manage your products.</p>
      <button onclick="location.href='view_products.php'">View Products</button>
    </div>

    <div class="card">
      <h3>📊 Sales</h3>
      <p>Track your sales performance.</p>
      <button disabled>Coming Soon</button>
    </div>

    <div class="card">
      <h3>⚙ Settings</h3>
      <p>Update your profile info.</p>
      <button disabled>Coming Soon</button>
    </div>

  </div>

  <div class="footer">
    © 2026 AgroKart | Seller Dashboard
  </div>

</div>

</body>
</html>