<?php
require_once '../../config/config.php';

$auth = new Auth();
$auth->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicationId = $_POST['application_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $comment = trim($_POST['review_comment'] ?? '');
    
    if (!$applicationId || !$action) {
        header('Location: ../index.php?error=参数错误');
        exit;
    }
    
    $application = new Application();
    $app = $application->getApplicationById($applicationId);
    
    if (!$app) {
        header('Location: ../index.php?error=申请不存在');
        exit;
    }
    
    if ($app['status'] !== 'pending') {
        header('Location: ../review.php?id=' . $applicationId . '&error=该申请已被审核');
        exit;
    }
    
    if ($action === 'approve') {
        $application->approveApplication($applicationId, $_SESSION['user_id'], $comment);
        
        $pdfGenerator = new PDFGenerator();
        $pdfResult = $pdfGenerator->generatePDF($applicationId);
        
        if ($pdfResult['success']) {
            $emailSender = new EmailSender();
            $emailResult = $emailSender->sendApprovalEmail($applicationId, $pdfResult['filepath']);
            
            if ($emailResult['success']) {
                header('Location: ../index.php?success=申请已批准，PDF已生成并发送邮件通知');
            } else {
                header('Location: ../index.php?success=申请已批准，PDF已生成，但邮件发送失败');
            }
        } else {
            header('Location: ../index.php?success=申请已批准，但PDF生成失败: ' . urlencode($pdfResult['message']));
        }
    } elseif ($action === 'reject') {
        $application->rejectApplication($applicationId, $_SESSION['user_id'], $comment);
        
        $emailSender = new EmailSender();
        $emailResult = $emailSender->sendRejectionEmail($applicationId, $comment);
        
        if ($emailResult['success']) {
            header('Location: ../index.php?success=申请已拒绝，邮件通知已发送');
        } else {
            header('Location: ../index.php?success=申请已拒绝，但邮件发送失败');
        }
    } else {
        header('Location: ../index.php?error=无效的操作');
    }
} else {
    header('Location: ../index.php');
}
?>
