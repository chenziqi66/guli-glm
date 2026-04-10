-- 激励管理系统数据库架构
-- 创建数据库
CREATE DATABASE IF NOT EXISTS incentive_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE incentive_system;

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 激励类别表
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 类别字段配置表（动态表单字段）
CREATE TABLE IF NOT EXISTS category_fields (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    field_name VARCHAR(100) NOT NULL,
    field_label VARCHAR(100) NOT NULL,
    field_type ENUM('text', 'textarea', 'number', 'date', 'select', 'file') NOT NULL,
    field_options TEXT,
    is_required TINYINT(1) DEFAULT 0,
    field_order INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 申请表
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    reviewed_by INT NULL,
    review_comment TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- 申请数据表（存储动态表单数据）
CREATE TABLE IF NOT EXISTS application_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    field_id INT NOT NULL,
    field_value TEXT,
    file_path VARCHAR(255),
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (field_id) REFERENCES category_fields(id)
) ENGINE=InnoDB;

-- PDF模板表
CREATE TABLE IF NOT EXISTS pdf_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    template_name VARCHAR(100) NOT NULL,
    template_content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 邮件日志表
CREATE TABLE IF NOT EXISTS email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    recipient_email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('success', 'failed') DEFAULT 'success',
    error_message TEXT,
    FOREIGN KEY (application_id) REFERENCES applications(id)
) ENGINE=InnoDB;

-- 插入默认管理员账户（密码: admin123，实际使用时需要加密）
INSERT INTO users (username, email, password, full_name, is_admin) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '系统管理员', 1);

-- 插入示例激励类别
INSERT INTO categories (name, description) VALUES 
('绩效奖金', '基于员工绩效表现发放的奖金激励'),
('创新奖励', '奖励在工作中提出创新想法并实施的员工'),
('优秀员工', '表彰在工作中表现突出的优秀员工'),
('项目奖励', '成功完成重要项目的团队或个人奖励');

-- 插入绩效奖金类别字段
INSERT INTO category_fields (category_id, field_name, field_label, field_type, is_required, field_order) VALUES
(1, 'performance_period', '绩效周期', 'text', 1, 1),
(1, 'performance_score', '绩效评分', 'number', 1, 2),
(1, 'achievement_description', '主要业绩描述', 'textarea', 1, 3),
(1, 'supporting_document', '支撑材料', 'file', 0, 4);

-- 插入创新奖励类别字段
INSERT INTO category_fields (category_id, field_name, field_label, field_type, is_required, field_order) VALUES
(2, 'innovation_title', '创新项目名称', 'text', 1, 1),
(2, 'innovation_description', '创新内容描述', 'textarea', 1, 2),
(2, 'implementation_date', '实施日期', 'date', 1, 3),
(2, 'benefit_description', '效益说明', 'textarea', 1, 4),
(2, 'supporting_document', '支撑材料', 'file', 0, 5);

-- 插入优秀员工类别字段
INSERT INTO category_fields (category_id, field_name, field_label, field_type, is_required, field_order) VALUES
(3, 'nomination_period', '评选周期', 'text', 1, 1),
(3, 'outstanding_achievements', '突出事迹', 'textarea', 1, 2),
(3, 'team_contribution', '团队贡献', 'textarea', 1, 3),
(3, 'recommendation_letter', '推荐信', 'file', 0, 4);

-- 插入项目奖励类别字段
INSERT INTO category_fields (category_id, field_name, field_label, field_type, is_required, field_order) VALUES
(4, 'project_name', '项目名称', 'text', 1, 1),
(4, 'project_role', '项目角色', 'select', 1, 2),
(4, 'project_start_date', '项目开始日期', 'date', 1, 3),
(4, 'project_end_date', '项目结束日期', 'date', 1, 4),
(4, 'project_outcome', '项目成果', 'textarea', 1, 5),
(4, 'supporting_document', '支撑材料', 'file', 0, 6);

-- 更新项目角色的选项
UPDATE category_fields SET field_options = '项目负责人,核心成员,参与人员' WHERE field_name = 'project_role';

-- 插入PDF模板示例
INSERT INTO pdf_templates (category_id, template_name, template_content) VALUES
(1, '绩效奖金批准通知', '<h1>绩效奖金批准通知</h1><p>尊敬的{full_name}：</p><p>恭喜您！您的绩效奖金申请已获批准。</p><p>申请详情：</p><ul><li>绩效周期：{performance_period}</li><li>绩效评分：{performance_score}</li><li>主要业绩：{achievement_description}</li></ul><p>请于指定日期到财务部门办理相关手续。</p><p>批准日期：{approved_date}</p>'),
(2, '创新奖励批准通知', '<h1>创新奖励批准通知</h1><p>尊敬的{full_name}：</p><p>恭喜您！您的创新奖励申请已获批准。</p><p>创新项目：{innovation_title}</p><p>创新描述：{innovation_description}</p><p>实施日期：{implementation_date}</p><p>效益说明：{benefit_description}</p><p>批准日期：{approved_date}</p>'),
(3, '优秀员工表彰通知', '<h1>优秀员工表彰通知</h1><p>尊敬的{full_name}：</p><p>恭喜您获得优秀员工称号！</p><p>评选周期：{nomination_period}</p><p>突出事迹：{outstanding_achievements}</p><p>团队贡献：{team_contribution}</p><p>批准日期：{approved_date}</p>'),
(4, '项目奖励批准通知', '<h1>项目奖励批准通知</h1><p>尊敬的{full_name}：</p><p>恭喜您！您的项目奖励申请已获批准。</p><p>项目名称：{project_name}</p><p>项目角色：{project_role}</p><p>项目周期：{project_start_date} 至 {project_end_date}</p><p>项目成果：{project_outcome}</p><p>批准日期：{approved_date}</p>');
