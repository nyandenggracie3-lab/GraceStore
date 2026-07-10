<?php
$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.sale_price, p.image, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    redirect('/GraceStore/cart.php');
}

$subtotal = 0;
foreach ($cartItems as $item) {
    $price = $item['sale_price'] ?? $item['price'];
    $subtotal += $price * $item['quantity'];
}
$shipping = $subtotal >= 100 ? 0 : 9.99;
$total = $subtotal + $shipping;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $zip = sanitize($_POST['zip']);
    $country = sanitize($_POST['country']);
    $payment = sanitize($_POST['payment_method']);

    if (empty($address) || empty($city) || empty($zip) || empty($country)) {
        $error = 'Please fill in all shipping details.';
    } else {
        $fullAddress = "$address, $city, $zip, $country";

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status, shipping_address, payment_method) VALUES (?, ?, 'pending', ?, ?)");
            $stmt->execute([$userId, $total, $fullAddress, $payment]);
            $orderId = $pdo->lastInsertId();

            foreach ($cartItems as $item) {
                $price = $item['sale_price'] ?? $item['price'];
                $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)")->execute([$orderId, $item['product_id'], $item['quantity'], $price]);
                $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
            }

            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$userId]);
            $pdo->commit();

            flash('success', 'Order placed successfully! Thank you for shopping with GraceStore.');
            redirect("/GraceStore/order_success.php?order_id=$orderId");
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-display text-3xl font-bold text-dark-900 mb-8">Checkout</h1>

    <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" class="space-y-6">
                <!-- Shipping Info -->
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <h2 class="font-display text-lg font-bold text-dark-900 mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 bg-dark-900 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                        Shipping Details
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-dark-700 mb-1">Street Address</label>
                            <input type="text" name="address" required value="<?= sanitize($_POST['address'] ?? '') ?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                                placeholder="123 Fashion Ave">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 mb-1">City</label>
                            <input type="text" name="city" required value="<?= sanitize($_POST['city'] ?? '') ?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                                placeholder="New York">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 mb-1">ZIP / Postal Code</label>
                            <input type="text" name="zip" required value="<?= sanitize($_POST['zip'] ?? '') ?>"
                                class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                                placeholder="10001">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark-700 mb-1">Country</label>
                            <select name="country" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
                                <option value="">Select country</option>
                                <option value="US" <?= ($_POST['country'] ?? '') === 'US' ? 'selected' : '' ?>>United States</option>
                                <option value="UK" <?= ($_POST['country'] ?? '') === 'UK' ? 'selected' : '' ?>>United Kingdom</option>
                                <option value="CA" <?= ($_POST['country'] ?? '') === 'CA' ? 'selected' : '' ?>>Canada</option>
                                <option value="AU" <?= ($_POST['country'] ?? '') === 'AU' ? 'selected' : '' ?>>Australia</option>
                                <option value="FR" <?= ($_POST['country'] ?? '') === 'FR' ? 'selected' : '' ?>>France</option>
                                <option value="DE" <?= ($_POST['country'] ?? '') === 'DE' ? 'selected' : '' ?>>Germany</option>
                                <option value="NG" <?= ($_POST['country'] ?? '') === 'NG' ? 'selected' : '' ?>>Nigeria</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                    <h2 class="font-display text-lg font-bold text-dark-900 mb-6 flex items-center gap-2">
                        <span class="w-7 h-7 bg-dark-900 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                        Payment Method
                    </h2>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-brand-300 transition <?= ($_POST['payment_method'] ?? '') === 'credit_card' ? 'border-brand-500 bg-brand-50' : '' ?>">
                            <input type="radio" name="payment_method" value="credit_card" required checked class="text-brand-600 focus:ring-brand-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-8 h-8 text-dark-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <div>
                                    <span class="text-sm font-medium text-dark-800">Credit / Debit Card</span>
                                    <p class="text-xs text-dark-400">Visa, Mastercard, AMEX</p>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-brand-300 transition <?= ($_POST['payment_method'] ?? '') === 'paypal' ? 'border-brand-500 bg-brand-50' : '' ?>">
                            <input type="radio" name="payment_method" value="paypal" class="text-brand-600 focus:ring-brand-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106z"/></svg>
                                <div>
                                    <span class="text-sm font-medium text-dark-800">PayPal</span>
                                    <p class="text-xs text-dark-400">Pay securely with PayPal</p>
                                </div>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-brand-300 transition <?= ($_POST['payment_method'] ?? '') === 'bank_transfer' ? 'border-brand-500 bg-brand-50' : '' ?>">
                            <input type="radio" name="payment_method" value="bank_transfer" class="text-brand-600 focus:ring-brand-500">
                            <div class="flex items-center gap-3">
                                <svg class="w-8 h-8 text-dark-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                                <div>
                                    <span class="text-sm font-medium text-dark-800">Bank Transfer</span>
                                    <p class="text-xs text-dark-400">Direct bank payment</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-semibold py-4 rounded-lg transition text-sm tracking-wide shadow-lg shadow-brand-200">
                    Place Order &mdash; <?= formatPrice($total) ?>
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm sticky top-24">
                <h2 class="font-display text-lg font-bold text-dark-900 mb-6">Your Order</h2>
                <div class="space-y-4 max-h-64 overflow-y-auto mb-4">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="flex gap-3">
                            <div class="w-14 h-16 rounded-lg overflow-hidden bg-gray-50 flex-shrink-0">
                                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-dark-800 truncate"><?= $item['name'] ?></p>
                                <p class="text-xs text-dark-400">Qty: <?= $item['quantity'] ?></p>
                                <p class="text-sm font-semibold text-dark-900 mt-0.5"><?= formatPrice(($item['sale_price'] ?? $item['price']) * $item['quantity']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-dark-500">Subtotal</span>
                        <span class="font-medium"><?= formatPrice($subtotal) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-500">Shipping</span>
                        <span class="font-medium"><?= $shipping == 0 ? '<span class="text-green-600">Free</span>' : formatPrice($shipping) ?></span>
                    </div>
                    <div class="border-t border-gray-100 pt-2 flex justify-between">
                        <span class="font-bold text-dark-900">Total</span>
                        <span class="font-bold text-dark-900 text-lg"><?= formatPrice($total) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
