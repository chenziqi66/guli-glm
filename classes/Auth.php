<?php
class Auth {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function register($username, $email, $password, $fullName, $phone = null, $department = null) {
        $existingUser = $this->db->fetch(
            "SELECT id FROM users WHERE username = :username OR email = :email",
            ['username' => $username, 'email' => $email]
        );
        
        if ($existingUser) {
            return ['success' => false, 'message' => '用户名或邮箱已存在'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $userId = $this->db->insert('users', [
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword,
            'full_name' => $fullName,
            'phone' => $phone,
            'department' => $department
        ]);
        
        return ['success' => true, 'user_id' => $userId];
    }
    
    public function login($username, $password) {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE username = :username OR email = :username",
            ['username' => $username]
        );
        
        if (!$user) {
            return ['success' => false, 'message' => '用户不存在'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => '密码错误'];
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['is_admin'] = $user['is_admin'];
        
        return ['success' => true, 'user' => $user];
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->db->fetch(
            "SELECT * FROM users WHERE id = :id",
            ['id' => $_SESSION['user_id']]
        );
    }
    
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . '/login.php');
            exit;
        }
    }
    
    public function requireAdmin() {
        if (!$this->isAdmin()) {
            header('Location: ' . SITE_URL . '/index.php');
            exit;
        }
    }
    
    public function getUserById($id) {
        return $this->db->fetch(
            "SELECT id, username, email, full_name, phone, department, created_at FROM users WHERE id = :id",
            ['id' => $id]
        );
    }
}
?>
