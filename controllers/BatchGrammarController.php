<?php
// controllers/BatchGrammarController.php
class BatchGrammarController {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function importFromCSV($filePath) {
        try {
            if (!file_exists($filePath)) {
                throw new Exception("File không tồn tại!");
            }
            
            $file = fopen($filePath, 'r');
            if (!$file) {
                throw new Exception("Không thể mở file!");
            }
            
            // Đọc header
            $headers = fgetcsv($file);
            if (!$headers) {
                throw new Exception("File CSV không hợp lệ!");
            }
            
            $importedCount = 0;
            $batchData = [];
            $lineNumber = 1;
            
            while (($row = fgetcsv($file)) !== FALSE) {
                $lineNumber++;
                
                // Bỏ qua dòng trống
                if (empty($row) || empty(trim(implode('', $row)))) {
                    continue;
                }
                
                // Map data theo header
                $grammarData = $this->mapRowToData($headers, $row, $lineNumber);
                $batchData[] = $grammarData;
                
                // Insert từng 50 records một để tránh quá tải
                if (count($batchData) >= 50) {
                    $this->batchInsert($batchData);
                    $importedCount += count($batchData);
                    $batchData = [];
                }
            }
            
            // Insert phần còn lại
            if (!empty($batchData)) {
                $this->batchInsert($batchData);
                $importedCount += count($batchData);
            }
            
            fclose($file);
            
            return [
                "success" => true, 
                "imported" => $importedCount,
                "message" => "✅ Import thành công $importedCount bài học ngữ pháp!"
            ];
            
        } catch (Exception $e) {
            if (isset($file) && $file) {
                fclose($file);
            }
            return [
                "success" => false,
                "message" => "❌ Lỗi: " . $e->getMessage()
            ];
        }
    }
    
    private function mapRowToData($headers, $row, $lineNumber) {
        // Đảm bảo số lượng cột khớp
        if (count($row) != count($headers)) {
            throw new Exception("Dòng $lineNumber: Số lượng cột không khớp với header!");
        }
        
        $data = array_combine($headers, $row);
        
        // Validate required fields
        $required = ['title', 'description', 'category', 'affirmative', 'negative', 'question'];
        foreach ($required as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                throw new Exception("Dòng $lineNumber: Thiếu trường bắt buộc '$field'!");
            }
        }
        
        return [
            'title' => trim($data['title']),
            'description' => trim($data['description']),
            'category' => trim($data['category']),
            'affirmative' => trim($data['affirmative']),
            'negative' => trim($data['negative']),
            'question' => trim($data['question']),
            'signs' => trim($data['signs'] ?? ''),
            'notes' => trim($data['notes'] ?? ''),
            'practice' => trim($data['practice'] ?? ''),
            'image_url' => trim($data['image_url'] ?? 'assets/images/default-grammar.png'),
            'created_at' => date('Y-m-d H:i:s')
        ];
    }
    
    private function batchInsert($batchData) {
        if (empty($batchData)) return;
        
        $placeholders = [];
        $values = [];
        
        $columns = ['title', 'description', 'category', 'affirmative', 'negative', 
                   'question', 'signs', 'notes', 'practice', 'image_url', 'created_at'];
        
        foreach ($batchData as $row) {
            $placeholders[] = '(' . implode(', ', array_fill(0, count($columns), '?')) . ')';
            foreach ($columns as $col) {
                $values[] = $row[$col];
            }
        }
        
        $sql = "INSERT INTO grammar (" . implode(', ', $columns) . ") 
                VALUES " . implode(', ', $placeholders);
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
    }
    
    // Tạo template CSV
    public function generateTemplate() {
        $headers = ['title', 'description', 'category', 'affirmative', 'negative', 
                   'question', 'signs', 'notes', 'practice', 'image_url'];
        
        $examples = [
            [
                'Present Simple',
                'Diễn tả thói quen, sự thật hiển nhiên',
                'Tenses',
                'Subject + V1(s/es)',
                'Subject + do/does + not + V1', 
                'Do/Does + Subject + V1?',
                'always, often, usually, every day',
                'Thêm s/es với ngôi thứ 3 số ít',
                'Điền dạng đúng: She (go) to school every day|goes. Đúng/Sai: They goes to school|False. Sửa lỗi sai: He don\'t like apples|doesn\'t',
                'assets/images/present_simple.png'
            ],
            [
                'Past Simple',
                'Diễn tả hành động đã xảy ra và kết thúc trong quá khứ',
                'Tenses', 
                'Subject + V2',
                'Subject + did + not + V1',
                'Did + Subject + V1?',
                'yesterday, last week, ago, in 2020',
                'Động từ có quy tắc thêm ed, bất quy tắc dùng cột 2',
                'Điền dạng đúng: They (play) soccer yesterday|played. Đúng/Sai: She go to school yesterday|False. Sửa lỗi sai: He didn\'t went to school|go',
                'assets/images/past_simple.png'
            ]
        ];
        
        return ['headers' => $headers, 'examples' => $examples];
    }
}
?>