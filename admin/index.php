<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$recentOrders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
$lowStock = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.stock < 10 ORDER BY p.stock ASC LIMIT 5")->fetchAll();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-2xl font-bold text-dark-900">Dashboard</h1>
            <p class="text-dark-500 text-sm mt-1">Welcome back, <?= sanitize($_SESSION['user_name']) ?></p>
        </div>
        <a href="/GraceStore/admin/product_form.php" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Product
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-dark-500 font-medium">Total Revenue</p>
                    <p class="text-2xl font-bold text-dark-900 mt-1"><?= formatPrice($totalRevenue) ?></p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-dark-500 font-medium">Total Orders</p>
                    <p class="text-2xl font-bold text-dark-900 mt-1"><?= $totalOrders ?></p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-dark-500 font-medium">Products</p>
                    <p class="text-2xl font-bold text-dark-900 mt-1"><?= $totalProducts ?></p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-dark-500 font-medium">Users</p>
                    <p class="text-2xl font-bold text-dark-900 mt-1"><?= $totalUsers ?></p>
                </div>
                <div class="w-10 h-10 bg-brand-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Alert -->
    <?php if ($pendingOrders > 0): ?>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl px-5 py-4 mb-8 flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <p class="text-sm text-yellow-700">You have <strong><?= $pendingOrders ?></strong> pending order<?= $pendingOrders !== 1 ? 's' : '' ?> awaiting processing.</p>
            <a href="/GraceStore/admin/orders.php" class="text-sm font-medium text-yellow-700 underline ml-auto">View Orders</a>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-dark-800 text-sm">Recent Orders</h2>
                <a href="/GraceStore/admin/orders.php" class="text-brand-600 text-xs font-medium hover:text-brand-700">View All</a>
            </div>
            <div class="divide-y divide-gray-50">
                <?php if (empty($recentOrders)): ?>
                    <p class="px-6 py-8 text-sm text-dark-400 text-center">No orders yet.</p>
                <?php else: ?>
                    <?php foreach ($recentOrders as $o): ?>
                        <div class="px-6 py-3.5 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-dark-800">#<?= $o['id'] ?> &middot; <?= sanitize($o['user_name']) ?></p>
                                <p class="text-xs text-dark-400 mt-0.5"><?= date('M d, g:i A', strtotime($o['created_at'])) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-dark-900"><?= formatPrice($o['total']) ?></p>
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    <?php
                                    $sc = ['pending'=>'bg-yellow-100 text-yellow-700','processing'=>'bg-blue-100 text-blue-700','shipped'=>'bg-purple-100 text-purple-700','delivered'=>'bg-green-100 text-green-700','cancelled'=>'bg-red-100 text-red-700'];
                                    echo $sc[$o['status']] ?? '';
                                    ?>
                                "><?= ucfirst($o['status']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-semibold text-dark-800 text-sm">Low Stock Products</h2>
                <a href="/GraceStore/admin/products.php" class="text-brand-600 text-xs font-medium hover:text-brand-700">Manage</a>
            </div>
            <div class="divide-y divide-gray-50">
                <?php if (empty($lowStock)): ?>
                    <p class="px-6 py-8 text-sm text-dark-400 text-center">All products are well stocked.</p>
                <?php else: ?>
                    <?php foreach ($lowStock as $ls): ?>
                        <div class="px-6 py-3.5 flex items-center gap-3">
                            <img src="<?= $ls['image'] ?>" class="w-10 h-12 rounded-lg object-cover">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-dark-800 truncate"><?= $ls['name'] ?></p>
                                <p class="text-xs text-dark-400"><?= $ls['category_name'] ?></p>
                            </div>
                            <span class="text-xs font-bold <?= $ls['stock'] == 0 ? 'text-red-600' : 'text-yellow-600' ?>">
                                <?= $ls['stock'] == 0 ? 'Out of Stock' : $ls['stock'] . ' left' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        <a href="/GraceStore/admin/users.php" class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center group">
            <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-brand-100 transition">
                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-sm font-medium text-dark-800">Manage Users</p>
        </a>
        <a href="/GraceStore/admin/products.php" class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center group">
            <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-100 transition">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <p class="text-sm font-medium text-dark-800">Manage Products</p>
        </a>
        <a href="/GraceStore/admin/orders.php" class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center group">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-100 transition">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="text-sm font-medium text-dark-800">View Orders</p>
        </a>
        <a href="/GraceStore/" class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition text-center group">
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-green-100 transition">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </div>
            <p class="text-sm font-medium text-dark-800">View Store</p>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
