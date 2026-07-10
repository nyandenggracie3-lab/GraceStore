<?php
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $delId = (int)$_POST['user_id'];
        if ($delId !== $_SESSION['user_id']) {
            $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$delId]);
            flash('success', 'User deleted successfully.');
        } else {
            flash('error', 'You cannot delete your own account.');
        }
        redirect('/GraceStore/admin/users.php');
    }
}

$search = $_GET['search'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = "";
$params = [];
if ($search) {
    $where = "WHERE name LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $where");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = max(1, ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT * FROM users $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-2xl font-bold text-dark-900">Manage Users</h1>
            <p class="text-dark-500 text-sm mt-1"><?= $total ?> total user<?= $total !== 1 ? 's' : '' ?></p>
        </div>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Search by name or email..."
                class="flex-1 max-w-md px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition">
            <button type="submit" class="bg-dark-900 hover:bg-dark-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">Search</button>
            <?php if ($search): ?>
                <a href="/GraceStore/admin/users.php" class="text-dark-500 text-sm font-medium px-3 py-2.5 hover:text-dark-700">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50">
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">User</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Role</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Joined</th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-dark-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 <?= $u['role'] === 'admin' ? 'bg-brand-100' : 'bg-gray-100' ?>">
                                        <span class="font-medium text-sm <?= $u['role'] === 'admin' ? 'text-brand-600' : 'text-dark-600' ?>"><?= strtoupper(substr($u['name'], 0, 1)) ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-dark-800"><?= sanitize($u['name']) ?></p>
                                        <p class="text-xs text-dark-400"><?= sanitize($u['email']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $u['role'] === 'admin' ? 'bg-brand-100 text-brand-700' : 'bg-gray-100 text-dark-600' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-dark-500 text-xs">
                                <?= date('M d, Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="/GraceStore/admin/user_edit.php?id=<?= $u['id'] ?>" class="text-dark-400 hover:text-brand-600 transition p-1.5 rounded-lg hover:bg-brand-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                        <form method="POST" onsubmit="return confirm('Delete this user?')">
                                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                            <button type="submit" name="delete" class="text-dark-400 hover:text-red-600 transition p-1.5 rounded-lg hover:bg-red-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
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
