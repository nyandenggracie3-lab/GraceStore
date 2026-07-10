<?php
require_once __DIR__ . '/functions.php';
$cartCount = getCartCount($pdo);
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'GraceStore' ?> | Premium Fashion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': { 50:'#fdf2f8', 100:'#fce7f3', 200:'#fbcfe8', 300:'#f9a8d4', 400:'#f472b6', 500:'#ec4899', 600:'#db2777', 700:'#be185d', 800:'#9d174d', 900:'#831843' },
                        'dark': { 50:'#f8f9fa', 100:'#e9ecef', 200:'#dee2e6', 300:'#ced4da', 400:'#adb5bd', 500:'#6c757d', 600:'#495057', 700:'#343a40', 800:'#212529', 900:'#111215' }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/GraceStore/assets/css/custom.css">
</head>
<body class="bg-white text-dark-800 font-body min-h-screen flex flex-col">

<!-- Top Bar -->
<div class="bg-dark-900 text-white text-center text-xs py-2 tracking-widest uppercase">
    Free shipping on orders over $100 | Use code <span class="font-bold text-brand-400">GRACE20</span> for 20% off
</div>

<!-- Navbar -->
<nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="/GraceStore/" class="flex items-center space-x-2">
                <span class="font-display text-2xl font-bold tracking-tight text-dark-900">GRACE</span>
                <span class="font-display text-2xl font-light tracking-tight text-brand-600">STORE</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/GraceStore/" class="text-sm font-medium hover:text-brand-600 transition <?= $currentPage === 'index' ? 'text-brand-600' : 'text-dark-600' ?>">Home</a>
                <a href="/GraceStore/products.php" class="text-sm font-medium hover:text-brand-600 transition <?= $currentPage === 'products' ? 'text-brand-600' : 'text-dark-600' ?>">Shop</a>
                <a href="/GraceStore/products.php?category=women" class="text-sm font-medium hover:text-brand-600 transition text-dark-600">Women</a>
                <a href="/GraceStore/products.php?category=men" class="text-sm font-medium hover:text-brand-600 transition text-dark-600">Men</a>
                <a href="/GraceStore/products.php?category=accessories" class="text-sm font-medium hover:text-brand-600 transition text-dark-600">Accessories</a>
            </div>

            <!-- Right Icons -->
            <div class="flex items-center space-x-5">
                <!-- Search -->
                <form action="/GraceStore/products.php" method="GET" class="hidden sm:block">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Search..." value="<?= sanitize($_GET['search'] ?? '') ?>" class="w-36 lg:w-48 text-xs border border-gray-200 rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-400 transition">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Account -->
                <?php if (isLoggedIn()): ?>
                    <div class="relative group">
                        <a href="/GraceStore/account.php" class="text-dark-600 hover:text-brand-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-400">Signed in as</p>
                                <p class="text-sm font-medium text-dark-800 truncate"><?= sanitize($_SESSION['user_name']) ?></p>
                            </div>
                            <a href="/GraceStore/account.php" class="block px-4 py-2 text-sm text-dark-600 hover:bg-gray-50 hover:text-brand-600">My Account</a>
                            <a href="/GraceStore/order_success.php?my_orders=1" class="block px-4 py-2 text-sm text-dark-600 hover:bg-gray-50 hover:text-brand-600">My Orders</a>
                            <?php if (isAdmin()): ?>
                                <a href="/GraceStore/admin/" class="block px-4 py-2 text-sm text-dark-600 hover:bg-gray-50 hover:text-brand-600">Admin Dashboard</a>
                            <?php endif; ?>
                            <div class="border-t border-gray-100 mt-1">
                                <a href="/GraceStore/auth/logout.php" class="block px-4 py-2 text-sm text-red-500 hover:bg-red-50">Logout</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/GraceStore/auth/login.php" class="text-dark-600 hover:text-brand-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </a>
                <?php endif; ?>

                <!-- Cart -->
                <a href="/GraceStore/cart.php" class="relative text-dark-600 hover:text-brand-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-brand-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-dark-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 bg-white">
        <div class="px-4 py-3 space-y-2">
            <a href="/GraceStore/" class="block py-2 text-sm font-medium text-dark-600 hover:text-brand-600">Home</a>
            <a href="/GraceStore/products.php" class="block py-2 text-sm font-medium text-dark-600 hover:text-brand-600">Shop</a>
            <a href="/GraceStore/products.php?category=women" class="block py-2 text-sm font-medium text-dark-600 hover:text-brand-600">Women</a>
            <a href="/GraceStore/products.php?category=men" class="block py-2 text-sm font-medium text-dark-600 hover:text-brand-600">Men</a>
            <a href="/GraceStore/products.php?category=accessories" class="block py-2 text-sm font-medium text-dark-600 hover:text-brand-600">Accessories</a>
            <form action="/GraceStore/products.php" method="GET" class="pt-2">
                <input type="text" name="search" placeholder="Search..." class="w-full text-sm border border-gray-200 rounded-full px-4 py-2">
            </form>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if ($msg = flash('success')): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm text-center" id="flashMsg">
    <?= $msg ?>
</div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm text-center" id="flashMsg">
    <?= $msg ?>
</div>
<?php endif; ?>

<main class="flex-1">
