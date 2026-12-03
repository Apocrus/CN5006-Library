<?php
/**
 * authenticates existing users and initializes session state
 */
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Auth.php';

if (Auth::isLoggedIn() === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $error = 'Please enter both your email and password.';
    } else {
        $db = new Database();
        $conn = $db->getConnection();
        $userModel = new User($conn);

        $loggedInUser = $userModel->login($email, $password);

        if ($loggedInUser) {
            Auth::loginUser($loggedInUser);
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login - ΙΝΣΕΡΤ ΛΑΙΜΠΡΑΡΙ ΧΙΑΡ';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>



<form id="loginForm" method="POST" action="login.php" novalidate>

<?php if ($error !== ''): ?>
    <p class="error-msg server-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit" class="button">Log in</button>
</form>

<div class="Footer-login">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
</div>