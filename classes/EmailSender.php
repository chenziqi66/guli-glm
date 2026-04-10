<?php
class EmailSender {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function sendEmail($to, $subject, $body, $attachmentPath = null) {
        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . SMTP_FROM_NAME . ' <' . SMTP_FROM_EMAIL . '>';
        
        $boundary = md5(time());
        
        if ($attachmentPath && file_exists($attachmentPath)) {
            $headers[1] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
            
            $message = '--' . $boundary . "\r\n";
            $message .= 'Content-Type: text/html; charset=UTF-8' . "\r\n";
            $message .= 'Content-Transfer-Encoding: 8bit' . "\r\n\r\n";
            $message .= $body . "\r\n\r\n";
            
            $attachment = chunk_split(base64_encode(file_get_contents($attachmentPath)));
            $filename = basename($attachmentPath);
            
            $message .= '--' . $boundary . "\r\n";
            $message .= 'Content-Type: application/pdf; name="' . $filename . '"' . "\r\n";
            $message .= 'Content-Transfer-Encoding: base64' . "\r\n";
            $message .= 'Content-Disposition: attachment; filename="' . $filename . '"' . "\r\n\r\n";
            $message .= $attachment . "\r\n";
            $message .= '--' . $boundary . '--';
        } else {
            $message = $body;
        }
        
        $success = mail($to, $subject, $message, implode("\r\n", $headers));
        
        return $success;
    }
    
    public function sendApprovalEmail($applicationId, $pdfPath) {
        $applicationObj = new Application();
        $application = $applicationObj->getApplicationById($applicationId);
        
        if (!$application) {
            return ['success' => false, 'message' => '申请不存在'];
        }
        
        $subject = '您的' . $application['category_name'] . '申请已获批准';
        
        $body = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
        </head>
        <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
                <h2 style="color: #2c5282;">申请批准通知</h2>
                <p>尊敬的 <strong>' . htmlspecialchars($application['full_name']) . '</strong>：</p>
                <p>恭喜您！您的<strong>' . htmlspecialchars($application['category_name']) . '</strong>申请已获批准。</p>
                <p>请查收附件中的批准通知文件。</p>
                <hr style="border: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #718096; font-size: 14px;">
                    此邮件由系统自动发送，请勿直接回复。<br>
                    如有疑问，请联系管理员。
                </p>
            </div>
        </body>
        </html>';
        
        $result = $this->sendEmail($application['email'], $subject, $body, $pdfPath);
        
        $this->logEmail($applicationId, $application['email'], $subject, $result ? 'success' : 'failed');
        
        return [
            'success' => $result,
            'message' => $result ? '邮件发送成功' : '邮件发送失败'
        ];
    }
    
    public function sendRejectionEmail($applicationId, $comment = '') {
        $applicationObj = new Application();
        $application = $applicationObj->getApplicationById($applicationId);
        
        if (!$application) {
            return ['success' => false, 'message' => '申请不存在'];
        }
        
        $subject = '您的' . $application['category_name'] . '申请审核结果通知';
        
        $body = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
        </head>
        <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
            <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
                <h2 style="color: #c53030;">申请审核结果通知</h2>
                <p>尊敬的 <strong>' . htmlspecialchars($application['full_name']) . '</strong>：</p>
                <p>很抱歉，您的<strong>' . htmlspecialchars($application['category_name']) . '</strong>申请未能通过审核。</p>';
        
        if ($comment) {
            $body .= '<div style="background-color: #f7fafc; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <p style="margin: 0;"><strong>审核意见：</strong></p>
                <p style="margin: 10px 0 0 0;">' . nl2br(htmlspecialchars($comment)) . '</p>
            </div>';
        }
        
        $body .= '<p>如有疑问，请联系管理员了解详情。</p>
                <hr style="border: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="color: #718096; font-size: 14px;">
                    此邮件由系统自动发送，请勿直接回复。
                </p>
            </div>
        </body>
        </html>';
        
        $result = $this->sendEmail($application['email'], $subject, $body);
        
        $this->logEmail($applicationId, $application['email'], $subject, $result ? 'success' : 'failed');
        
        return [
            'success' => $result,
            'message' => $result ? '邮件发送成功' : '邮件发送失败'
        ];
    }
    
    private function logEmail($applicationId, $recipientEmail, $subject, $status, $errorMessage = null) {
        $this->db->insert('email_logs', [
            'application_id' => $applicationId,
            'recipient_email' => $recipientEmail,
            'subject' => $subject,
            'status' => $status,
            'error_message' => $errorMessage
        ]);
    }
}
?>
