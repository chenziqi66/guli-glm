<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$application = new Application();
$myApplications = $application->getUserApplications($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的申请 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><?php echo SITE_NAME; ?></h1>
            <nav>
                <a href="index.php">首页</a>
                <a href="my-applications.php">我的申请</a>
                <?php if ($auth->isAdmin()): ?>
                    <a href="admin/index.php">管理面板</a>
                <?php endif; ?>
                <a href="actions/logout.php">退出登录</a>
            </nav>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>我的申请</h2>
            
            <?php if (empty($myApplications)): ?>
                <p>您还没有提交任何申请。</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 15px;">立即申请</a>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>申请ID</th>
                                <th>激励类别</th>
                                <th>提交时间</th>
                                <th>状态</th>
                                <th>审核时间</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($myApplications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo htmlspecialchars($app['category_name']); ?></td>
                                    <td><?php echo $app['submitted_at']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php 
                                            $statusMap = [
                                                'pending' => '待审核',
                                                'approved' => '已批准',
                                                'rejected' => '已拒绝'
                                            ];
                                            echo $statusMap[$app['status']]; 
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo $app['reviewed_at'] ?? '-'; ?></td>
                                    <td>
                                        <a href="view-application.php?id=<?php echo $app['id']; ?>" class="btn btn-secondary">查看详情</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
