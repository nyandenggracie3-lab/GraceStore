<?php
$pageTitle = 'Add Product';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$categories = getAllCategories($pdo);
$editing = isset($_GET['id']);
$product = null;

if ($editing) {
    $pageTitle = 'Edit Product';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $product = $stmt->fetch();
    if (!$product) {
        flash('error', 'Product not found.');
        redirect('/GraceStore/admin/products.php');
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $categoryId = (int)$_POST['category_id'];
    $stock = (int)$_POST['stock'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $imageUrl = sanitize($_POST['image_url']);

    if (empty($name) || $price <= 0 || $categoryId <= 0) {
        $error = 'Please fill in all required fields correctly.';
    } else {
        $slug = generateSlug($name);

        if ($editing) {
            $slug = $product['slug'];
            if (!empty($_FILES['image']['name'])) {
                $imageUrl = uploadImage($_FILES['image']);
            }
            $imageUrl = $imageUrl ?: $product['image'];

            $pdo->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, sale_price = ?, image = ?, stock = ?, featured = ? WHERE id = ?")
                ->execute([$categoryId, $name, $description, $price, $salePrice, $imageUrl, $stock, $featured, $product['id']]);
            flash('success', 'Product updated successfully.');
        } else {
            if (!empty($_FILES['image']['name'])) {
                $imageUrl = uploadImage($_FILES['image']);
            }
            if (empty($imageUrl)) {
                $error = 'Please provide an image URL or upload an image.';
            } else {
                $slug = generateSlug($name) . '-' . time();
                $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, sale_price, image, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
                    ->execute([$categoryId, $name, $slug, $description, $price, $salePrice, $imageUrl, $stock, $featured]);
                flash('success', 'Product added successfully.');
                redirect('/GraceStore/admin/products.php');
            }
        }
    }
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="/GraceStore/admin/products.php" class="text-brand-600 text-sm font-medium hover:text-brand-700 flex items-center gap-1 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Products
        </a>
        <h1 class="font-display text-2xl font-bold text-dark-900"><?= $editing ? 'Edit Product' : 'Add New Product' ?></h1>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($editing && $product['image']): ?>
            <div class="mb-6">
                <p class="text-xs text-dark-500 mb-2">Current Image</p>
                <img src="<?= $product['image'] ?>" class="w-32 h-40 rounded-lg object-cover border border-gray-200">
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-dark-700 mb-1">Product Name *</label>
                    <input type="text" name="name" required value="<?= sanitize($product['name'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                        placeholder="e.g. Floral Summer Dress">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Category *</label>
                    <select name="category_id" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
                        <option value="">Select category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Stock *</label>
                    <input type="number" name="stock" required min="0" value="<?= $product['stock'] ?? 0 ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Price ($) *</label>
                    <input type="number" name="price" required step="0.01" min="0.01" value="<?= $product['price'] ?? '' ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                        placeholder="89.99">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Sale Price ($)</label>
                    <input type="number" name="sale_price" step="0.01" min="0" value="<?= $product['sale_price'] ?? '' ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                        placeholder="Optional">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-dark-700 mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition resize-none"
                        placeholder="Describe the product..."><?= sanitize($product['description'] ?? '') ?></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-dark-700 mb-1">Image URL</label>
                    <input type="url" name="image_url" value="<?= sanitize($product['image'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                        placeholder="https://images.unsplash.com/...">
                    <p class="text-xs text-dark-400 mt-1">Paste an image URL (Unsplash, etc.) or upload below</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-dark-700 mb-1">Upload Image</label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full text-sm text-dark-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 transition">
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="featured" value="1" <?= ($product['featured'] ?? 0) ? 'checked' : '' ?> class="w-4 h-4 text-brand-600 rounded focus:ring-brand-500">
                        <span class="text-sm font-medium text-dark-700">Featured product (shown on homepage)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-dark-900 hover:bg-dark-800 text-white font-medium px-8 py-3 rounded-lg transition text-sm tracking-wide">
                    <?= $editing ? 'Update Product' : 'Add Product' ?>
                </button>
                <a href="/GraceStore/admin/products.php" class="text-dark-500 hover:text-dark-700 text-sm font-medium px-4 py-3">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
