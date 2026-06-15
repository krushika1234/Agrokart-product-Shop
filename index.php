<?php
session_start();

// Use cookie if session not set
if (!isset($_SESSION['fullName']) && isset($_COOKIE['user_fullName'])) {
    $_SESSION['fullName'] = $_COOKIE['user_fullName'];
}

$loggedIn = isset($_SESSION['fullName']);
$username = $_SESSION['fullName'] ?? '';

?>
<?php
session_start();

// Default cart count
$cartCount = 0;

if (isset($_SESSION['email'])) {
    $farmerEmail = $_SESSION['email'];

    // DB connection
    $con = new mysqli("sql100.infinityfree.com", "if0_41512354", "Krushika65", "if0_41512354_farmer");
    if (!$con->connect_error) {
        // Count total items in cart for this farmer
        $stmt = $con->prepare("SELECT SUM(quantity) as total_items FROM Cart WHERE farmer_email=?");
        $stmt->bind_param("s", $farmerEmail);
        $stmt->execute();
        $stmt->bind_result($totalItems);
        $stmt->fetch();

        if ($totalItems) {
            $cartCount = $totalItems;
        }

        $stmt->close();
        $con->close();
    }
}
?>

  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroKart - Agriculture Marketplace</title>
    <style>
        /* Global Styles */
        :root {
            --primary: #4CAF50;
            --primary-light: #81C784;
            --primary-dark: #2E7D32;
            --secondary: #FFC107;
            --light: #F5F5F5;
            --dark: #212121;
            --gray: #757575;
            --white: #FFFFFF;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        section {
            padding: 60px 0;
        }

        h1, h2, h3, h4 {
            margin-bottom: 15px;
            font-weight: 600;
        }

        h1 {
            font-size: 2.5rem;
            line-height: 1.2;
        }

        h2 {
            font-size: 2rem;
            color: var(--primary-dark);
        }

        h3 {
            font-size: 1.5rem;
        }

        p {
            margin-bottom: 15px;
            color: var(--gray);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: var(--border-radius);
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: var(--box-shadow);
        }

        .btn-outline {
            border: 1px solid var(--primary);
            color: var(--primary);
            background-color: transparent;
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        .text-center {
            text-align: center;
        }

        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 40px;
            padding-bottom: 10px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 4px;
            background-color: var(--secondary);
        }

        .bg-white {
            background-color: var(--white);
        }

        /* Header Styles */
        header {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

   .logo {
    display: flex;
    align-items: center;
}

.logo img {
    height: 100px;
    width: 100px;
    border-radius: 50%;   /* makes it circular */
    object-fit: cover;
    margin-right: 10px;
}

.logo h1 {
    color: #2e7d32;
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
}
        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            font-weight: 500;
            color: var(--dark);
            transition: color 0.3s ease;
            position: relative;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        nav ul li a:hover:after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap:30px;
        
        
        }

        .cart-icon {
            position: relative;
            margin-left: 20px;
            cursor: pointer;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--secondary);
            color: var(--dark);
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.7rem;
            font-weight: bold;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--primary);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQIpBXzP86kSo4T-h9P1WWhwxm0QcmWssolEA&s') no-repeat center center/cover;
            height: 80vh;
            min-height: 500px;
            display: flex;
            align-items: center;
            color: var(--white);
        }

        .hero-content {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            color: rgba(255,255,255,0.9);
            margin-bottom: 30px;
            font-size: 1.1rem;
        }

        .hero-btns {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* Categories Section */
        .categories {
            padding: 80px 0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .category-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: transform 0.3s ease;
        }

        .category-card:hover {
            transform: translateY(-10px);
        }

        .category-img {
            height: 180px;
            overflow: hidden;
            position: relative;
        }

        .category-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover .category-img img {
            transform: scale(1.1);
        }

        .category-info {
            padding: 20px;
        }

        .category-info h3 {
            color: var(--primary-dark);
        }

        /* Products Section */
        .products {
            background-color: #f9f9f9;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .product-card:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .product-img {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--secondary);
            color: var(--dark);
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .product-price .original-price {
            color: var(--gray);
            text-decoration: line-through;
            margin-right: 10px;
            font-size: 1rem;
            font-weight: normal;
        }

        .product-rating {
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .product-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .product-btn:hover {
            background-color: var(--primary-dark);
        }

        /* Stats Section */
        .stats {
            background-color: var(--primary);
            color: var(--white);
            padding: 60px 0;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Testimonials Section */
        .testimonials {
            background-color: var(--white);
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            background-color: var(--light);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            color: var(--dark);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .testimonial-author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
        }

        .testimonial-author-info h4 {
            margin-bottom: 5px;
        }

        .testimonial-author-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Newsletter Section */
        .newsletter {
            background-color: var(--primary-light);
            padding: 60px 0;
            text-align: center;
        }

        .newsletter h2 {
            color: var(--white);
        }

        .newsletter p {
            color: rgba(255,255,255,0.9);
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .newsletter-form {
            max-width: 500px;
            margin: 0 auto;
            display: flex;
        }

        .newsletter-input {
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
            font-size: 1rem;
        }

        .newsletter-btn {
            padding: 12px 20px;
            background-color: var(--primary-dark);
            color: var(--white);
            border: none;
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-btn:hover {
            background-color: var(--primary);
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 80px 0 20px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 20px;
            display: block;
        }

        .footer-about p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }

        .social-links a:hover {
            background-color: var(--primary);
        }

        .footer-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--white);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--secondary);
        }

        .contact-info p {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: rgba(255,255,255,0.7);
        }

        .contact-info i {
            margin-right: 10px;
            color: var(--secondary);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .header-container {
                padding: 15px;
            }
            
            nav ul li {
                margin-left: 15px;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-wrap: wrap;
            }
            
            nav {
                order: 1;
                width: 100%;
                margin-top: 20px;
                display: none;
            }
            
            nav.active {
                display: block;
                animation: fadeIn 0.3s ease;
            }
            
            nav ul {
                flex-direction: column;
            }
            
            nav ul li {
                margin: 8px 0;
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
                order: 1;
            }
            
            .hero {
                height: auto;
                padding: 120px 0;
            }
            
            .hero-content {
                text-align: center;
            }
            
            .hero-btns {
                justify-content: center;
            }
            
            .newsletter-form {
                flex-direction: column;
                align-items: center;
            }
            
            .newsletter-input {
                width: 100%;
                margin-bottom: 15px;
                border-radius: var(--border-radius);
            }
            
            .newsletter-btn {
                border-radius: var(--border-radius);
                width: 100%;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 2rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .category-grid {
                grid-template-columns: 1fr;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .testimonial-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

        
    </nav>

</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container container">
              <a href="#" class="logo">
                <img src="logo.png" alt="AgroKart logo - leaf and shopping cart icon">
                <h1>AgroKart</h1>
            </a>
            
            <nav id="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.html">Products</a></li>
                    <li><a href="Categories.html">Categories</a></li>
                    <li><a href="About.html">About</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </nav>
            
           <div class="header-actions">
    <?php if ($loggedIn): ?>
        <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
        <a href="logout.php" class="btn btn-outline">Logout</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-primary">Login</a>
        <a href="register.php" class="btn btn-outline">Register</a>
    <?php endif; ?>

     <div class="cart-icon">
        <a href="cart.php">
            <img src="https://th.bing.com/th/id/OIP.hpcR_7rosjM4hrJrJV7s5gHaHa?w=209&h=209&c=7&r=0&o=7&pid=1.7&rm=3" 
                 alt="Shopping cart icon" width="70" height="70">
            
        </a>
    </div>

    <button class="mobile-menu-btn" id="mobile-menu-toggle">☰</button>
</div>

<button class="mobile-menu-btn" id="mobile-menu-toggle">☰</button>

            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Fresh Agricultural Products Direct From Farmers</h1>
                <p>Discover the best quality fruits, vegetables, grains, and farming tools through our trusted marketplace platform.</p>
                <div class="hero-btns">
                    <a href="#products" class="btn btn-primary">Shop Now</a>
                    <a href="become_seller.php" class="btn btn-outline">Become a Seller</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="categories bg-white">
        <div class="container">
            <h2 class="section-title text-center">Our Categories</h2>
            <div class="category-grid">
                <!-- Category 1 -->
                <div class="category-card">
                    <div class="category-img">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSc9REbaVvwr8gocslJihSQB1sDJVdWWnQLsQ&s" alt="Fresh organic vegetables arranged in baskets">
                    </div>
                    <div class="category-info">
                        <h3>Fresh Produce</h3>
                        <p>Farm-fresh fruits and vegetables from local growers</p>
                        <a href="freshproducts.html"class="btn btn-primary">Browse</a>
                    </div>
                </div>
                
                <!-- Category 2 -->
                <div class="category-card">
                    <div class="category-img">
                        <img src="https://th.bing.com/th/id/OIP.sYuSh022NP0UIDKQTDqhqQHaEK?w=333&h=187&c=7&r=0&o=5&pid=1.7" alt="Various farming tools and equipment">
                    </div>
                    <div class="category-info">
                        <h3>Farming Tools</h3>
                        <p>High-quality tools for all your farming needs</p>
                        <a href="farmingtools.html" class="btn btn-primary">Browse</a>
                    </div>
                </div>
                
                <!-- Category 3 -->
                <div class="category-card">
                    <div class="category-img">
                        <img src="https://thumbs.dreamstime.com/b/growing-green-plant-seedlings-industrial-bedding-agricultural-nursery-greenhouse-plantation-farm-garden-background-commercial-128571463.jpg" alt="Assorted seeds and seedlings">
                    </div>
                    <div class="category-info">
                        <h3>Seeds & Saplings</h3>
                        <p>Wide variety of seeds and young plants</p>
                        <a href="seeds&saplings.html" class="btn btn-primary">Browse</a>
                    </div>
                </div>
                
                <!-- Category 4 -->
                <div class="category-card">
                    <div class="category-img">
                        <img src="https://agriplanting.com/wp-content/uploads/2025/05/Advantages-and-Disadvantages-of-Organic-Fertilizers-in-Agriculture.jpg" alt="Organic fertilizers and pesticides">
                    </div>
                    <div class="category-info">
                        <h3>Fertilizers</h3>
                        <p>Organic and chemical solutions for crops</p>
                        <a href="fertilizers.html" class="btn btn-primary">Browse</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title text-center">Featured Products</h2>
            <div class="product-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://i0.wp.com/blog.bigbasket.com/wp-content/uploads/2018/03/organic-apples-3.jpg?resize=309%2C206&ssl=1" alt="Organic red apples">
                        <span class="product-badge">Best Seller</span>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">Organic Apples (1kg)</h3>
                        <div class="product-price">
                            <span class="original-price">₹200</span> ₹150
                        </div>
                        <div class="product-rating">★★★★★ (128)</div>
                       <form action="cart_add.php" method="POST">
<input type="hidden" name="product_name" value="Organic Apples">
<input type="hidden" name="price" value="200">
<button class="product-btn" type="submit">Add to Cart</button>
</form>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://5.imimg.com/data5/SELLER/Default/2024/5/416725546/QC/KA/CD/73021207/vishwakarma-tractor-spry-pump.jpeg" alt="Agriculture spray pump">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">Agricultural Spray Pump</h3>
                        <div class="product-price">
                            ₹2,499
                        </div>
                        <div class="product-rating">★★★★☆ (56)</div>
                     <form action="cart_add.php" method="POST">
<input type="hidden" name="product_name" value="Agricultural Spray Pump">
<input type="hidden" name="price" value="2499">
<button class="product-btn" type="submit">Add to Cart</button>
</form>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSr2scf7oNYWbIuvihAfzvVQgVvXv5vyAFo5g&s" alt="Hybrid tomato seeds">
                        <span class="product-badge">Limited Stock</span>
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">Hybrid Tomato Seeds</h3>
                        <div class="product-price">
                            <span class="original-price">₹300</span> ₹249
                        </div>
                        <div class="product-rating">★★★★★ (92)</div>
                         <form action="cart_add.php" method="POST">
<input type="hidden" name="product_name" value="Hybrid Tomato Seeds">
<input type="hidden" name="price" value="300">
<button class="product-btn" type="submit">Add to Cart</button>
</form>
                    </div>
                </div>
                
                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-img">
                        <img src="https://thegreenplanetsolutions.com/blog/wp-content/uploads/2025/10/istockphoto-1334243680-612x612-1.jpg" alt="Organic compost fertilizer">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">Organic Compost (5kg)</h3>
                        <div class="product-price">
                            ₹350
                        </div>
                        <div class="product-rating">★★★★☆ (41)</div>
                       <form action="cart_add.php" method="POST">
<input type="hidden" name="product_name" value="Organic Compost">
<input type="hidden" name="price" value="350">
<button class="product-btn" type="submit">Add to Cart</button>
</form>
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 40px;">
                <a href="Allproducts.html" class="btn btn-primary">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-container">
                <!-- Stat 1 -->
                <div class="stat-item">
                    <div class="stat-number">10,000+</div>
                    <div class="stat-label">Products Available</div>
                </div>
                
                <!-- Stat 2 -->
                <div class="stat-item">
                    <div class="stat-number">5,000+</div>
                    <div class="stat-label">Happy Farmers</div>
                </div>
                
                <!-- Stat 3 -->
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Cities Served</div>
                </div>
                
                <!-- Stat 4 -->
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title text-center">What Our Farmers Say</h2>
            <div class="testimonial-grid">
                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <p class="testimonial-text">"AgroKart has revolutionized how I sell my produce. The platform is easy to use and connects me directly with buyers at fair prices."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-img">
                            <img src="https://images.pexels.com/photos/18620460/pexels-photo-18620460.jpeg" alt="Rajesh Kumar, Farmer from Punjab">
                        </div>
                        <div class="testimonial-author-info">
                            <h4>Rajesh Kumar</h4>
                            <p>Farmer, Punjab</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <p class="testimonial-text">"As a small-scale farmer, finding quality seeds was always a challenge. AgroKart provides authentic products with transparent pricing."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-img">
                            <img src="https://images.pexels.com/photos/20238486/pexels-photo-20238486.jpeg" alt="Priya Sharma, Organic Farmer from Maharashtra">
                        </div>
                        <div class="testimonial-author-info">
                            <h4>Priya Sharma</h4>
                            <p>Organic Farmer, Maharashtra</p>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <p class="testimonial-text">"The farming equipment I purchased through AgroKart arrived quickly and in perfect condition. Their customer support is excellent."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-img">
                            <img src="https://images.pexels.com/photos/5933419/pexels-photo-5933419.jpeg" alt="Amit Patel, Agripreneur from Gujarat">
                        </div>
                        <div class="testimonial-author-info">
                            <h4>Amit Patel</h4>
                            <p>Agripreneur, Gujarat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get updates on new products, farming tips, and exclusive offers directly to your inbox.</p>
            <form class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                <button type="submit" class="newsletter-btn">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <!-- Footer Column 1 -->
                <div class="footer-about">
                    <a href="#" class="footer-logo">AgroKart</a>
                    <p>India's premier agriculture marketplace connecting farmers with consumers nationwide.</p>
                    <div class="social-links">
                        <a href="#"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTZG3zmyGNDsydHmTFvMxKz9z9yaQDnsF7KB0ZDYr2Sqw&s" alt="Facebook icon"></a>
                        <a href="#"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTlMFJv9yo-2GQMxYrv8ct7IIw9oM7eJcHPnA&s" alt="Twitter icon"></a>
                        <a href="#"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5MR-AMUT679hzGroF4L9K9mJcbEo9DGKYgg&s" alt="Instagram icon"></a>
                        <a href="#"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQLQJNICSa5WPefWw0eKSEfNcmAhqmIuGtUn8UbTFFxuQ&s" alt="YouTube icon"></a>
                    </div>
                </div>
                
                <!-- Footer Column 2 -->
                <div class="footer-links">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="product.html">Products</a></li>
                        <li><a href="Categories.html">Categories</a></li>
                        <li><a href="About.html">About Us</a></li>
                        <li><a href="FAQ.php">FAQ</a></li>
                    </ul>
                </div>
                
                <!-- Footer Column 3 -->
                <div class="footer-links">
                    <h3 class="footer-title">Customer Service</h3>
                    <ul>
                        <li><a href="#">My Account</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Return Policy</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <!-- Footer Column 4 -->
                <div class="contact-info">
                    <h3 class="footer-title">Contact Us</h3>
                    <p><i>📱</i> +91 9133949123</p>
                    <p><i>📧</i> kumarthalla308@gmail.com</p>
                    <p><i>🏢</i> AgroKart Headquarters, warangal, India</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 AgroKart. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
            const nav = document.getElementById('main-nav');
            nav.classList.toggle('active');
        });

        // Product Card Hover Effect Handler
        document.querySelectorAll('.product-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Form Submission Handler
        document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input').value;
            alert(Thank you for subscribing with ${email}! You'll hear from us soon.);
            this.reset();
        });

        // Add to Cart Button Handler
        document.querySelectorAll('.product-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const product = this.closest('.product-card').querySelector('.product-title').textContent;
                alert(${product} has been added to your cart!);
                
                // Update cart count
                const cartCount = document.querySelector('.cart-count');
                cartCount.textContent = parseInt(cartCount.textContent) + 1;
            });
        });

        // Smooth Scrolling for Anchor Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    const nav = document.getElementById('main-nav');
                    if(nav.classList.contains('active')) {
                        nav.classList.remove('active');
                    }
                }
            });
        });
   
const mobileBtn = document.getElementById('mobile-menu-toggle');
const nav = document.getElementById('main-nav');

mobileBtn.addEventListener('click', () => {
    nav.classList.toggle('active');
});
</script>

</body>
</html>