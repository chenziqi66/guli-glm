<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$categoryId = $_GET['category'] ?? null;

if (!$categoryId) {
    header('Location: index.php');
    exit;
}

$category = new Category();
$cat = $category->getCategoryById($categoryId);

if (!$cat) {
    header('Location: index.php');
    exit;
}

$fields = $category->getCategoryFields($categoryId);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>申请<?php echo htmlspecialchars($cat['name']); ?> - <?php echo SITE_NAME; ?></title>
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
            <h2>申请 <?php echo htmlspecialchars($cat['name']); ?></h2>
            <p style="color: #718096; margin-bottom: 20px;"><?php echo htmlspecialchars($cat['description']); ?></p>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form action="actions/submit-application.php" method="POST" enctype="multipart/form-data" id="applicationForm">
                <input type="hidden" name="category_id" value="<?php echo $categoryId; ?>">
                
                <?php foreach ($fields as $field): ?>
                    <div class="form-group">
                        <label for="<?php echo htmlspecialchars($field['field_name']); ?>">
                            <?php echo htmlspecialchars($field['field_label']); ?>
                            <?php if ($field['is_required']): ?>
                                <span style="color: red;">*</span>
                            <?php endif; ?>
                        </label>
                        
                        <?php if ($field['field_type'] === 'text'): ?>
                            <input type="text" 
                                   id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                   name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                   <?php echo $field['is_required'] ? 'required' : ''; ?>>
                                   
                        <?php elseif ($field['field_type'] === 'number'): ?>
                            <input type="number" 
                                   id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                   name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                   step="any"
                                   <?php echo $field['is_required'] ? 'required' : ''; ?>>
                                   
                        <?php elseif ($field['field_type'] === 'date'): ?>
                            <input type="date" 
                                   id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                   name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                   <?php echo $field['is_required'] ? 'required' : ''; ?>>
                                   
                        <?php elseif ($field['field_type'] === 'textarea'): ?>
                            <textarea id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                      name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                      <?php echo $field['is_required'] ? 'required' : ''; ?>></textarea>
                                      
                        <?php elseif ($field['field_type'] === 'select'): ?>
                            <select id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                    name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                    <?php echo $field['is_required'] ? 'required' : ''; ?>>
                                <option value="">请选择</option>
                                <?php 
                                $options = explode(',', $field['field_options'] ?? '');
                                foreach ($options as $option): 
                                ?>
                                    <option value="<?php echo htmlspecialchars(trim($option)); ?>">
                                        <?php echo htmlspecialchars(trim($option)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            
                        <?php elseif ($field['field_type'] === 'file'): ?>
                            <div class="file-upload" onclick="document.getElementById('<?php echo htmlspecialchars($field['field_name']); ?>').click()">
                                <input type="file" 
                                       id="<?php echo htmlspecialchars($field['field_name']); ?>" 
                                       name="<?php echo htmlspecialchars($field['field_name']); ?>"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                       style="display: none;"
                                       <?php echo $field['is_required'] ? 'required' : ''; ?>>
                                <p>点击上传文件</p>
                                <p style="font-size: 12px; color: #718096;">支持 PDF、Word、图片格式</p>
                                <p id="file-name-<?php echo htmlspecialchars($field['field_name']); ?>" style="margin-top: 10px; color: #667eea;"></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">提交申请</button>
                    <a href="index.php" class="btn btn-secondary">取消</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const fileNameDisplay = document.getElementById('file-name-' + this.name);
                if (this.files.length > 0) {
                    fileNameDisplay.textContent = '已选择: ' + this.files[0].name;
                } else {
                    fileNameDisplay.textContent = '';
                }
            });
        });
    </script>
</body>
</html>
