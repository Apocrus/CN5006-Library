<?php

require_once __DIR__ . '/../config/Database.php';

/**
 * manages user registration and login authentication
 */
class User {

    /**
     * initializes the User model with a database connection
     * @var PDO
     */
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * validates inputs, verifies the role registration code, hashes the password, and saves the user
     * @param mixed $username
     * @param mixed $email
     * @param mixed $password
     * @param mixed $roleId
     * @param mixed $regCode
     * @return array{message: string, success: bool}
     */
    public function register($username, $email, $password, $roleId, $regCode) {

        
        $username = trim($username);
        $email = trim($email);
        $regCode = trim($regCode);
        if ($username == '' || $email == '' || $password == '' || $roleId == '' || $regCode == '') {
            return ['success' => false,'message'=> 'All fields are required'];
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) == false) {
            return ['success' => false,'message'=> 'Must enter a valid email address'];
        } elseif (strlen($password) < 8) {
            return ['success' => false,'message'=> 'Password is too short'];
        } elseif ($roleId != Database::roleMemID && $roleId != Database::roleLibID) {
            return ['success' => false,'message'=> 'Invalid user role selected.'];
        } elseif ($roleId == Database::roleMemID && $regCode !== Database::roleMemReg) {
            return ['success' => false,'message'=> 'Incorrect registration code.'];
        } elseif ($roleId == Database::roleLibID && $regCode !== Database::roleLibReg) {
            return ['success' => false,'message'=> 'Incorrect registration code.'];
        }

        $stmt = $this->conn->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([$email, $username]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Username or email already exists'];
        }

        $securePass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
        $stmt->execute([$username, $email, $securePass, $roleId]);
        return ['success'=> true,'message'=> 'Account created successfully'];
        
    }
    /**
     * verifies user credentials and returns user data on success
     * @param mixed $email
     * @param mixed $password
     */
    public function login($email, $password) {
        $stmt = $this->conn->prepare('SELECT user_id, username, password_hash, role_id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([trim($email)]);
        
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        } else {
            return false;
        }
    }
}