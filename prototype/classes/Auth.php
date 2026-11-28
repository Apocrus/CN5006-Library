<?php
/**
 * handles PHP session lifecycle and RBAC route guards
 */
class Auth {
    public static function startSession(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function loginUser(array $user){
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['role_id'] = (int)$user['role_id'];
    }

    public static function isLoggedIn():bool {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    public static function logout($redirectPath = 'index.php') {
        self::startSession();
        $_SESSION = [];
        session_destroy();
        header("Location: $redirectPath");
        exit();
    }

    public static function requireLogin($loginPath = 'login.php') {
        if (!self::isLoggedIn()) {
            header("Location: $loginPath");
            exit();
        }
    }

    public static function requireRole(int $allowedRoleId, $basePath = '') {
        self::requireLogin($basePath . 'login.php');
        if ((int)$_SESSION['role_id'] !== $allowedRoleId) {
            header("Location: " . $basePath . "forbidden.php");
            exit();
        }
    }
}