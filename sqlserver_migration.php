<?php
// sqlserver_migration.php
class SQLServerMigration {
    private $mysql_pdo;
    private $sqlserver_pdo;
    
    public function __construct() {
        // Kết nối MySQL (hiện tại)
        $this->mysql_pdo = new PDO(
            "mysql:host=localhost;dbname=engverse_db", 
            "root", 
            ""
        );
        
        // Kết nối SQL Server (mới)
        $this->sqlserver_pdo = new PDO(
            "sqlsrv:Server=localhost;Database=EngVerseDB",
            "sa",
            "your_password"
        );
    }
    
    public function migrateAll() {
        try {
            echo "Starting migration to SQL Server...\n";
            
            $this->migrateUsers();
            $this->migrateGrammar();
            $this->migrateVocabulary();
            
            echo "Migration completed successfully!\n";
            
        } catch (Exception $e) {
            echo "Migration failed: " . $e->getMessage() . "\n";
        }
    }
    
    private function migrateUsers() {
        $stmt = $this->mysql_pdo->query("SELECT * FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($users as $user) {
            $sql = "INSERT INTO Users (Username, Email, PasswordHash, Role, CreatedAt) 
                    VALUES (?, ?, ?, ?, ?)";
            
            $this->sqlserver_pdo->prepare($sql)->execute([
                $user['username'],
                $user['email'],
                $user['password'],
                $user['role'],
                $user['created_at']
            ]);
        }
        
        echo "Migrated " . count($users) . " users\n";
    }
    
    private function migrateGrammar() {
        $stmt = $this->mysql_pdo->query("SELECT * FROM grammar");
        $grammarList = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // First, create default category
        $categorySql = "INSERT INTO Categories (CategoryName, CategoryType) VALUES (?, ?)";
        $this->sqlserver_pdo->prepare($categorySql)->execute(['Grammar', 'grammar']);
        $categoryId = $this->sqlserver_pdo->lastInsertId();
        
        foreach ($grammarList as $grammar) {
            $contentJson = json_encode([
                'affirmative' => $grammar['affirmative'],
                'negative' => $grammar['negative'],
                'question' => $grammar['question'],
                'signs' => $grammar['signs'],
                'notes' => $grammar['notes']
            ]);
            
            $sql = "INSERT INTO GrammarLessons (Title, Description, CategoryID, ContentJSON, ImageURL, CreatedAt) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $this->sqlserver_pdo->prepare($sql)->execute([
                $grammar['title'],
                $grammar['description'],
                $categoryId,
                $contentJson,
                $grammar['image_url'],
                $grammar['created_at']
            ]);
        }
        
        echo "Migrated " . count($grammarList) . " grammar lessons\n";
    }
    
    private function migrateVocabulary() {
        // Tương tự cho vocabulary
    }
}

// Chạy migration
$migration = new SQLServerMigration();
$migration->migrateAll();
?>