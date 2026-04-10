<?php
require_once '../config/config.php';

$auth = new Auth();
$auth->requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categoryId = $_POST['category_id'] ?? null;
    
    if (!$categoryId) {
        header('Location: ../index.php?error=请选择激励类别');
        exit;
    }
    
    $category = new Category();
    $cat = $category->getCategoryById($categoryId);
    
    if (!$cat) {
        header('Location: ../index.php?error=激励类别不存在');
        exit;
    }
    
    $fields = $category->getCategoryFields($categoryId);
    
    $application = new Application();
    $applicationId = $application->createApplication($_SESSION['user_id'], $categoryId);
    
    foreach ($fields as $field) {
        $fieldName = $field['field_name'];
        $fieldId = $field['id'];
        $fieldType = $field['field_type'];
        
        if ($fieldType === 'file') {
            if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
                $uploadDir = UPLOAD_DIR;
                $fileName = time() . '_' . basename($_FILES[$fieldName]['name']);
                $filePath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $filePath)) {
                    $application->saveApplicationData($applicationId, $fieldId, $fileName, $fileName);
                }
            } elseif ($field['is_required']) {
                $application->delete('applications', 'id = :id', ['id' => $applicationId]);
                header('Location: ../apply.php?category=' . $categoryId . '&error=请上传必填文件');
                exit;
            }
        } else {
            $value = $_POST[$fieldName] ?? '';
            
            if ($field['is_required'] && empty($value)) {
                $application->delete('applications', 'id = :id', ['id' => $applicationId]);
                header('Location: ../apply.php?category=' . $categoryId . '&error=请填写所有必填字段');
                exit;
            }
            
            $application->saveApplicationData($applicationId, $fieldId, $value);
        }
    }
    
    header('Location: ../my-applications.php?success=申请提交成功');
} else {
    header('Location: ../index.php');
}
?>
