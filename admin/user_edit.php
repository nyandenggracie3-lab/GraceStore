<?php
$pageTitle = 'Edit User';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$userId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    flash('error', 'User not found.');
    redirect('/GraceStore/admin/users.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);

    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!in_array($role, ['admin', 'customer'])) {
        $error = 'Invalid role.';
    } else {
        $emailCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $emailCheck->execute([$email, $userId]);
        if ($emailCheck->fetch()) {
            $error = 'Email is already taken.';
        } else {
            $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?")->execute([$name, $email, $role, $userId]);
            flash('success', 'User updated successfully.');
            redirect('/GraceStore/admin/users.php');
        }
    }
}
?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="/GraceStore/admin/users.php" class="text-brand-600 text-sm font-medium hover:text-brand-700 flex items-center gap-1 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Users
        </a>
        <h1 class="font-display text-2xl font-bold text-dark-900">Edit User</h1>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 p-6 shadow-sm">
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
            <div class="w-14 h-14 bg-brand-100 rounded-full flex items-center justify-center">
                <span class="text-brand-600 font-display text-xl font-bold"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
            </div>
            <div>
                <p class="font-medium text-dark-800"><?= sanitize($user['name']) ?></p>
                <p class="text-xs text-dark-400">Member since <?= date('M d, Y', strtotime($user['created_at'])) ?></p>
            </div>
        </div>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-dark-700 mb-1">Full Name</label>
                <input type="text" name="name" required value="<?= sanitize($user['name']) ?>"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-dark-700 mb-1">Email Address</label>
                <input type="email" name="email" required value="<?= sanitize($user['email']) ?>"
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-dark-700 mb-1">Role</label>
                <select name="role" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
                    <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="bg-dark-900 hover:bg-dark-800 text-white font-medium px-6 py-3 rounded-lg transition text-sm">
                    Save Changes
                </button>
                <a href="/GraceStore/admin/users.php" class="text-dark-500 hover:text-dark-700 text-sm font-medium px-4 py-3">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
