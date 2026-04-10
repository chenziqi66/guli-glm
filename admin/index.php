<?php
require_once '../config/config.php';

$auth = new Auth();
$auth->requireAdmin();

$application = new Application();
$pendingApplications = $application->getPendingApplications();
$allApplications = $application->getAllApplications();

$stats = [
    'total' => count($allApplications),
    'pending' => count($pendingApplications),
    'approved' => count($application->getApplicationsByStatus('approved')),
    'rejected' => count($application->getApplicationsByStatus('rejected'))
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理面板 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><?php echo SITE_NAME; ?> - 管理面板</h1>
            <nav>
                <a href="../index.php">返回首页</a>
                <a href="index.php">管理面板</a>
                <a href="applications.php">所有申请</a>
                <a href="../actions/logout.php">退出登录</a>
            </nav>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3><?php echo $stats['total']; ?></h3>
                <p>总申请数</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['pending']; ?></h3>
                <p>待审核</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['approved']; ?></h3>
                <p>已批准</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['rejected']; ?></h3>
                <p>已拒绝</p>
            </div>
        </div>
        
        <div class="card">
            <h2>待审核申请</h2>
            
            <?php if (empty($pendingApplications)): ?>
                <p>当前没有待审核的申请。</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>申请人</th>
                                <th>部门</th>
                                <th>激励类别</th>
                                <th>提交时间</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingApplications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo htmlspecialchars($app['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['department'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($app['category_name']); ?></td>
                                    <td><?php echo $app['submitted_at']; ?></td>
                                    <td>
                                        <a href="review.php?id=<?php echo $app['id']; ?>" class="btn btn-primary">审核</a>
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
