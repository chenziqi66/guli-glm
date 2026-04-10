<?php
class Application {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function createApplication($userId, $categoryId) {
        return $this->db->insert('applications', [
            'user_id' => $userId,
            'category_id' => $categoryId,
            'status' => 'pending'
        ]);
    }
    
    public function saveApplicationData($applicationId, $fieldId, $value, $filePath = null) {
        return $this->db->insert('application_data', [
            'application_id' => $applicationId,
            'field_id' => $fieldId,
            'field_value' => $value,
            'file_path' => $filePath
        ]);
    }
    
    public function getApplicationById($id) {
        $application = $this->db->fetch(
            "SELECT a.*, c.name as category_name, u.full_name, u.email, u.department 
             FROM applications a 
             JOIN categories c ON a.category_id = c.id 
             JOIN users u ON a.user_id = u.id 
             WHERE a.id = :id",
            ['id' => $id]
        );
        
        if ($application) {
            $application['data'] = $this->getApplicationData($id);
        }
        
        return $application;
    }
    
    public function getApplicationData($applicationId) {
        return $this->db->fetchAll(
            "SELECT ad.*, cf.field_name, cf.field_label, cf.field_type 
             FROM application_data ad 
             JOIN category_fields cf ON ad.field_id = cf.id 
             WHERE ad.application_id = :application_id",
            ['application_id' => $applicationId]
        );
    }
    
    public function getUserApplications($userId) {
        return $this->db->fetchAll(
            "SELECT a.*, c.name as category_name 
             FROM applications a 
             JOIN categories c ON a.category_id = c.id 
             WHERE a.user_id = :user_id 
             ORDER BY a.submitted_at DESC",
            ['user_id' => $userId]
        );
    }
    
    public function getPendingApplications() {
        return $this->db->fetchAll(
            "SELECT a.*, c.name as category_name, u.full_name, u.email, u.department 
             FROM applications a 
             JOIN categories c ON a.category_id = c.id 
             JOIN users u ON a.user_id = u.id 
             WHERE a.status = 'pending' 
             ORDER BY a.submitted_at ASC"
        );
    }
    
    public function getAllApplications() {
        return $this->db->fetchAll(
            "SELECT a.*, c.name as category_name, u.full_name, u.email, u.department 
             FROM applications a 
             JOIN categories c ON a.category_id = c.id 
             JOIN users u ON a.user_id = u.id 
             ORDER BY a.submitted_at DESC"
        );
    }
    
    public function approveApplication($id, $reviewedBy, $comment = null) {
        return $this->db->update('applications', [
            'status' => 'approved',
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $reviewedBy,
            'review_comment' => $comment
        ], 'id = :id', ['id' => $id]);
    }
    
    public function rejectApplication($id, $reviewedBy, $comment = null) {
        return $this->db->update('applications', [
            'status' => 'rejected',
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => $reviewedBy,
            'review_comment' => $comment
        ], 'id = :id', ['id' => $id]);
    }
    
    public function getApplicationsByStatus($status) {
        return $this->db->fetchAll(
            "SELECT a.*, c.name as category_name, u.full_name, u.email, u.department 
             FROM applications a 
             JOIN categories c ON a.category_id = c.id 
             JOIN users u ON a.user_id = u.id 
             WHERE a.status = :status 
             ORDER BY a.submitted_at DESC",
            ['status' => $status]
        );
    }
}
?>
