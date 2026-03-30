<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweets Shop - Fresh Baked Goods</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="index.php" class="logo">
                    <span class="logo-icon">🍰</span>
                    <span class="logo-text">Sweets Shop</span>
                </a>
                
                <nav class="nav">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="#" class="nav-link" data-cat="">All</a>
                    <a href="#" class="nav-link" data-cat="Cakes">Cakes</a>
                    <a href="#" class="nav-link" data-cat="Cookies">Cookies</a>
                    <a href="#" class="nav-link" data-cat="Pastries">Pastries</a>
                    <a href="#" class="nav-link" data-cat="Cupcakes">Cupcakes</a>
                </nav>
                
                <div class="header-actions">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Search sweets...">
                        <span class="search-icon">🔍</span>
                    </div>
                    <button class="cart-btn" onclick="openCart()">
                        🛒 <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="main">
        <div class="container">