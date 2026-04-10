<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$applicationId = $_GET['id'] ?? null;

if (!$applicationId) {
    header('Location: my-applications.php');
    exit;
}

$application = new Application();
$app = $application->getApplicationById($applicationId);

if (!$app) {
    header('Location: my-applications.php');
    exit;
}

if (!$auth->isAdmin() && $app['user_id'] != $_SESSION['user_id']) {
    header('Location: my-applications.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>申请详情 - <?php echo SITE_NAME; ?></title>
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
        
        <div class="card">
            <h2>申请详情</h2>
            
            <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <p><strong>申请ID：</strong>#<?php echo $app['id']; ?></p>
                <p><strong>激励类别：</strong><?php echo htmlspecialchars($app['category_name']); ?></p>
                <p><strong>申请人：</strong><?php echo htmlspecialchars($app['full_name']); ?></p>
                <p><strong>部门：</strong><?php echo htmlspecialchars($app['department'] ?? '-'); ?></p>
                <p><strong>提交时间：</strong><?php echo $app['submitted_at']; ?></p>
                <p><strong>状态：</strong>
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
                </p>
                <?php if ($app['reviewed_at']): ?>
                    <p><strong>审核时间：</strong><?php echo $app['reviewed_at']; ?></p>
                <?php endif; ?>
                <?php if ($app['review_comment']): ?>
                    <p><strong>审核意见：</strong><?php echo nl2br(htmlspecialchars($app['review_comment'])); ?></p>
                <?php endif; ?>
            </div>
            
            <h3 style="margin-bottom: 15px;">申请内容</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>字段</th>
                        <th>内容</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($app['data'] as $field): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($field['field_label']); ?></td>
                            <td>
                                <?php if ($field['field_type'] === 'file' && $field['file_path']): ?>
                                    <a href="uploads/<?php echo htmlspecialchars($field['file_path']); ?>" target="_blank" class="btn btn-secondary">
                                        查看文件
                                    </a>
                                <?php else: ?>
                                    <?php echo nl2br(htmlspecialchars($field['field_value'])); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 20px;">
                <a href="my-applications.php" class="btn btn-secondary">返回列表</a>
            </div>
        </div>
    </div>
</body>
</html>
