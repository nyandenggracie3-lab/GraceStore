<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$categories = getAllCategories($pdo);
$featured = getFeaturedProducts($pdo, 8);

$newArrivals = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 4")->fetchAll();
$saleProducts = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.sale_price IS NOT NULL ORDER BY p.created_at DESC LIMIT 4")->fetchAll();
?>

<!-- Hero Section -->
<section class="relative h-[85vh] min-h-[600px] flex items-center hero-gradient overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&q=80" alt="Fashion" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-dark-900/90 to-dark-900/40"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="max-w-xl">
            <p class="text-brand-400 text-sm font-medium tracking-[0.25em] uppercase mb-4 animate-fade-in">New Collection 2025</p>
            <h1 class="font-display text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6">
                Redefine Your<br><span class="text-brand-400">Style</span>
            </h1>
            <p class="text-gray-300 text-lg mb-8 leading-relaxed">Discover curated fashion pieces that blend timeless elegance with contemporary design. Elevate your wardrobe today.</p>
            <div class="flex flex-wrap gap-4">
                <a href="/GraceStore/products.php" class="bg-white text-dark-900 hover:bg-brand-50 font-semibold px-8 py-3.5 rounded-full text-sm transition shadow-lg hover:shadow-xl">
                    Shop Collection
                </a>
                <a href="/GraceStore/products.php?category=women" class="border-2 border-white/30 text-white hover:bg-white/10 font-semibold px-8 py-3.5 rounded-full text-sm transition">
                    Explore Women
                </a>
            </div>
        </div>
    </div>
    <!-- Decorative elements -->
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</section>

<!-- Categories -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center mb-12">
        <p class="text-brand-500 text-sm font-medium tracking-[0.2em] uppercase mb-2">Browse By</p>
        <h2 class="font-display text-3xl md:text-4xl font-bold text-dark-900">Shop Categories</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <?php foreach ($categories as $cat): ?>
            <a href="/GraceStore/products.php?category=<?= $cat['slug'] ?>" class="group relative overflow-hidden rounded-2xl aspect-[3/4]">
                <img src="<?= $cat['image'] ?>" alt="<?= $cat['name'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4">
                    <h3 class="text-white font-display text-lg font-semibold"><?= $cat['name'] ?></h3>
                    <p class="text-white/60 text-xs mt-1 group-hover:text-brand-300 transition">Shop Now &rarr;</p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products -->
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-brand-500 text-sm font-medium tracking-[0.2em] uppercase mb-2">Curated For You</p>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-dark-900">Featured Products</h2>
            </div>
            <a href="/GraceStore/products.php" class="hidden sm:inline-flex items-center text-sm font-medium text-brand-600 hover:text-brand-700 transition">
                View All
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($featured as $product): ?>
                <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    <a href="/GraceStore/product.php?slug=<?= $product['slug'] ?>" class="block relative overflow-hidden aspect-[3/4]">
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image w-full h-full object-cover">
                        <?php if ($product['sale_price']): ?>
                            <span class="sale-badge absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                            </span>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-black/0 hover:bg-black/10 transition-colors flex items-center justify-center opacity-0 hover:opacity-100">
                            <span class="bg-white text-dark-900 text-xs font-semibold px-5 py-2.5 rounded-full shadow-lg">Quick View</span>
                        </div>
                    </a>
                    <div class="p-4">
                        <p class="text-xs text-brand-500 font-medium uppercase tracking-wider"><?= $product['category_name'] ?></p>
                        <h3 class="mt-1 font-medium text-dark-800 text-sm truncate">
                            <a href="/GraceStore/product.php?slug=<?= $product['slug'] ?>" class="hover:text-brand-600 transition"><?= $product['name'] ?></a>
                        </h3>
                        <div class="mt-2 flex items-center gap-2">
                            <?php if ($product['sale_price']): ?>
                                <span class="text-brand-600 font-bold text-sm"><?= formatPrice($product['sale_price']) ?></span>
                                <span class="text-dark-400 text-xs line-through"><?= formatPrice($product['price']) ?></span>
                            <?php else: ?>
                                <span class="text-dark-900 font-bold text-sm"><?= formatPrice($product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10 sm:hidden">
            <a href="/GraceStore/products.php" class="inline-flex items-center bg-dark-900 text-white text-sm font-medium px-8 py-3 rounded-full hover:bg-dark-800 transition">
                View All Products
            </a>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="relative rounded-3xl overflow-hidden h-80 flex items-center">
        <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1400&q=80" alt="Sale" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-900/90 to-brand-700/60"></div>
        <div class="relative px-8 md:px-16 max-w-lg">
            <p class="text-brand-200 text-sm font-medium tracking-[0.2em] uppercase mb-3">Limited Time Offer</p>
            <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-4">Summer Sale<br>Up to <span class="text-brand-300">40% Off</span></h2>
            <p class="text-white/80 text-sm mb-6">Refresh your wardrobe with our hottest deals. Don't miss out on premium pieces at unbeatable prices.</p>
            <a href="/GraceStore/products.php" class="inline-flex bg-white text-brand-700 font-semibold px-8 py-3 rounded-full text-sm hover:bg-brand-50 transition shadow-lg">
                Shop the Sale
            </a>
        </div>
    </div>
</section>

<!-- Sale Products -->
<?php if ($saleProducts): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="text-center mb-12">
        <p class="text-red-500 text-sm font-medium tracking-[0.2em] uppercase mb-2">Don't Miss Out</p>
        <h2 class="font-display text-3xl md:text-4xl font-bold text-dark-900">On Sale Now</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($saleProducts as $product): ?>
            <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                <a href="/GraceStore/product.php?slug=<?= $product['slug'] ?>" class="block relative overflow-hidden aspect-[3/4]">
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image w-full h-full object-cover">
                    <span class="sale-badge absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                        -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                    </span>
                </a>
                <div class="p-4">
                    <p class="text-xs text-brand-500 font-medium uppercase tracking-wider"><?= $product['category_name'] ?></p>
                    <h3 class="mt-1 font-medium text-dark-800 text-sm truncate">
                        <a href="/GraceStore/product.php?slug=<?= $product['slug'] ?>" class="hover:text-brand-600 transition"><?= $product['name'] ?></a>
                    </h3>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="text-brand-600 font-bold text-sm"><?= formatPrice($product['sale_price']) ?></span>
                        <span class="text-dark-400 text-xs line-through"><?= formatPrice($product['price']) ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Features Bar -->
<section class="border-t border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <h4 class="text-sm font-semibold text-dark-800">Free Shipping</h4>
                <p class="text-xs text-dark-500 mt-1">On orders over $100</p>
            </div>
            <div>
                <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <h4 class="text-sm font-semibold text-dark-800">Easy Returns</h4>
                <p class="text-xs text-dark-500 mt-1">30-day return policy</p>
            </div>
            <div>
                <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h4 class="text-sm font-semibold text-dark-800">Secure Payment</h4>
                <p class="text-xs text-dark-500 mt-1">100% secure checkout</p>
            </div>
            <div>
                <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h4 class="text-sm font-semibold text-dark-800">24/7 Support</h4>
                <p class="text-xs text-dark-500 mt-1">Dedicated support team</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
