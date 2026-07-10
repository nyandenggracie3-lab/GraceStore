<?php
$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';

if (isLoggedIn()) {
    redirect('/GraceStore/');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
            $stmt->execute([$name, $email, $hashed]);

            flash('success', 'Account created successfully! Please sign in.');
            redirect('/GraceStore/auth/login.php');
        }
    }
}
?>

<div class="min-h-[70vh] flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="font-display text-3xl font-bold text-dark-900">Create Account</h1>
            <p class="text-dark-500 mt-2 text-sm">Join GraceStore for exclusive fashion</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg px-4 py-3 mb-6">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Full Name</label>
                    <input type="text" name="name" required value="<?= sanitize($_POST['name'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-400 transition"
                        placeholder="Jane Doe">
                </div>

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
                        placeholder="Min 6 characters">
                </div>

                <div>
                    <label class="block text-sm font-medium text-dark-700 mb-1">Confirm Password</label>
                    <input type="password" name="confirm_password" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-300 focus:border-brand-400 transition"
                        placeholder="Repeat password">
                </div>

                <button type="submit" class="w-full bg-dark-900 hover:bg-dark-800 text-white font-medium py-3 rounded-lg transition text-sm tracking-wide">
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-dark-500">
                    Already have an account?
                    <a href="/GraceStore/auth/login.php" class="text-brand-600 hover:text-brand-700 font-medium">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
