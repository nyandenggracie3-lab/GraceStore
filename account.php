<?php
$pageTitle = 'My Account';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $currentPass = $_POST['current_password'];
    $newPass = $_POST['new_password'];

    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $emailCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $emailCheck->execute([$email, $userId]);
        if ($emailCheck->fetch()) {
            $error = 'This email is already in use.';
        } else {
            if (!empty($newPass)) {
                if (empty($currentPass)) {
                    $error = 'Current password is required to set a new password.';
                } elseif (!password_verify($currentPass, $user['password'])) {
                    $error = 'Current password is incorrect.';
                } elseif (strlen($newPass) < 6) {
                    $error = 'New password must be at least 6 characters.';
                } else {
                    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
                    $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?")->execute([$name, $email, $hashed, $userId]);
                }
            } else {
                $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?")->execute([$name, $email, $userId]);
            }

            if (!$error) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = 'Account updated successfully!';
                $user['name'] = $name;
                $user['email'] = $email;
            }
        }
    }
}
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="font-display text-3xl font-bold text-dark-900 mb-8">My Account</h1>

    <div class="bg-white rounded-2xl border border-gray-100 p-8 shadow-sm">
        <div class="flex items-center gap-4 mb-8 pb-6 border-b border-gray-100">
            <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center">
                <span class="text-brand-600 font-display text-2xl font-bold"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
            </div>
            <div>
                <h2 class="font-display text-xl font-bold text-dark-900"><?= sanitize($user['name']) ?></h2>
                <p class="text-sm text-dark-500"><?= sanitize($user['email']) ?></p>
                <p class="text-xs text-brand-500 font-medium mt-0.5 capitalize"><?= $user['role'] ?></p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-green-50 border border-green-200 text-green-600 text-sm rounded-lg px-4 py-3 mb-6"><?= $success ?></div>
        <?php endif; ?>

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

            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-dark-700 mb-3">Change Password</h3>
                <p class="text-xs text-dark-400 mb-4">Leave blank to keep current password.</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-dark-700 mb-1">Current Password</label>
                        <input type="password" name="current_password"
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                            placeholder="Enter current password">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dark-700 mb-1">New Password</label>
                        <input type="password" name="new_password"
                            class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 transition"
                            placeholder="Min 6 characters">
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-dark-900 hover:bg-dark-800 text-white font-medium px-8 py-3 rounded-lg transition text-sm tracking-wide">
                Save Changes
            </button>
        </form>
    </div>

    <div class="mt-6">
        <a href="/GraceStore/order_success.php?my_orders=1" class="text-brand-600 hover:text-brand-700 text-sm font-medium">
            &larr; View My Orders
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
