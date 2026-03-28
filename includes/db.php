<?php
session_start();

class Metin2DB {
    private static $instances = [];
    private static $current_db = null;
    
    // Belirli bir veritabanına bağlan
    public static function getDB($database = null) {
        if (!isset($_SESSION['db_config'])) {
            throw new Exception("Oturum bulunamadı. Lütfen tekrar giriş yapın.");
        }
        
        $config = $_SESSION['db_config'];
        $db_name = $database ?? $config['selected_db'] ?? 'information_schema';
        
        if (!isset(self::$instances[$db_name])) {
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$db_name};charset=utf8mb4";
            self::$instances[$db_name] = new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        }
        
        self::$current_db = $db_name;
        return self::$instances[$db_name];
    }
    
    // Mevcut veritabanını değiştir
    public static function selectDatabase($database) {
        if (!isset($_SESSION['db_config'])) {
            return false;
        }
        
        $_SESSION['db_config']['selected_db'] = $database;
        self::$current_db = $database;
        return true;
    }
    
    // Tüm veritabanlarını listele
    public static function getAllDatabases() {
        $db = self::getDB('information_schema');
        $stmt = $db->query("
            SELECT SCHEMA_NAME 
            FROM SCHEMATA 
            WHERE SCHEMA_NAME NOT IN ('information_schema', 'mysql', 'performance_schema', 'sys')
            ORDER BY SCHEMA_NAME
        ");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    // Belirli bir veritabanının tüm tablolarını getir
    public static function getTables($database) {
        $db = self::getDB('information_schema');
        $stmt = $db->prepare("
            SELECT TABLE_NAME, TABLE_ROWS, DATA_LENGTH, INDEX_LENGTH,
                   (DATA_LENGTH + INDEX_LENGTH) as TOTAL_SIZE,
                   CREATE_TIME, UPDATE_TIME, TABLE_COMMENT
            FROM TABLES 
            WHERE TABLE_SCHEMA = ?
            ORDER BY TABLE_NAME
        ");
        $stmt->execute([$database]);
        return $stmt->fetchAll();
    }
    
    // Tablo yapısını getir
    public static function getTableStructure($database, $table) {
        $db = self::getDB('information_schema');
        $stmt = $db->prepare("
            SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT, 
                   EXTRA, COLUMN_COMMENT, CHARACTER_MAXIMUM_LENGTH,
                   NUMERIC_PRECISION, NUMERIC_SCALE
            FROM COLUMNS 
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
            ORDER BY ORDINAL_POSITION
        ");
        $stmt->execute([$database, $table]);
        return $stmt->fetchAll();
    }
    
    // Tablo indekslerini getir
    public static function getTableIndexes($database, $table) {
        $db = self::getDB('information_schema');
        $stmt = $db->prepare("
            SELECT INDEX_NAME, COLUMN_NAME, NON_UNIQUE, INDEX_TYPE
            FROM STATISTICS 
            WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?
            ORDER BY INDEX_NAME, SEQ_IN_INDEX
        ");
        $stmt->execute([$database, $table]);
        return $stmt->fetchAll();
    }
    
    // Tablo verilerini getir (sayfalama ile)
    public static function getTableData($database, $table, $page = 1, $per_page = 50, $where = '', $order_by = '') {
        $db = self::getDB($database);
        $offset = ($page - 1) * $per_page;
        
        // Toplam kayıt sayısı
        $count_sql = "SELECT COUNT(*) as total FROM `$table`";
        if ($where) {
            $count_sql .= " WHERE $where";
        }
        $stmt = $db->query($count_sql);
        $total = $stmt->fetch()['total'];
        
        // Verileri çek
        $sql = "SELECT * FROM `$table`";
        if ($where) {
            $sql .= " WHERE $where";
        }
        if ($order_by) {
            $sql .= " ORDER BY $order_by";
        } else {
            // İlk kolona göre sırala
            $structure = self::getTableStructure($database, $table);
            if (!empty($structure)) {
                $sql .= " ORDER BY `{$structure[0]['COLUMN_NAME']}` DESC";
            }
        }
        $sql .= " LIMIT $offset, $per_page";
        
        $stmt = $db->query($sql);
        $data = $stmt->fetchAll();
        
        return [
            'data' => $data,
            'total' => $total,
            'pages' => ceil($total / $per_page),
            'current_page' => $page
        ];
    }
    
    // SQL sorgusu çalıştır
    public static function executeQuery($database, $sql) {
        $db = self::getDB($database);
        $stmt = $db->query($sql);
        
        // SELECT sorgusu mu?
        if (stripos(trim($sql), 'SELECT') === 0 || stripos(trim($sql), 'SHOW') === 0) {
            return [
                'type' => 'select',
                'data' => $stmt->fetchAll(),
                'columns' => []
            ];
        } else {
            return [
                'type' => 'execute',
                'affected_rows' => $stmt->rowCount(),
                'last_insert_id' => $db->lastInsertId()
            ];
        }
    }
    
    // Kayıt ekle
    public static function insertRecord($database, $table, $data) {
        $db = self::getDB($database);
        $columns = array_keys($data);
        $values = array_values($data);
        $placeholders = array_fill(0, count($values), '?');
        
        $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) 
                VALUES (" . implode(', ', $placeholders) . ")";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($values);
        return $db->lastInsertId();
    }
    
    // Kayıt güncelle
    public static function updateRecord($database, $table, $data, $where, $where_params) {
        $db = self::getDB($database);
        $set_parts = [];
        $values = [];
        
        foreach ($data as $column => $value) {
            $set_parts[] = "`$column` = ?";
            $values[] = $value;
        }
        
        $sql = "UPDATE `$table` SET " . implode(', ', $set_parts) . " WHERE $where";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_merge($values, $where_params));
        return $stmt->rowCount();
    }
    
    // Kayıt sil
    public static function deleteRecord($database, $table, $where, $where_params) {
        $db = self::getDB($database);
        $sql = "DELETE FROM `$table` WHERE $where";
        $stmt = $db->prepare($sql);
        $stmt->execute($where_params);
        return $stmt->rowCount();
    }
    
    // Tablo oluştur
    public static function createTable($database, $table_name, $columns_sql) {
        $db = self::getDB($database);
        $sql = "CREATE TABLE IF NOT EXISTS `$table_name` ($columns_sql) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $db->exec($sql);
        return true;
    }
    
    // Tablo sil
    public static function dropTable($database, $table_name) {
        $db = self::getDB($database);
        $db->exec("DROP TABLE IF EXISTS `$table_name`");
        return true;
    }
    
    // Tablo truncate
    public static function truncateTable($database, $table_name) {
        $db = self::getDB($database);
        $db->exec("TRUNCATE TABLE `$table_name`");
        return true;
    }
    
    // Veritabanı boyutu
    public static function getDatabaseSize($database) {
        $db = self::getDB('information_schema');
        $stmt = $db->prepare("
            SELECT 
                SUM(DATA_LENGTH + INDEX_LENGTH) as size,
                SUM(DATA_LENGTH) as data_size,
                SUM(INDEX_LENGTH) as index_size,
                COUNT(*) as table_count
            FROM TABLES 
            WHERE TABLE_SCHEMA = ?
        ");
        $stmt->execute([$database]);
        return $stmt->fetch();
    }
    
    // Bağlantıyı kapat
    public static function disconnect() {
        self::$instances = [];
        self::$current_db = null;
    }
    
    // Mevcut veritabanı adı
    public static function getCurrentDatabase() {
        return self::$current_db ?? $_SESSION['db_config']['selected_db'] ?? null;
    }
}

// Oturum kontrolü
if (!isset($_SESSION['db_config']) && basename($_SERVER['PHP_SELF']) != 'index.php') {
    header('Location: index.php');
    exit;
}