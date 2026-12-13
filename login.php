<?php
require_once __DIR__ . '/includes/init.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'Login | ' . APP_NAME;
$activePage = 'login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $errors[] = 'Username and password are required.';
    } else {
        $stmt = $mysqli->prepare("SELECT id, full_name, role, password_hash FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['full_name'],
                'role' => $user['role'],
            ];
            redirect_with_message('dashboard.php', 'Welcome back, ' . $user['full_name'] . '!');
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section>
    <h1 class="section-heading">Staff Login</h1>
    <p>Admins can approve, update, and delete appointments using the dashboard.</p>
</section>

<?php if ($errors): ?>
    <div class="flash error">
        <?= implode('<br>', array_map('sanitize', $errors)); ?>
    </div>
<?php endif; ?>

<form method="POST">
    <div>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="<?= sanitize($_POST['username'] ?? ''); ?>">
    </div>
    <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="submit-button-container">
        <button type="submit" class="btn btn-primary">Login</button>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>



