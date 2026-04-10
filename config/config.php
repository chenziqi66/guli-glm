<?php
define('SITE_NAME', '激励管理系统');
define('SITE_URL', 'http://localhost:8080');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('PDF_OUTPUT_DIR', __DIR__ . '/../pdfs/');

define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@example.com');
define('SMTP_PASS', 'your_email_password');
define('SMTP_FROM_EMAIL', 'noreply@example.com');
define('SMTP_FROM_NAME', '激励管理系统');

date_default_timezone_set('Asia/Shanghai');

session_start();

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/database.php';

if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!file_exists(PDF_OUTPUT_DIR)) {
    mkdir(PDF_OUTPUT_DIR, 0755, true);
}
?>
