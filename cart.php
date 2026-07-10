<?php
$pageTitle = 'Shopping Cart';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        $cartId = (int)$_POST['cart_id'];
        $qty = max(1, (int)$_POST['quantity']);
        $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?")->execute([$qty, $cartId, $userId]);
    }
    if (isset($_POST['remove'])) {
        $cartId = (int)$_POST['cart_id'];
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([$cartId, $userId]);
    }
    redirect('/GraceStore/cart.php');
}

$stmt = $pdo->prepare("SELECT c.*, p.name, p.slug, p.price, p.sale_price, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;
foreach ($cartItems as $item) {
    $price = $item['sale_price'] ?? $item['price'];
    $subtotal += $price * $item['quantity'];
}
$shipping = $subtotal >= 100 ? 0 : 9.99;
$total = $subtotal + $shipping;
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-display text-3xl font-bold text-dark-900 mb-8">Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-20">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <h3 class="text-xl font-medium text-dark-700 mb-2">Your cart is empty</h3>
            <p class="text-dark-500 text-sm mb-6">Looks like you haven't added any items yet.</p>
            <a href="/GraceStore/products.php" class="inline-flex bg-dark-900 text-white text-sm font-medium px-8 py-3 rounded-full hover:bg-dark-800 transition">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php foreach ($cartItems as $item): ?>
                    <div class="bg-white rounded-xl border border-gray-100 p-4 sm:p-6 flex gap-4 sm:gap-6 shadow-sm">
                        <a href="/GraceStore/product.php?slug=<?= $item['slug'] ?>" class="flex-shrink-0 w-24 h-28 rounded-lg overflow-hidden bg-gray-50">
                            <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover">
                        </a>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <h3 class="font-medium text-dark-800 text-sm">
                                        <a href="/GraceStore/product.php?slug=<?= $item['slug'] ?>" class="hover:text-brand-600 transition"><?= $item['name'] ?></a>
                                    </h3>
                                    <p class="text-xs text-dark-400 mt-0.5">Qty: <?= $item['quantity'] ?> in stock</p>
                                </div>
                                <span class="font-bold text-dark-900 text-sm whitespace-nowrap">
                                    <?= formatPrice(($item['sale_price'] ?? $item['price']) * $item['quantity']) ?>
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <?php if ($item['sale_price']): ?>
                                    <span class="text-brand-600 text-xs font-semibold"><?= formatPrice($item['sale_price']) ?></span>
                                    <span class="text-dark-400 text-xs line-through"><?= formatPrice($item['price']) ?></span>
                                <?php else: ?>
                                    <span class="text-dark-500 text-xs"><?= formatPrice($item['price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <form method="POST" class="flex items-center border border-gray-200 rounded-lg">
                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                    <button type="submit" name="update" class="px-2 py-1.5 hover:bg-gray-50 transition">
                                        <input type="hidden" name="quantity" value="<?= max(1, $item['quantity'] - 1) ?>">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                    </button>
                                    <span class="px-3 text-sm font-medium"><?= $item['quantity'] ?></span>
                                    <button type="submit" name="update" class="px-2 py-1.5 hover:bg-gray-50 transition">
                                        <input type="hidden" name="quantity" value="<?= $item['quantity'] + 1 ?>">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                    <button type="submit" name="remove" class="text-dark-400 hover:text-red-500 transition text-xs flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm sticky top-24">
                    <h2 class="font-display text-lg font-bold text-dark-900 mb-6">Order Summary</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-dark-500">Subtotal (<?= array_sum(array_column($cartItems, 'quantity')) ?> items)</span>
                            <span class="font-medium text-dark-800"><?= formatPrice($subtotal) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-dark-500">Shipping</span>
                            <span class="font-medium text-dark-800"><?= $shipping == 0 ? '<span class="text-green-600">Free</span>' : formatPrice($shipping) ?></span>
                        </div>
                        <?php if ($subtotal < 100): ?>
                            <div class="bg-brand-50 rounded-lg p-3 text-xs text-brand-700">
                                Add <strong><?= formatPrice(100 - $subtotal) ?></strong> more for free shipping!
                            </div>
                        <?php endif; ?>
                        <div class="border-t border-gray-100 pt-3 flex justify-between">
                            <span class="font-semibold text-dark-900">Total</span>
                            <span class="font-bold text-dark-900 text-lg"><?= formatPrice($total) ?></span>
                        </div>
                    </div>
                    <a href="/GraceStore/checkout.php" class="block w-full bg-dark-900 hover:bg-dark-800 text-white font-semibold py-3.5 rounded-lg transition text-sm text-center mt-6 tracking-wide">
                        Proceed to Checkout
                    </a>
                    <a href="/GraceStore/products.php" class="block text-center text-sm text-brand-600 hover:text-brand-700 font-medium mt-4 transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
