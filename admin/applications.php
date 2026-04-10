<?php
require_once '../config/config.php';

$auth = new Auth();
$auth->requireAdmin();

$application = new Application();
$allApplications = $application->getAllApplications();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>所有申请 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><?php echo SITE_NAME; ?> - 所有申请</h1>
            <nav>
                <a href="../index.php">返回首页</a>
                <a href="index.php">管理面板</a>
                <a href="applications.php">所有申请</a>
                <a href="../actions/logout.php">退出登录</a>
            </nav>
        </div>
        
        <div class="card">
            <h2>所有申请</h2>
            
            <?php if (empty($allApplications)): ?>
                <p>暂无申请记录。</p>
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
                                <th>状态</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allApplications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo htmlspecialchars($app['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($app['department'] ?? '-'); ?></td>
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
                                    <td>
                                        <a href="review.php?id=<?php echo $app['id']; ?>" class="btn btn-secondary">查看详情</a>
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
