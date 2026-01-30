<?php
require_once 'products.php';

// Set PHPSSID cookie if not already set (for XSS cookie theft demonstration)
if (!isset($_COOKIE['PHPSSID'])) {
    // Generate a random session ID
    $randomSessionId = bin2hex(random_bytes(16)); // 32 character hex string
    // Set cookie for 7 days, accessible via JavaScript (no HttpOnly flag for XSS demo)
    setcookie('PHPSSID', $randomSessionId, time() + (7 * 24 * 60 * 60), '/', '', false, false);
    $_COOKIE['PHPSSID'] = $randomSessionId; // Make it available immediately
}

$query = isset($_GET['q']) ? $_GET['q'] : '';

$filteredProducts = [];

if ($query === '') {
    $filteredProducts = $products;
} else {
    // Very simple search (no protection)
    foreach ($products as $product) {
        if (stripos($product['name'], $query) !== false || stripos($product['description'], $query) !== false) {
            $filteredProducts[] = $product;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VulnShop - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #333;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 28px;
        }
        header h1 a {
            text-decoration: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .admin-link {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: transform 0.2s;
        }
        .admin-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .search-form {
            display: flex;
            gap: 8px;
        }
        .search-form input[type="text"] {
            padding: 10px 15px;
            width: 280px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .search-form input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        .search-form button {
            padding: 10px 20px;
            cursor: pointer;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            transition: transform 0.2s;
        }
        .search-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .container {
            padding: 40px 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .page-title {
            color: #fff;
            font-size: 36px;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        .product-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .product-card .info {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .product-card h3 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #333;
        }
        .product-card p {
            margin: 0 0 15px;
            font-size: 14px;
            color: #666;
            flex: 1;
            line-height: 1.6;
        }
        .price {
            font-weight: bold;
            font-size: 24px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .product-card a.button {
            display: block;
            text-align: center;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border-radius: 6px;
            transition: transform 0.2s;
        }
        .product-card a.button:hover {
            transform: scale(1.02);
        }
        .search-info {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 16px;
            color: #333;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .search-info strong {
            color: #667eea;
        }
        footer {
            margin-top: 50px;
            padding: 25px 30px;
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(0, 0, 0, 0.2);
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            color: #666;
        }
    </style>
</head>
<body>
<header>
    <h1><a href="index.php">VulnShop</a></h1>
    <div class="header-right">
        <a href="admin.php" class="admin-link">🔐 Admin Panel</a>
        <form class="search-form" method="GET" action="index.php">
            <input type="text" name="q" placeholder="Search products..." value="<?php
                // INTENTIONALLY VULNERABLE: reflected XSS
                // No htmlspecialchars or validation
                echo isset($_GET['q']) ? $_GET['q'] : '';
            ?>">
            <button type="submit">🔍 Search</button>
        </form>
    </div>
</header>

<div class="container">
    <h2 class="page-title">🛍️ Our Products</h2>

    <?php if ($query !== ''): ?>
        <div class="search-info">
            <!-- INTENTIONALLY VULNERABLE: reflected XSS -->
            You searched for: <strong><?php echo $query; ?></strong>
            <!-- Students can inject: <script>alert('XSS')</script> -->
        </div>
    <?php endif; ?>

    <div class="products">
        <?php if (empty($filteredProducts)): ?>
            <div class="empty-state">
                <p style="font-size: 18px;">No products found. Try a different search term.</p>
            </div>
        <?php else: ?>
            <?php foreach ($filteredProducts as $product): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image']; ?>" alt="Product image">
                    <div class="info">
                        <h3><?php echo $product['name']; ?></h3>
                        <p><?php echo $product['description']; ?></p>
                        <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                    </div>
                    <a class="button" href="product.php?id=<?php echo $product['id']; ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer>
    Intentionally vulnerable e-commerce demo for XSS training.
</footer>
</body>
</html>

