<?php
require_once '../config/config.php';

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        header('Location: ../login.php?error=请填写所有必填字段');
        exit;
    }
    
    $result = $auth->login($username, $password);
    
    if ($result['success']) {
        if ($auth->isAdmin()) {
            header('Location: ../admin/index.php');
        } else {
            header('Location: ../index.php');
        }
    } else {
        header('Location: ../login.php?error=' . urlencode($result['message']));
    }
} else {
    header('Location: ../login.php');
}
?>
