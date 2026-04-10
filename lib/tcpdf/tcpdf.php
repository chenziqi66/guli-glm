<?php
define('PDF_PAGE_ORIENTATION', 'P');
define('PDF_UNIT', 'mm');
define('PDF_PAGE_FORMAT', 'A4');
define('PDF_FONT_NAME_MAIN', 'helvetica');
define('PDF_FONT_SIZE_MAIN', 10);
define('PDF_FONT_NAME_DATA', 'helvetica');
define('PDF_FONT_SIZE_DATA', 8);
define('PDF_FONT_MONOSPACED', 'courier');
define('PDF_MARGIN_LEFT', 15);
define('PDF_MARGIN_TOP', 27);
define('PDF_MARGIN_RIGHT', 15);
define('PDF_MARGIN_HEADER', 5);
define('PDF_MARGIN_FOOTER', 10);
define('PDF_MARGIN_BOTTOM', 25);
define('PDF_IMAGE_SCALE_RATIO', 1.25);

class TCPDF {
    private $page;
    private $pages = [];
    private $headerData = [];
    private $headerFont = [];
    private $footerFont = [];
    private $margins = [];
    private $content = '';
    
    public function __construct($orientation = 'P', $unit = 'mm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false) {
        $this->margins = [
            'left' => PDF_MARGIN_LEFT,
            'top' => PDF_MARGIN_TOP,
            'right' => PDF_MARGIN_RIGHT
        ];
    }
    
    public function SetCreator($creator) {}
    public function SetAuthor($author) {}
    public function SetTitle($title) {}
    public function SetSubject($subject) {}
    
    public function SetHeaderData($logo = '', $logo_width = 0, $title = '', $string = '') {
        $this->headerData = [
            'logo' => $logo,
            'logo_width' => $logo_width,
            'title' => $title,
            'string' => $string
        ];
    }
    
    public function setHeaderFont($font) {
        $this->headerFont = $font;
    }
    
    public function setFooterFont($font) {
        $this->footerFont = $font;
    }
    
    public function SetDefaultMonospacedFont($font) {}
    
    public function SetMargins($left, $top, $right) {
        $this->margins = ['left' => $left, 'top' => $top, 'right' => $right];
    }
    
    public function SetHeaderMargin($margin) {}
    public function SetFooterMargin($margin) {}
    public function SetAutoPageBreak($auto, $margin = 0) {}
    public function setImageScale($scale) {}
    
    public function AddPage() {
        $this->page = count($this->pages) + 1;
        $this->pages[$this->page] = '';
    }
    
    public function writeHTML($html, $ln = true, $fill = false, $reseth = false, $cell = false, $align = '') {
        $this->content .= $html;
    }
    
    public function Output($name = '', $dest = 'I') {
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>' . htmlspecialchars($this->headerData['title'] ?? 'Document') . '</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        h1 { color: #333; }
        h2 { color: #555; }
        p { margin: 10px 0; }
        ul { margin: 10px 0; padding-left: 20px; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #333;">
        <h2>' . htmlspecialchars($this->headerData['title'] ?? '') . '</h2>
        <p>' . htmlspecialchars($this->headerData['string'] ?? '') . '</p>
    </div>
    ' . $this->content . '
</body>
</html>';
        
        if ($dest === 'F' && $name) {
            file_put_contents($name, $html);
        } else {
            echo $html;
        }
    }
}
?>
