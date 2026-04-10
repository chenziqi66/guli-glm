<?php
require_once '../config/config.php';

$auth = new Auth();
$auth->requireAdmin();

$applicationId = $_GET['id'] ?? null;

if (!$applicationId) {
    header('Location: index.php');
    exit;
}

$application = new Application();
$app = $application->getApplicationById($applicationId);

if (!$app) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>审核申请 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1><?php echo SITE_NAME; ?> - 审核申请</h1>
            <nav>
                <a href="../index.php">返回首页</a>
                <a href="index.php">管理面板</a>
                <a href="applications.php">所有申请</a>
                <a href="../actions/logout.php">退出登录</a>
            </nav>
        </div>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>申请详情</h2>
            
            <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <p><strong>申请ID：</strong>#<?php echo $app['id']; ?></p>
                <p><strong>激励类别：</strong><?php echo htmlspecialchars($app['category_name']); ?></p>
                <p><strong>申请人：</strong><?php echo htmlspecialchars($app['full_name']); ?></p>
                <p><strong>邮箱：</strong><?php echo htmlspecialchars($app['email']); ?></p>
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
                                    <a href="../uploads/<?php echo htmlspecialchars($field['file_path']); ?>" target="_blank" class="btn btn-secondary">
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
            
            <?php if ($app['status'] === 'pending'): ?>
                <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
                    <h3 style="margin-bottom: 15px;">审核操作</h3>
                    
                    <form action="actions/review-application.php" method="POST">
                        <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                        
                        <div class="form-group">
                            <label for="review_comment">审核意见（可选）</label>
                            <textarea id="review_comment" name="review_comment" placeholder="请输入审核意见..."></textarea>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="action" value="approve" class="btn btn-success">批准申请</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger">拒绝申请</button>
                            <a href="index.php" class="btn btn-secondary">取消</a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div style="margin-top: 20px;">
                    <a href="index.php" class="btn btn-secondary">返回列表</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
