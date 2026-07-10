<?php
$pageTitle = 'Shop';
require_once __DIR__ . '/includes/header.php';

$categories = getAllCategories($pdo);
$categoryFilter = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];

if ($categoryFilter) {
    $where .= " AND c.slug = ?";
    $params[] = $categoryFilter;
}

if ($search) {
    $where .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id = c.id $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="font-display text-3xl md:text-4xl font-bold text-dark-900">
            <?php if ($search): ?>
                Search results for "<?= sanitize($search) ?>"
            <?php elseif ($categoryFilter): ?>
                <?= ucfirst(sanitize($categoryFilter)) ?>
            <?php else: ?>
                All Products
            <?php endif; ?>
        </h1>
        <p class="text-dark-500 mt-2 text-sm"><?= $total ?> product<?= $total !== 1 ? 's' : '' ?> found</p>
    </div>

    <!-- Filters Bar -->
    <div class="flex flex-wrap items-center gap-3 mb-8 pb-6 border-b border-gray-100">
        <a href="/GraceStore/products.php" class="px-4 py-2 rounded-full text-xs font-medium transition <?= !$categoryFilter ? 'bg-dark-900 text-white' : 'bg-gray-100 text-dark-600 hover:bg-gray-200' ?>">
            All
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="/GraceStore/products.php?category=<?= $cat['slug'] ?>" class="px-4 py-2 rounded-full text-xs font-medium transition <?= $categoryFilter === $cat['slug'] ? 'bg-dark-900 text-white' : 'bg-gray-100 text-dark-600 hover:bg-gray-200' ?>">
                <?= $cat['name'] ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center py-20">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <h3 class="text-lg font-medium text-dark-700 mb-2">No products found</h3>
            <p class="text-dark-500 text-sm">Try adjusting your search or filter criteria.</p>
            <a href="/GraceStore/products.php" class="inline-block mt-4 text-brand-600 text-sm font-medium hover:text-brand-700">Clear filters</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($products as $product): ?>
                <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    <a href="/GraceStore/product.php?slug=<?= $product['slug'] ?>" class="block relative overflow-hidden aspect-[3/4]">
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-image w-full h-full object-cover">
                        <?php if ($product['sale_price']): ?>
                            <span class="sale-badge absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                            </span>
                        <?php endif; ?>
                        <?php if ($product['stock'] <= 0): ?>
                            <span class="absolute top-3 right-3 bg-dark-800 text-white text-xs font-bold px-2.5 py-1 rounded-full">Sold Out</span>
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

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="flex justify-center items-center gap-2 mt-12">
                <?php if ($page > 1): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="px-4 py-2 rounded-lg border border-gray-200 text-sm hover:bg-gray-50 transition">Prev</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition <?= $i === $page ? 'bg-dark-900 text-white' : 'border border-gray-200 hover:bg-gray-50' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="px-4 py-2 rounded-lg border border-gray-200 text-sm hover:bg-gray-50 transition">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
