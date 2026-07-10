<?php
$pageTitle = 'Manage Orders';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $orderId = (int)$_POST['order_id'];
        $status = sanitize($_POST['new_status']);
        if (in_array($status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $orderId]);
            flash('success', "Order #$orderId updated to " . ucfirst($status) . ".");
        }
        redirect('/GraceStore/admin/orders.php');
    }
}

$statusFilter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];
if ($statusFilter) {
    $where .= " AND o.status = ?";
    $params[] = $statusFilter;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id $where ORDER BY o.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$statusColors = [
    'pending' => 'bg-yellow-100 text-yellow-700',
    'processing' => 'bg-blue-100 text-blue-700',
    'shipped' => 'bg-purple-100 text-purple-700',
    'delivered' => 'bg-green-100 text-green-700',
    'cancelled' => 'bg-red-100 text-red-700'
];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="font-display text-2xl font-bold text-dark-900">Manage Orders</h1>
        <p class="text-dark-500 text-sm mt-1"><?= $total ?> order<?= $total !== 1 ? 's' : '' ?></p>
    </div>

    <!-- Status Filters -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="/GraceStore/admin/orders.php" class="px-4 py-2 rounded-full text-xs font-medium transition <?= !$statusFilter ? 'bg-dark-900 text-white' : 'bg-gray-100 text-dark-600 hover:bg-gray-200' ?>">
            All
        </a>
        <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s): ?>
            <a href="/GraceStore/admin/orders.php?status=<?= $s ?>" class="px-4 py-2 rounded-full text-xs font-medium transition <?= $statusFilter === $s ? 'bg-dark-900 text-white' : 'bg-gray-100 text-dark-600 hover:bg-gray-200' ?>">
                <?= ucfirst($s) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($orders)): ?>
        <div class="text-center py-16 bg-white rounded-xl border border-gray-100 shadow-sm">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <h3 class="text-lg font-medium text-dark-700">No orders found</h3>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $o): ?>
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-4 border-b border-gray-50">
                        <div class="flex items-center gap-4">
                            <div>
                                <p class="font-semibold text-dark-800">Order #<?= $o['id'] ?></p>
                                <p class="text-xs text-dark-400"><?= date('M d, Y \a\t g:i A', strtotime($o['created_at'])) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <form method="POST" class="flex items-center gap-2">
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="new_status" class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-brand-300 <?= $statusColors[$o['status']] ?? '' ?>">
                                    <?php foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_status" class="text-xs bg-dark-900 text-white px-3 py-1.5 rounded-lg hover:bg-dark-800 transition">Update</button>
                            </form>
                            <span class="font-bold text-dark-900"><?= formatPrice($o['total']) ?></span>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50/50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-dark-400 text-xs mb-0.5">Customer</p>
                                <p class="font-medium text-dark-800"><?= sanitize($o['user_name']) ?></p>
                                <p class="text-xs text-dark-400"><?= sanitize($o['user_email']) ?></p>
                            </div>
                            <div>
                                <p class="text-dark-400 text-xs mb-0.5">Shipping Address</p>
                                <p class="text-dark-700"><?= sanitize($o['shipping_address']) ?></p>
                            </div>
                            <div>
                                <p class="text-dark-400 text-xs mb-0.5">Payment</p>
                                <p class="text-dark-700 capitalize"><?= str_replace('_', ' ', $o['payment_method']) ?></p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-dark-400 text-xs mb-2">Items</p>
                            <?php
                            $items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $items->execute([$o['id']]);
                            $oItems = $items->fetchAll();
                            ?>
                            <div class="flex flex-wrap gap-3">
                                <?php foreach ($oItems as $oi): ?>
                                    <div class="flex items-center gap-2 bg-white rounded-lg px-3 py-2 border border-gray-100">
                                        <img src="<?= $oi['image'] ?>" class="w-8 h-8 rounded object-cover">
                                        <div>
                                            <p class="text-xs font-medium text-dark-800"><?= sanitize($oi['name']) ?></p>
                                            <p class="text-xs text-dark-400">x<?= $oi['quantity'] ?> &middot; <?= formatPrice($oi['price']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="flex justify-center gap-1 mt-8">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="px-3 py-1.5 rounded-lg text-xs font-medium transition <?= $i === $page ? 'bg-dark-900 text-white' : 'text-dark-600 hover:bg-gray-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
