<?php
class Category {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function getAllCategories() {
        return $this->db->fetchAll(
            "SELECT * FROM categories WHERE is_active = 1 ORDER BY id"
        );
    }
    
    public function getCategoryById($id) {
        return $this->db->fetch(
            "SELECT * FROM categories WHERE id = :id",
            ['id' => $id]
        );
    }
    
    public function getCategoryFields($categoryId) {
        return $this->db->fetchAll(
            "SELECT * FROM category_fields WHERE category_id = :category_id ORDER BY field_order",
            ['category_id' => $categoryId]
        );
    }
    
    public function createCategory($name, $description) {
        return $this->db->insert('categories', [
            'name' => $name,
            'description' => $description
        ]);
    }
    
    public function addField($categoryId, $fieldName, $fieldLabel, $fieldType, $isRequired = 0, $fieldOptions = null, $fieldOrder = 0) {
        return $this->db->insert('category_fields', [
            'category_id' => $categoryId,
            'field_name' => $fieldName,
            'field_label' => $fieldLabel,
            'field_type' => $fieldType,
            'is_required' => $isRequired,
            'field_options' => $fieldOptions,
            'field_order' => $fieldOrder
        ]);
    }
    
    public function updateCategory($id, $name, $description) {
        return $this->db->update('categories', [
            'name' => $name,
            'description' => $description
        ], 'id = :id', ['id' => $id]);
    }
    
    public function deleteCategory($id) {
        return $this->db->update('categories', ['is_active' => 0], 'id = :id', ['id' => $id]);
    }
}
?>
