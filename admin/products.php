<?php
$pageTitle = 'Manage Products';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $delId = (int)$_POST['product_id'];
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$delId]);
        flash('success', 'Product deleted successfully.');
        redirect('/GraceStore/admin/products.php');
    }
}

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];

if ($search) {
    $where .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $where .= " AND c.slug = ?";
    $params[] = $category;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id = c.id $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = getAllCategories($pdo);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-2xl font-bold text-dark-900">Manage Products</h1>
            <p class="text-dark-500 text-sm mt-1"><?= $total ?> product<?= $total !== 1 ? 's' : '' ?></p>
        </div>
        <a href="/GraceStore/admin/product_form.php" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Product
        </a>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap gap-3 mb-6">
        <form method="GET" class="flex gap-3 flex-1 max-w-xl">
            <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Search products..."
                class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
            <select name="category" class="px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['slug'] ?>" <?= $category === $cat['slug'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-dark-900 hover:bg-dark-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">Filter</button>
        </form>
        <?php if ($search || $category): ?>
            <a href="/GraceStore/admin/products.php" class="text-dark-500 text-sm font-medium px-3 py-2.5 hover:text-dark-700">Clear</a>
        <?php endif; ?>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50">
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Product</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Category</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Price</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Stock</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Featured</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($products as $p): ?>
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="<?= $p['image'] ?>" class="w-10 h-12 rounded-lg object-cover flex-shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-medium text-dark-800 truncate max-w-[200px]"><?= sanitize($p['name']) ?></p>
                                        <p class="text-xs text-dark-400">ID: <?= $p['id'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-gray-100 text-dark-600 rounded-full text-xs font-medium"><?= $p['category_name'] ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($p['sale_price']): ?>
                                    <span class="text-brand-600 font-bold text-sm"><?= formatPrice($p['sale_price']) ?></span>
                                    <span class="text-dark-400 text-xs line-through block"><?= formatPrice($p['price']) ?></span>
                                <?php else: ?>
                                    <span class="font-medium text-dark-800 text-sm"><?= formatPrice($p['price']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-sm <?= $p['stock'] <= 5 ? 'text-red-600' : 'text-dark-800' ?>">
                                    <?= $p['stock'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($p['featured']): ?>
                                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <?php else: ?>
                                    <span class="text-dark-300 text-xs">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="/GraceStore/admin/product_form.php?id=<?= $p['id'] ?>" class="text-dark-400 hover:text-brand-600 transition p-1.5 rounded-lg hover:bg-brand-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" onsubmit="return confirm('Delete this product?')">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <button type="submit" name="delete" class="text-dark-400 hover:text-red-600 transition p-1.5 rounded-lg hover:bg-red-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-gray-100 flex justify-center gap-1">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="px-3 py-1.5 rounded-lg text-xs font-medium transition <?= $i === $page ? 'bg-dark-900 text-white' : 'text-dark-600 hover:bg-gray-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
