# 激励管理系统

一个完整的激励管理系统，支持多种激励类别、动态申请表、管理员审核、PDF生成和邮件通知功能。

## 功能特点

- 多种激励类别，每种类别对应不同的申请表
- 用户注册和登录系统
- 动态表单生成，根据类别自动调整
- 管理员审核功能（批准/拒绝）
- 自动生成PDF批准文件
- 邮件通知用户审核结果

## 系统要求

- PHP 7.4 或更高版本
- MySQL 5.7 或更高版本
- Web服务器（Apache/Nginx）
- 启用PHP扩展：PDO、PDO_MySQL、mbstring

## 安装步骤

### 1. 数据库配置

1. 创建MySQL数据库
2. 导入数据库架构文件：
```bash
mysql -u root -p < database/schema.sql
```

### 2. 配置文件

编辑 `config/config.php` 文件，配置以下参数：

```php
define('SITE_URL', 'http://your-domain.com');

define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@example.com');
define('SMTP_PASS', 'your_email_password');
define('SMTP_FROM_EMAIL', 'noreply@example.com');
define('SMTP_FROM_NAME', '激励管理系统');
```

编辑 `config/database.php` 文件，配置数据库连接：

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'incentive_system');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 3. 目录权限

确保以下目录有写入权限：
```bash
chmod -R 755 uploads/
chmod -R 755 pdfs/
```

### 4. Web服务器配置

将项目根目录设置为Web服务器的文档根目录。

#### Apache配置示例：
```apache
<VirtualHost *:80>
    DocumentRoot "/path/to/incentive-system"
    ServerName your-domain.com
    
    <Directory "/path/to/incentive-system">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx配置示例：
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/incentive-system;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

## 默认账户

系统默认创建管理员账户：
- 用户名：`admin`
- 密码：`password`

**重要：首次登录后请立即修改密码！**

## 使用说明

### 用户端

1. **注册账户**
   - 访问 `register.php` 注册新账户
   - 填写必要信息（用户名、邮箱、密码、姓名等）

2. **登录系统**
   - 访问 `login.php` 登录系统

3. **提交申请**
   - 在首页选择激励类别
   - 填写对应的申请表
   - 上传必要的支撑材料
   - 提交申请

4. **查看申请状态**
   - 在"我的申请"页面查看所有申请
   - 点击查看详情了解审核结果

### 管理员端

1. **登录管理面板**
   - 使用管理员账户登录
   - 自动跳转到管理面板

2. **审核申请**
   - 在管理面板查看待审核申请
   - 点击"审核"查看申请详情
   - 批准或拒绝申请
   - 可添加审核意见

3. **自动处理**
   - 批准后自动生成PDF文件
   - 自动发送邮件通知用户

## 激励类别

系统预设四种激励类别：

1. **绩效奖金**
   - 绩效周期
   - 绩效评分
   - 主要业绩描述
   - 支撑材料

2. **创新奖励**
   - 创新项目名称
   - 创新内容描述
   - 实施日期
   - 效益说明
   - 支撑材料

3. **优秀员工**
   - 评选周期
   - 突出事迹
   - 团队贡献
   - 推荐信

4. **项目奖励**
   - 项目名称
   - 项目角色
   - 项目开始/结束日期
   - 项目成果
   - 支撑材料

## 文件结构

```
incentive-system/
├── config/
│   ├── config.php          # 系统配置
│   └── database.php        # 数据库连接
├── classes/
│   ├── Auth.php           # 认证类
│   ├── Category.php       # 类别管理
│   ├── Application.php    # 申请管理
│   ├── PDFGenerator.php   # PDF生成
│   └── EmailSender.php    # 邮件发送
├── admin/
│   ├── index.php          # 管理面板首页
│   ├── applications.php   # 所有申请列表
│   ├── review.php         # 审核页面
│   └── actions/
│       └── review-application.php
├── actions/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── submit-application.php
├── public/
│   └── css/
│       └── style.css
├── database/
│   └── schema.sql         # 数据库架构
├── lib/
│   └── tcpdf/
│       └── tcpdf.php      # PDF库
├── uploads/               # 上传文件目录
├── pdfs/                  # PDF输出目录
├── index.php              # 首页
├── login.php              # 登录页
├── register.php           # 注册页
├── apply.php              # 申请页
├── my-applications.php    # 我的申请
└── view-application.php   # 申请详情
```

## PDF模板

PDF模板存储在数据库 `pdf_templates` 表中，支持以下占位符：

- `{full_name}` - 申请人姓名
- `{approved_date}` - 批准日期
- `{category_name}` - 激励类别名称
- 其他字段根据类别动态替换

## 邮件配置

系统使用PHP内置 `mail()` 函数发送邮件。如需使用SMTP，建议安装PHPMailer库并修改 `EmailSender.php` 类。

### 使用PHPMailer（推荐）

1. 安装PHPMailer：
```bash
composer require phpmailer/phpmailer
```

2. 修改 `classes/EmailSender.php`：
```php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

public function sendEmail($to, $subject, $body, $attachmentPath = null) {
    $mail = new PHPMailer(true);
    
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;
    
    $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $mail->addAddress($to);
    
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    
    if ($attachmentPath) {
        $mail->addAttachment($attachmentPath);
    }
    
    return $mail->send();
}
```

## 安全建议

1. 修改默认管理员密码
2. 使用HTTPS协议
3. 定期备份数据库
4. 限制上传文件类型和大小
5. 定期更新PHP和MySQL版本

## 扩展功能

### 添加新的激励类别

1. 在数据库 `categories` 表插入新类别
2. 在 `category_fields` 表添加对应字段
3. 在 `pdf_templates` 表添加PDF模板

### 自定义表单字段

支持的字段类型：
- `text` - 文本输入
- `textarea` - 多行文本
- `number` - 数字输入
- `date` - 日期选择
- `select` - 下拉选择
- `file` - 文件上传

## 技术支持

如有问题，请检查：
1. 数据库连接是否正常
2. 目录权限是否正确
3. PHP错误日志
4. 邮件服务器配置

## 许可证

MIT License
