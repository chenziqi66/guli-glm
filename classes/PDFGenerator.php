<?php
require_once __DIR__ . '/../lib/tcpdf/tcpdf.php';

class PDFGenerator {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    public function getTemplate($categoryId) {
        return $this->db->fetch(
            "SELECT * FROM pdf_templates WHERE category_id = :category_id",
            ['category_id' => $categoryId]
        );
    }
    
    public function generatePDF($applicationId) {
        $applicationObj = new Application();
        $application = $applicationObj->getApplicationById($applicationId);
        
        if (!$application) {
            return ['success' => false, 'message' => '申请不存在'];
        }
        
        $template = $this->getTemplate($application['category_id']);
        
        if (!$template) {
            return ['success' => false, 'message' => 'PDF模板不存在'];
        }
        
        $content = $template['template_content'];
        
        $replacements = [
            '{full_name}' => $application['full_name'],
            '{approved_date}' => date('Y-m-d'),
            '{category_name}' => $application['category_name']
        ];
        
        foreach ($application['data'] as $field) {
            $replacements['{' . $field['field_name'] . '}'] = $field['field_value'];
        }
        
        $content = str_replace(array_keys($replacements), array_values($replacements), $content);
        
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('激励管理系统');
        $pdf->SetAuthor('系统管理员');
        $pdf->SetTitle($template['template_name']);
        $pdf->SetSubject('申请批准通知');
        
        $pdf->SetHeaderData('', 0, SITE_NAME, $template['template_name']);
        
        $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
        
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage();
        
        $pdf->writeHTML($content, true, false, true, false, '');
        
        $filename = 'application_' . $applicationId . '_' . date('YmdHis') . '.pdf';
        $filepath = PDF_OUTPUT_DIR . $filename;
        
        $pdf->Output($filepath, 'F');
        
        return [
            'success' => true,
            'filepath' => $filepath,
            'filename' => $filename
        ];
    }
    
    public function generateCustomPDF($title, $content, $filename = null) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator('激励管理系统');
        $pdf->SetAuthor('系统管理员');
        $pdf->SetTitle($title);
        
        $pdf->SetHeaderData('', 0, SITE_NAME, $title);
        
        $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
        $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
        
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        
        $pdf->AddPage();
        
        $pdf->writeHTML($content, true, false, true, false, '');
        
        if (!$filename) {
            $filename = 'document_' . date('YmdHis') . '.pdf';
        }
        
        $filepath = PDF_OUTPUT_DIR . $filename;
        
        $pdf->Output($filepath, 'F');
        
        return [
            'success' => true,
            'filepath' => $filepath,
            'filename' => $filename
        ];
    }
}
?>
