<?php
require_once __DIR__ . '/includes/header.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    echo '<div class="max-w-7xl mx-auto px-4 py-20 text-center"><h1 class="text-2xl font-bold">Product not found</h1><a href="/GraceStore/products.php" class="text-brand-600 mt-4 inline-block">Back to shop</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $product['name'];

$related = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? ORDER BY RAND() LIMIT 4");
$related->execute([$product['category_id'], $product['id']]);
$relatedProducts = $related->fetchAll();

$added = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        redirect('/GraceStore/auth/login.php');
    }
    $qty = max(1, (int)$_POST['quantity']);
    $userId = $_SESSION['user_id'];
    $productId = $product['id'];

    $check = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $check->execute([$userId, $productId]);
    $existing = $check->fetch();

    if ($existing) {
        $newQty = $existing['quantity'] + $qty;
        if ($newQty <= $product['stock']) {
            $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
        }
    } else {
        $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)")->execute([$userId, $productId, $qty]);
    }
    $added = true;
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-dark-500 mb-8">
        <a href="/GraceStore/" class="hover:text-brand-600 transition">Home</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="/GraceStore/products.php" class="hover:text-brand-600 transition">Shop</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="/GraceStore/products.php?category=<?= $product['category_slug'] ?>" class="hover:text-brand-600 transition"><?= $product['category_name'] ?></a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-dark-800"><?= $product['name'] ?></span>
    </nav>

    <?php if ($added): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-6 text-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Product added to cart! <a href="/GraceStore/cart.php" class="underline font-medium">View Cart</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Image -->
        <div class="relative">
            <div class="rounded-2xl overflow-hidden bg-gray-50 aspect-square">
                <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="w-full h-full object-cover">
            </div>
            <?php if ($product['sale_price']): ?>
                <span class="sale-badge absolute top-4 left-4 bg-red-500 text-white text-sm font-bold px-3 py-1.5 rounded-full">
                    SALE -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                </span>
            <?php endif; ?>
        </div>

        <!-- Product Details -->
        <div>
            <p class="text-brand-500 text-sm font-medium tracking-wider uppercase"><?= $product['category_name'] ?></p>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-dark-900 mt-2"><?= $product['name'] ?></h1>

            <div class="flex items-center gap-2 mt-4">
                <?php if ($product['sale_price']): ?>
                    <span class="text-brand-600 font-bold text-2xl"><?= formatPrice($product['sale_price']) ?></span>
                    <span class="text-dark-400 text-lg line-through"><?= formatPrice($product['price']) ?></span>
                    <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full">
                        Save <?= formatPrice($product['price'] - $product['sale_price']) ?>
                    </span>
                <?php else: ?>
                    <span class="text-dark-900 font-bold text-2xl"><?= formatPrice($product['price']) ?></span>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-1 mt-4">
                <?php for ($i = 0; $i < 5; $i++): ?>
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <?php endfor; ?>
                <span class="text-dark-400 text-sm ml-1">(4.0)</span>
            </div>

            <div class="mt-6 text-dark-600 text-sm leading-relaxed">
                <?= nl2br($product['description']) ?>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <span class="text-sm font-medium text-dark-700">Availability:</span>
                <?php if ($product['stock'] > 0): ?>
                    <span class="text-sm text-green-600 font-medium flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        In Stock (<?= $product['stock'] ?> available)
                    </span>
                <?php else: ?>
                    <span class="text-sm text-red-500 font-medium flex items-center gap-1">
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                        Out of Stock
                    </span>
                <?php endif; ?>
            </div>

            <!-- Add to Cart -->
            <?php if ($product['stock'] > 0): ?>
                <form method="POST" class="mt-8">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center border border-gray-200 rounded-lg">
                            <button type="button" onclick="document.getElementById('qty').value = Math.max(1, parseInt(document.getElementById('qty').value) - 1)" class="px-3 py-3 hover:bg-gray-50 transition text-dark-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            </button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="w-12 text-center text-sm font-medium border-0 focus:outline-none">
                            <button type="button" onclick="document.getElementById('qty').value = Math.min(<?= $product['stock'] ?>, parseInt(document.getElementById('qty').value) + 1)" class="px-3 py-3 hover:bg-gray-50 transition text-dark-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                        <button type="submit" name="add_to_cart" class="flex-1 bg-dark-900 hover:bg-dark-800 text-white font-semibold py-3.5 rounded-lg transition text-sm tracking-wide flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            Add to Cart
                        </button>
                    </div>
                </form>
            <?php endif; ?>

            <!-- Guarantees -->
            <div class="mt-8 grid grid-cols-2 gap-4">
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <span class="text-xs text-dark-600">Free shipping over $100</span>
                </div>
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span class="text-xs text-dark-600">30-day returns</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if ($relatedProducts): ?>
        <div class="mt-20">
            <h2 class="font-display text-2xl font-bold text-dark-900 mb-8">You May Also Like</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($relatedProducts as $rp): ?>
                    <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                        <a href="/GraceStore/product.php?slug=<?= $rp['slug'] ?>" class="block relative overflow-hidden aspect-[3/4]">
                            <img src="<?= $rp['image'] ?>" alt="<?= $rp['name'] ?>" class="product-image w-full h-full object-cover">
                            <?php if ($rp['sale_price']): ?>
                                <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                    -<?= round((1 - $rp['sale_price'] / $rp['price']) * 100) ?>%
                                </span>
                            <?php endif; ?>
                        </a>
                        <div class="p-4">
                            <p class="text-xs text-brand-500 font-medium uppercase tracking-wider"><?= $rp['category_name'] ?></p>
                            <h3 class="mt-1 font-medium text-dark-800 text-sm truncate">
                                <a href="/GraceStore/product.php?slug=<?= $rp['slug'] ?>" class="hover:text-brand-600 transition"><?= $rp['name'] ?></a>
                            </h3>
                            <div class="mt-2 flex items-center gap-2">
                                <?php if ($rp['sale_price']): ?>
                                    <span class="text-brand-600 font-bold text-sm"><?= formatPrice($rp['sale_price']) ?></span>
                                    <span class="text-dark-400 text-xs line-through"><?= formatPrice($rp['price']) ?></span>
                                <?php else: ?>
                                    <span class="text-dark-900 font-bold text-sm"><?= formatPrice($rp['price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
