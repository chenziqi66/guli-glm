<?php
require_once '../config/config.php';

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    
    if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
        header('Location: ../register.php?error=请填写所有必填字段');
        exit;
    }
    
    if ($password !== $confirmPassword) {
        header('Location: ../register.php?error=两次输入的密码不一致');
        exit;
    }
    
    if (strlen($password) < 6) {
        header('Location: ../register.php?error=密码长度至少为6位');
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ../register.php?error=请输入有效的邮箱地址');
        exit;
    }
    
    $result = $auth->register($username, $email, $password, $fullName, $phone, $department);
    
    if ($result['success']) {
        header('Location: ../login.php?success=注册成功，请登录');
    } else {
        header('Location: ../register.php?error=' . urlencode($result['message']));
    }
} else {
    header('Location: ../register.php');
}
?>
