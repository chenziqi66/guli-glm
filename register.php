<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>注册账户</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form action="actions/register.php" method="POST">
                <div class="form-group">
                    <label for="username">用户名 *</label>
                    <input type="text" id="username" name="username" required placeholder="请输入用户名">
                </div>
                
                <div class="form-group">
                    <label for="email">邮箱 *</label>
                    <input type="email" id="email" name="email" required placeholder="请输入邮箱地址">
                </div>
                
                <div class="form-group">
                    <label for="password">密码 *</label>
                    <input type="password" id="password" name="password" required placeholder="请输入密码（至少6位）">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">确认密码 *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="请再次输入密码">
                </div>
                
                <div class="form-group">
                    <label for="full_name">姓名 *</label>
                    <input type="text" id="full_name" name="full_name" required placeholder="请输入真实姓名">
                </div>
                
                <div class="form-group">
                    <label for="phone">电话</label>
                    <input type="tel" id="phone" name="phone" placeholder="请输入联系电话">
                </div>
                
                <div class="form-group">
                    <label for="department">部门</label>
                    <input type="text" id="department" name="department" placeholder="请输入所属部门">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">注册</button>
            </form>
            
            <div class="auth-links">
                <p>已有账户？ <a href="login.php">立即登录</a></p>
            </div>
        </div>
    </div>
</body>
</html>
