<?php
/**
 * handles PHP session lifecycle and RBAC route guards
 */
class Auth {
    /**
     * starts the PHP session if one is not already active
     * @return void
     */
    public static function startSession(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * saves the authenticated user's details in the session
     * @param array $user
     * @return void
     */
    public static function loginUser(array $user){
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['role_id'] = (int)$user['role_id'];
    }

    /**
     * checks whether a user is currently logged in
     * @return bool
     */
    public static function isLoggedIn():bool {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    /**
     * clears and destroys the session, then redirects to the landing page
     * @param string $redirectPath
     * @return void
     */
    public static function logout($redirectPath = 'index.php') {
        self::startSession();
        $_SESSION = [];
        session_destroy();
        header("Location: $redirectPath");
        exit();
    }

    /**
     * redirects guests to the login page
     * @param string $loginPath
     * @return void
     */
    public static function requireLogin($loginPath = 'login.php') {
        if (!self::isLoggedIn()) {
            header("Location: $loginPath");
            exit();
        }
    }

    /**
     * restricts access to a specific role and redirects mismatched users to forbidden.php
     * @param int $allowedRoleId
     * @param string $basePath
     * @return void
     */
    public static function requireRole(int $allowedRoleId, $basePath = '') {
        self::requireLogin($basePath . 'login.php');
        if ((int)$_SESSION['role_id'] !== $allowedRoleId) {
            header("Location: " . $basePath . "forbidden.php");
            exit();
        }
    }
}