<?php
/**
 * handles new member and librarian registration with secret code verification
 */
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Auth.php';

if (Auth::isLoggedIn() === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = $_POST['role_id'] ?? '';
    $reg_code = $_POST['reg_code'] ?? '';

    $db = new Database();
    $conn = $db->getConnection();
    $user = new User($conn);
    $result = $user->register($username, $email, $password, $role_id, $reg_code);

    if ($result['success']) {
        $success = $result['message'];
        $username = '';
        $email = '';
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Register - ΙΝΣΕΡΤ ΛΑΙΜΠΡΑΡΙ ΧΙΑΡ';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>


<div id="registerFormDiv">
    <form id="registerForm" method="POST" action="register.php" novalidate>

        <?php if ($error !== ''): ?>
            <p class="error-msg server-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <p class="success-msg"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

        </div>

        <div class="form-group">
            <label for="reg_code">Registration Code</label>
            <input type="text" id="reg_code" name="reg_code" required>
        </div>

        <div class="form-group">
            <label for="role_id">Role</label>
            <select name="role_id" id="role_id" required>
                <option value="<?= Database::roleMemID ?>">Member</option>
                <option value="<?= Database::roleLibID ?>">Librarian</option>
            </select>
        </div>

        <button type="submit" class="button">Register</button>
    </form>
</div>

<div class="Footer-register">
<?php require_once __DIR__ . '/includes/footer.php'; ?>
</div>