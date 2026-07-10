<?php
$pageTitle = 'Order Confirmation';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$orderId = $_GET['order_id'] ?? null;
$showOrders = $_GET['my_orders'] ?? null;

if ($showOrders) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
    ?>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <h1 class="font-display text-3xl font-bold text-dark-900 mb-8">My Orders</h1>

        <?php if (empty($orders)): ?>
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <h3 class="text-lg font-medium text-dark-700 mb-2">No orders yet</h3>
                <a href="/GraceStore/products.php" class="text-brand-600 text-sm font-medium hover:text-brand-700">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($orders as $order): ?>
                    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                            <div>
                                <p class="text-sm font-semibold text-dark-800">Order #<?= $order['id'] ?></p>
                                <p class="text-xs text-dark-400 mt-0.5"><?= date('M d, Y \a\t g:i A', strtotime($order['created_at'])) ?></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'shipped' => 'bg-purple-100 text-purple-700',
                                        'delivered' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700'
                                    ];
                                    echo $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                ">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                                <span class="font-bold text-dark-900"><?= formatPrice($order['total']) ?></span>
                            </div>
                        </div>
                        <div class="text-xs text-dark-500 flex flex-wrap gap-4">
                            <span>Payment: <?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?></span>
                            <span>Address: <?= sanitize($order['shipping_address']) ?></span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <?php
                            $items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $items->execute([$order['id']]);
                            $orderItems = $items->fetchAll();
                            ?>
                            <div class="flex flex-wrap gap-3">
                                <?php foreach ($orderItems as $oi): ?>
                                    <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-2">
                                        <img src="<?= $oi['image'] ?>" class="w-8 h-8 rounded object-cover">
                                        <div>
                                            <p class="text-xs font-medium text-dark-800"><?= $oi['name'] ?></p>
                                            <p class="text-xs text-dark-400">x<?= $oi['quantity'] ?> &middot; <?= formatPrice($oi['price']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if (!$orderId) {
    redirect('/GraceStore/');
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('/GraceStore/');
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="font-display text-3xl font-bold text-dark-900 mb-3">Order Confirmed!</h1>
    <p class="text-dark-500 mb-2">Thank you for shopping with GraceStore.</p>
    <p class="text-sm text-dark-400">Order #<strong class="text-dark-700"><?= $order['id'] ?></strong> &middot; <?= date('M d, Y', strtotime($order['created_at'])) ?></p>

    <div class="bg-white rounded-xl border border-gray-100 p-6 mt-8 text-left shadow-sm">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-dark-400 text-xs mb-1">Shipping Address</p>
                <p class="font-medium text-dark-800"><?= sanitize($order['shipping_address']) ?></p>
            </div>
            <div>
                <p class="text-dark-400 text-xs mb-1">Payment Method</p>
                <p class="font-medium text-dark-800"><?= ucfirst(str_replace('_', ' ', $order['payment_method'])) ?></p>
            </div>
            <div>
                <p class="text-dark-400 text-xs mb-1">Status</p>
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                    <?= ucfirst($order['status']) ?>
                </span>
            </div>
            <div>
                <p class="text-dark-400 text-xs mb-1">Total</p>
                <p class="font-bold text-dark-900 text-lg"><?= formatPrice($order['total']) ?></p>
            </div>
        </div>

        <?php
        $items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $items->execute([$order['id']]);
        $orderItems = $items->fetchAll();
        ?>
        <div class="border-t border-gray-100 mt-6 pt-6">
            <p class="text-sm font-medium text-dark-700 mb-3">Items Ordered</p>
            <div class="space-y-3">
                <?php foreach ($orderItems as $oi): ?>
                    <div class="flex items-center gap-4">
                        <img src="<?= $oi['image'] ?>" class="w-14 h-16 rounded-lg object-cover">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-dark-800"><?= $oi['name'] ?></p>
                            <p class="text-xs text-dark-400">Qty: <?= $oi['quantity'] ?> &middot; <?= formatPrice($oi['price']) ?> each</p>
                        </div>
                        <span class="text-sm font-bold text-dark-900"><?= formatPrice($oi['price'] * $oi['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="flex justify-center gap-4 mt-8">
        <a href="/GraceStore/order_success.php?my_orders=1" class="bg-dark-900 hover:bg-dark-800 text-white text-sm font-medium px-6 py-3 rounded-lg transition">
            View My Orders
        </a>
        <a href="/GraceStore/products.php" class="border border-gray-200 hover:bg-gray-50 text-dark-700 text-sm font-medium px-6 py-3 rounded-lg transition">
            Continue Shopping
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
