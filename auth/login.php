<?php
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';

if (isLoggedIn()) {
    redirect('/GraceStore/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin') {
                redirect('/GraceStore/admin/');
            } else {
                redirect('/GraceStore/');
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>

<div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="font-display text-3xl font-bold text-dark-900">Welcome Back</h1>
            <p class="text-dark-500 mt-2 text-sm">Sign in to your GraceStore account</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Email Address</label>
                    <input type="email" name="email" required value="<?= sanitize($_POST['email'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-400 transition"
                        placeholder="you@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-400 transition"
                        placeholder="Enter your password">
                </div>

                <button type="submit" class="w-full bg-dark-900 hover:bg-dark-800 text-white font-medium py-3 rounded-lg transition text-sm tracking-wide">
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-dark-500">
                    Don't have an account?
                    <a href="/GraceStore/auth/register.php" class="text-brand-600 hover:text-brand-700 font-medium">Create one</a>
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-dark-400 mt-6">
            Admin? Use: admin@gracestore.com / admin123
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
