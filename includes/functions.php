<?php
require_once 'db.php';

class Metin2Functions {
    
    // ========== HESAP İŞLEMLERİ ==========
    public static function getAllAccounts($search = '', $limit = 50) {
        try {
            $db = Metin2DB::getDB('account');
            $sql = "SELECT id, login, email, create_time, last_play, status, ip 
                    FROM account 
                    WHERE login LIKE :search OR email LIKE :search 
                    ORDER BY id DESC LIMIT :limit";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getAccountById($id) {
        try {
            $db = Metin2DB::getDB('account');
            $stmt = $db->prepare("SELECT * FROM account WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return null;
        }
    }
    
    public static function updateAccountStatus($id, $status) {
        try {
            $db = Metin2DB::getDB('account');
            $stmt = $db->prepare("UPDATE account SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function banAccount($id, $reason = null, $duration = null) {
        return self::updateAccountStatus($id, 0);
    }
    
    public static function unbanAccount($id) {
        return self::updateAccountStatus($id, 1);
    }
    
    // ========== OYUNCU İŞLEMLERİ ==========
    public static function getAllPlayers($search = '', $limit = 50) {
        try {
            $db = Metin2DB::getDB('player');
            $sql = "SELECT p.id, p.name, p.level, p.exp, p.gold, p.job, p.playtime, 
                           p.last_play, p.ip, p.account_id
                    FROM player p
                    WHERE p.name LIKE :search 
                    ORDER BY p.level DESC LIMIT :limit";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            $players = $stmt->fetchAll();
            
            try {
                $accountDb = Metin2DB::getDB('account');
                foreach ($players as &$player) {
                    $stmt2 = $accountDb->prepare("SELECT login FROM account WHERE id = ?");
                    $stmt2->execute([$player['account_id']]);
                    $account = $stmt2->fetch();
                    $player['account_login'] = $account ? $account['login'] : 'Bilinmiyor';
                }
            } catch (Exception $e) {
            }
            
            return $players;
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getPlayerById($id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("SELECT p.* FROM player p WHERE p.id = ?");
            $stmt->execute([$id]);
            $player = $stmt->fetch();
            
            if ($player) {
                try {
                    $accountDb = Metin2DB::getDB('account');
                    $stmt2 = $accountDb->prepare("SELECT login FROM account WHERE id = ?");
                    $stmt2->execute([$player['account_id']]);
                    $account = $stmt2->fetch();
                    $player['account_login'] = $account ? $account['login'] : 'Bilinmiyor';
                } catch (Exception $e) {}
            }
            
            return $player;
        } catch (Exception $e) {
            return null;
        }
    }
    
    public static function updatePlayerGold($player_id, $gold) {
        if ($gold < 0 || $gold > 2000000000) return false;
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("UPDATE player SET gold = ? WHERE id = ?");
            return $stmt->execute([$gold, $player_id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function updatePlayerLevel($player_id, $level, $exp = 0) {
        if ($level < 1 || $level > 250) return false;
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("UPDATE player SET level = ?, exp = ? WHERE id = ?");
            return $stmt->execute([$level, $exp, $player_id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // ========== ITEM İŞLEMLERİ ==========
    public static function getItemProto($search = '', $limit = 50) {
        try {
            $db = Metin2DB::getDB('player');
            $sql = "SELECT * FROM item_proto 
                    WHERE name LIKE :search OR vnum LIKE :search 
                    ORDER BY vnum LIMIT :limit";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getPlayerItems($player_id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("SELECT i.*, ip.name as item_name, ip.type 
                                  FROM item i 
                                  LEFT JOIN item_proto ip ON i.vnum = ip.vnum 
                                  WHERE i.owner_id = ?");
            $stmt->execute([$player_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function addItemToPlayer($player_id, $vnum, $count = 1, $socket0 = 0, $socket1 = 0, $socket2 = 0, $attrtype0 = 0, $attrvalue0 = 0) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("INSERT INTO item (owner_id, vnum, count, socket0, socket1, socket2, attrtype0, attrvalue0) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$player_id, $vnum, $count, $socket0, $socket1, $socket2, $attrtype0, $attrvalue0]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // ========== MOB İŞLEMLERİ ==========
    public static function getMobProto($search = '', $limit = 50) {
        try {
            $db = Metin2DB::getDB('player');
            $sql = "SELECT * FROM mob_proto 
                    WHERE name LIKE :search OR vnum LIKE :search 
                    ORDER BY vnum LIMIT :limit";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== GUILD İŞLEMLERİ ==========
    public static function getAllGuilds($search = '', $limit = 50) {
        try {
            $db = Metin2DB::getDB('player');
            $sql = "SELECT g.*, p.name as master_name 
                    FROM guild g
                    LEFT JOIN player p ON g.master = p.id
                    WHERE g.name LIKE :search 
                    ORDER BY g.level DESC LIMIT :limit";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':search', '%' . $search . '%');
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getGuildById($id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT g.*, p.name as master_name 
                FROM guild g
                LEFT JOIN player p ON g.master = p.id
                WHERE g.id = ?
            ");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            return null;
        }
    }
    
    public static function getGuildMembers($guild_id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("SELECT gm.*, p.name, p.level 
                                  FROM guild_member gm 
                                  LEFT JOIN player p ON gm.pid = p.id 
                                  WHERE gm.guild_id = ?");
            $stmt->execute([$guild_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== QUEST İŞLEMLERİ ==========
    public static function getPlayerQuests($player_id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT szName as name, lValue as value, szState as state 
                FROM quest 
                WHERE dwPID = ?
            ");
            $stmt->execute([$player_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== SKILL İŞLEMLERİ ==========
    public static function getSkillProto() {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT 
                    dwVnum as vnum,
                    szName as name,
                    bType as job,
                    bMaxLevel as max_level,
                    bLevelLimit as level,
                    szSPCostPoly as sp_cost
                FROM skill_proto 
                ORDER BY dwVnum
            ");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getPlayerSkills($player_id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT p.skill_group, p.skill_level, p.name
                FROM player p
                WHERE p.id = ?
            ");
            $stmt->execute([$player_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== GM İŞLEMLERİ ==========
    public static function getGMList() {
        try {
            $db_common = Metin2DB::getDB('common');
            $db_account = Metin2DB::getDB('account');
            
            $stmt = $db_common->prepare("
                SELECT mID, mAccount, mName, mContactIP, mServerIP, mAuthority 
                FROM gmlist 
                ORDER BY mAuthority DESC, mName ASC
            ");
            $stmt->execute();
            $gm_list = $stmt->fetchAll();
            
            $result = [];
            foreach ($gm_list as $gm) {
                try {
                    $account_stmt = $db_account->prepare("SELECT login, email FROM account WHERE id = ?");
                    $account_stmt->execute([$gm['mAccount']]);
                    $account = $account_stmt->fetch();
                } catch (Exception $e) {
                    $account = null;
                }
                
                $result[] = [
                    'mID' => $gm['mID'],
                    'mAccount' => $gm['mAccount'],
                    'mName' => $gm['mName'],
                    'mContactIP' => $gm['mContactIP'],
                    'mServerIP' => $gm['mServerIP'],
                    'mAuthority' => $gm['mAuthority'],
                    'login' => $account['login'] ?? null,
                    'email' => $account['email'] ?? null
                ];
            }
            
            return $result;
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function addGM($account_id, $name, $authority = 'IMPLEMENTOR') {
        $valid_authorities = ['IMPLEMENTOR', 'HIGH_WIZARD', 'GOD', 'LOW_WIZARD', 'PLAYER'];
        if (!in_array($authority, $valid_authorities)) {
            return false;
        }
        
        try {
            $db_common = Metin2DB::getDB('common');
            $db_account = Metin2DB::getDB('account');
            
            $account_stmt = $db_account->prepare("SELECT id FROM account WHERE id = ?");
            $account_stmt->execute([$account_id]);
            if (!$account_stmt->fetch()) {
                return false;
            }
            
            $stmt = $db_common->prepare("
                INSERT INTO gmlist (mAccount, mName, mContactIP, mServerIP, mAuthority) 
                VALUES (?, ?, 'ALL', 'ALL', ?)
            ");
            return $stmt->execute([$account_id, $name, $authority]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function updateGMAuthority($account_id, $authority) {
        $valid_authorities = ['IMPLEMENTOR', 'HIGH_WIZARD', 'GOD', 'LOW_WIZARD', 'PLAYER'];
        if (!in_array($authority, $valid_authorities)) {
            return false;
        }
        
        try {
            $db_common = Metin2DB::getDB('common');
            $stmt = $db_common->prepare("UPDATE gmlist SET mAuthority = ? WHERE mAccount = ?");
            return $stmt->execute([$authority, $account_id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function removeGM($account_id) {
        try {
            $db_common = Metin2DB::getDB('common');
            $stmt = $db_common->prepare("DELETE FROM gmlist WHERE mAccount = ?");
            return $stmt->execute([$account_id]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function getAuthorityLevels() {
        return [
            'IMPLEMENTOR' => ['name' => 'Implementor', 'level' => 5, 'color' => '#e74c3c'],
            'HIGH_WIZARD' => ['name' => 'High Wizard', 'level' => 4, 'color' => '#9b59b6'],
            'GOD' => ['name' => 'God', 'level' => 3, 'color' => '#3498db'],
            'LOW_WIZARD' => ['name' => 'Low Wizard', 'level' => 2, 'color' => '#27ae60'],
            'PLAYER' => ['name' => 'Player', 'level' => 1, 'color' => '#95a5a6']
        ];
    }
    
    // ========== İSTATİSTİKLER ==========
    public static function getDashboardStats() {
        $stats = [];
        
        try {
            $db = Metin2DB::getDB('account');
            $stmt = $db->query("SELECT COUNT(*) as total FROM account");
            $stats['total_accounts'] = $stmt->fetch()['total'];
            
            $stmt = $db->query("SELECT COUNT(*) as banned FROM account WHERE status = 0");
            $stats['banned_accounts'] = $stmt->fetch()['banned'];
        } catch (Exception $e) {
            $stats['total_accounts'] = 0;
            $stats['banned_accounts'] = 0;
        }
        
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->query("SELECT COUNT(*) as total FROM player");
            $stats['total_characters'] = $stmt->fetch()['total'];
            
            $stmt = $db->query("SELECT COUNT(*) as online FROM player WHERE last_play > DATE_SUB(NOW(), INTERVAL 5 MINUTE)");
            $stats['online_players'] = $stmt->fetch()['online'];
            
            $stmt = $db->query("SELECT COUNT(*) as total FROM guild");
            $stats['total_guilds'] = $stmt->fetch()['total'];
            
            $stmt = $db->query("SELECT COUNT(*) as total FROM item");
            $stats['total_items'] = $stmt->fetch()['total'];
        } catch (Exception $e) {
            $stats['total_characters'] = 0;
            $stats['online_players'] = 0;
            $stats['total_guilds'] = 0;
            $stats['total_items'] = 0;
        }
        
        return $stats;
    }
    
    // ========== ITEM ATTR ==========
    public static function getItemAttr() {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("SELECT * FROM item_attr");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getItemAttrRare() {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("SELECT * FROM item_attr_rare");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }

    // ========== SQL SORGU GEÇMİŞİ ==========
    public static function saveQueryHistory($database, $query, $execution_time = 0, $affected_rows = 0) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $db->exec("CREATE TABLE IF NOT EXISTS mysql_admin_query_history (
                id INT AUTO_INCREMENT PRIMARY KEY,
                database_name VARCHAR(64),
                query TEXT,
                execution_time DECIMAL(10,4),
                affected_rows INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                user_ip VARCHAR(45)
            )");
            
            $stmt = $db->prepare("INSERT INTO mysql_admin_query_history 
                (database_name, query, execution_time, affected_rows, user_ip) 
                VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([$database, $query, $execution_time, $affected_rows, $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function getQueryHistory($limit = 50) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->prepare("SELECT * FROM mysql_admin_query_history 
                                  ORDER BY created_at DESC LIMIT ?");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== TABLO BAKIM ARAÇLARI ==========
    public static function optimizeTable($database, $table) {
        try {
            $db = Metin2DB::getDB($database);
            $stmt = $db->query("OPTIMIZE TABLE `$table`");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    public static function repairTable($database, $table) {
        try {
            $db = Metin2DB::getDB($database);
            $stmt = $db->query("REPAIR TABLE `$table`");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    public static function analyzeTable($database, $table) {
        try {
            $db = Metin2DB::getDB($database);
            $stmt = $db->query("ANALYZE TABLE `$table`");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    public static function checkTable($database, $table) {
        try {
            $db = Metin2DB::getDB($database);
            $stmt = $db->query("CHECK TABLE `$table`");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    // ========== YEDEKLEME & GERİ YÜKLEME ==========
    public static function backupDatabase($database, $tables = []) {
        try {
            $db = Metin2DB::getDB($database);
            $backup = "-- MySQL Admin Backup\n-- Database: $database\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
            $backup .= "SET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE=\"NO_AUTO_VALUE_ON_ZERO\";\n\n";
            
            if (empty($tables)) {
                $tables = array_column(Metin2DB::getTables($database), 'TABLE_NAME');
            }
            
            foreach ($tables as $table) {
                // Tablo yapısı
                $stmt = $db->query("SHOW CREATE TABLE `$table`");
                $create = $stmt->fetch();
                $backup .= "\n-- Table structure for table `$table`\n";
                $backup .= "DROP TABLE IF EXISTS `$table`;\n";
                $backup .= $create['Create Table'] . ";\n\n";
                
                // Veriler
                $stmt = $db->query("SELECT * FROM `$table`");
                $rows = $stmt->fetchAll();
                
                if (!empty($rows)) {
                    $backup .= "-- Dumping data for table `$table`\n";
                    foreach ($rows as $row) {
                        $columns = array_keys($row);
                        $values = array_map(function($v) use ($db) {
                            if ($v === null) return 'NULL';
                            return $db->quote($v);
                        }, array_values($row));
                        
                        $backup .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
                    }
                    $backup .= "\n";
                }
            }
            
            $backup .= "SET FOREIGN_KEY_CHECKS=1;\n";
            
            $filename = "backup_{$database}_" . date('Y-m-d_H-i-s') . ".sql";
            file_put_contents("backups/$filename", $backup);
            
            return ['success' => true, 'filename' => $filename, 'size' => strlen($backup)];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function restoreDatabase($database, $sql_file) {
        try {
            $db = Metin2DB::getDB($database);
            $sql = file_get_contents($sql_file);
            
            // Çoklu sorgu desteği
            $db->exec($sql);
            
            return ['success' => true, 'message' => 'Database restored successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // ========== GLOBAL ARAMA & REPLACE ==========
    public static function globalSearch($database, $search_term, $tables = []) {
        $results = [];
        try {
            if (empty($tables)) {
                $tables = array_column(Metin2DB::getTables($database), 'TABLE_NAME');
            }
            
            foreach ($tables as $table) {
                $structure = Metin2DB::getTableStructure($database, $table);
                $text_columns = array_filter($structure, function($col) {
                    return in_array($col['DATA_TYPE'], ['varchar', 'text', 'char', 'longtext']);
                });
                
                if (empty($text_columns)) continue;
                
                $where = [];
                foreach ($text_columns as $col) {
                    $where[] = "`{$col['COLUMN_NAME']}` LIKE :search";
                }
                
                $sql = "SELECT * FROM `$table` WHERE " . implode(' OR ', $where) . " LIMIT 100";
                $stmt = Metin2DB::getDB($database)->prepare($sql);
                $stmt->execute([':search' => "%$search_term%"]);
                $rows = $stmt->fetchAll();
                
                if (!empty($rows)) {
                    $results[$table] = $rows;
                }
            }
            
            return $results;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    public static function globalReplace($database, $search_term, $replace_term, $tables = [], $dry_run = true) {
        $results = [];
        try {
            if (empty($tables)) {
                $tables = array_column(Metin2DB::getTables($database), 'TABLE_NAME');
            }
            
            foreach ($tables as $table) {
                $structure = Metin2DB::getTableStructure($database, $table);
                $text_columns = array_filter($structure, function($col) {
                    return in_array($col['DATA_TYPE'], ['varchar', 'text', 'char', 'longtext']);
                });
                
                $affected = 0;
                foreach ($text_columns as $col) {
                    if ($dry_run) {
                        $sql = "SELECT COUNT(*) as count FROM `$table` 
                                WHERE `{$col['COLUMN_NAME']}` LIKE :search";
                        $stmt = Metin2DB::getDB($database)->prepare($sql);
                        $stmt->execute([':search' => "%$search_term%"]);
                        $count = $stmt->fetch()['count'];
                        $affected += $count;
                    } else {
                        $sql = "UPDATE `$table` 
                                SET `{$col['COLUMN_NAME']}` = REPLACE(`{$col['COLUMN_NAME']}`, :search, :replace)
                                WHERE `{$col['COLUMN_NAME']}` LIKE :search";
                        $stmt = Metin2DB::getDB($database)->prepare($sql);
                        $stmt->execute([
                            ':search' => $search_term,
                            ':replace' => $replace_term,
                            ':search_like' => "%$search_term%"
                        ]);
                        $affected += $stmt->rowCount();
                    }
                }
                
                if ($affected > 0) {
                    $results[$table] = $affected;
                }
            }
            
            return ['success' => true, 'affected' => $results, 'dry_run' => $dry_run];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // ========== ANOMALİ TESPİTİ ==========
    public static function detectAnomalies() {
        $anomalies = [];
        
        try {
            // Çok büyük tablolar (>100MB)
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->query("
                SELECT TABLE_SCHEMA, TABLE_NAME, 
                       ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024, 2) as size_mb
                FROM TABLES 
                WHERE (DATA_LENGTH + INDEX_LENGTH) > 104857600
                ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC
            ");
            $large_tables = $stmt->fetchAll();
            if (!empty($large_tables)) {
                $anomalies['large_tables'] = $large_tables;
            }
            
            // Uzun süredir güncellenmemiş hesaplar (6 ay)
            $db_account = Metin2DB::getDB('account');
            $stmt = $db_account->query("
                SELECT id, login, last_play 
                FROM account 
                WHERE last_play < DATE_SUB(NOW(), INTERVAL 6 MONTH)
                LIMIT 100
            ");
            $inactive_accounts = $stmt->fetchAll();
            if (!empty($inactive_accounts)) {
                $anomalies['inactive_accounts'] = $inactive_accounts;
            }
            
            // Silinmiş account'a ait karakterler
            $db_player = Metin2DB::getDB('player');
            $stmt = $db_player->query("
                SELECT p.id, p.name, p.account_id 
                FROM player p
                LEFT JOIN account.account a ON p.account_id = a.id
                WHERE a.id IS NULL
                LIMIT 100
            ");
            $orphan_players = $stmt->fetchAll();
            if (!empty($orphan_players)) {
                $anomalies['orphan_players'] = $orphan_players;
            }
            
            // İmkansız item miktarları
            $stmt = $db_player->query("
                SELECT i.id, i.owner_id, i.vnum, i.count, p.name as player_name
                FROM item i
                JOIN player p ON i.owner_id = p.id
                WHERE i.count > 1000 OR i.count < 0
                LIMIT 100
            ");
            $suspicious_items = $stmt->fetchAll();
            if (!empty($suspicious_items)) {
                $anomalies['suspicious_items'] = $suspicious_items;
            }
            
            // Çok hızlı level atlama (son 24 saatte 50+ level)
            $stmt = $db_player->query("
                SELECT id, name, level, exp, last_play
                FROM player
                WHERE last_play > DATE_SUB(NOW(), INTERVAL 1 DAY)
                AND level > 50
                ORDER BY level DESC
                LIMIT 50
            ");
            $fast_levelers = $stmt->fetchAll();
            if (!empty($fast_levelers)) {
                $anomalies['fast_levelers'] = $fast_levelers;
            }
            
        } catch (Exception $e) {
            $anomalies['error'] = $e->getMessage();
        }
        
        return $anomalies;
    }
    
    // ========== PRIMARY KEY DÜZELTME ==========
    public static function fixAutoIncrement($database, $table) {
        try {
            $db = Metin2DB::getDB($database);
            
            // Mevcut max ID'yi bul
            $structure = Metin2DB::getTableStructure($database, $table);
            $pk_column = null;
            foreach ($structure as $col) {
                if ($col['EXTRA'] == 'auto_increment') {
                    $pk_column = $col['COLUMN_NAME'];
                    break;
                }
            }
            
            if (!$pk_column) {
                return ['success' => false, 'error' => 'Auto increment column not found'];
            }
            
            $stmt = $db->query("SELECT MAX(`$pk_column`) as max_id FROM `$table`");
            $max_id = $stmt->fetch()['max_id'] ?? 0;
            $next_id = $max_id + 1;
            
            // Auto increment'i düzelt
            $db->exec("ALTER TABLE `$table` AUTO_INCREMENT = $next_id");
            
            return ['success' => true, 'message' => "AUTO_INCREMENT set to $next_id"];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // ========== ÇÖP KUTUSU (SOFT DELETE) ==========
    public static function softDelete($database, $table, $where, $where_params) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $db->exec("CREATE TABLE IF NOT EXISTS mysql_admin_trash (
                id INT AUTO_INCREMENT PRIMARY KEY,
                original_database VARCHAR(64),
                original_table VARCHAR(64),
                original_data JSON,
                deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                deleted_by VARCHAR(100),
                restored_at TIMESTAMP NULL
            )");
            
            // Veriyi çek
            $source_db = Metin2DB::getDB($database);
            $sql = "SELECT * FROM `$table` WHERE $where";
            $stmt = $source_db->prepare($sql);
            $stmt->execute($where_params);
            $data = $stmt->fetchAll();
            
            if (empty($data)) {
                return ['success' => false, 'error' => 'No data found'];
            }
            
            // Çöp kutusuna taşı
            $stmt = $db->prepare("INSERT INTO mysql_admin_trash 
                (original_database, original_table, original_data, deleted_by) 
                VALUES (?, ?, ?, ?)");
            
            foreach ($data as $row) {
                $stmt->execute([
                    $database, 
                    $table, 
                    json_encode($row), 
                    $_SESSION['user'] ?? 'unknown'
                ]);
            }
            
            // Orijinalden sil
            Metin2DB::deleteRecord($database, $table, $where, $where_params);
            
            return ['success' => true, 'deleted_count' => count($data)];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function restoreFromTrash($trash_id) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->prepare("SELECT * FROM mysql_admin_trash WHERE id = ?");
            $stmt->execute([$trash_id]);
            $trash_item = $stmt->fetch();
            
            if (!$trash_item) {
                return ['success' => false, 'error' => 'Item not found in trash'];
            }
            
            $data = json_decode($trash_item['original_data'], true);
            $database = $trash_item['original_database'];
            $table = $trash_item['original_table'];
            
            // Geri yükle
            Metin2DB::insertRecord($database, $table, $data);
            
            // Çöp kutusundan işaretle
            $stmt = $db->prepare("UPDATE mysql_admin_trash SET restored_at = NOW() WHERE id = ?");
            $stmt->execute([$trash_id]);
            
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    public static function getTrashItems($limit = 50) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->prepare("SELECT * FROM mysql_admin_trash 
                                  WHERE restored_at IS NULL 
                                  ORDER BY deleted_at DESC LIMIT ?");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== ANTI-CHEAT ==========
    public static function antiCheatScan() {
        $suspicious = [];
        
        try {
            $db_player = Metin2DB::getDB('player');
            $db_account = Metin2DB::getDB('account');
            
            // Aynı IP'den çok hesap (10+)
            $stmt = $db_account->query("
                SELECT ip, COUNT(*) as account_count, 
                       GROUP_CONCAT(login) as accounts
                FROM account
                WHERE ip IS NOT NULL AND ip != ''
                GROUP BY ip
                HAVING COUNT(*) > 10
                ORDER BY COUNT(*) DESC
                LIMIT 50
            ");
            $multi_accounts = $stmt->fetchAll();
            if (!empty($multi_accounts)) {
                $suspicious['multi_accounts'] = $multi_accounts;
            }
            
            // Çok hızlı level atlama (1 günde 30+ level)
            $stmt = $db_player->query("
                SELECT p.id, p.name, p.level, p.exp, p.last_play,
                       TIMESTAMPDIFF(HOUR, a.create_time, p.last_play) as play_hours
                FROM player p
                JOIN account a ON p.account_id = a.id
                WHERE p.level > 30 
                AND TIMESTAMPDIFF(HOUR, a.create_time, p.last_play) < 24
                LIMIT 50
            ");
            $speed_levelers = $stmt->fetchAll();
            if (!empty($speed_levelers)) {
                $suspicious['speed_levelers'] = $speed_levelers;
            }
            
            // İmkansız item miktarları (>9999)
            $stmt = $db_player->query("
                SELECT i.id, i.owner_id, i.vnum, i.count, p.name as player_name,
                       ip.name as item_name
                FROM item i
                JOIN player p ON i.owner_id = p.id
                LEFT JOIN item_proto ip ON i.vnum = ip.vnum
                WHERE i.count > 9999 OR i.count < 0
                LIMIT 100
            ");
            $impossible_items = $stmt->fetchAll();
            if (!empty($impossible_items)) {
                $suspicious['impossible_items'] = $impossible_items;
            }
            
            // Şüpheli yang miktarı (>2B)
            $stmt = $db_player->query("
                SELECT id, name, gold, level
                FROM player
                WHERE gold > 2000000000 OR gold < 0
                LIMIT 50
            ");
            $suspicious_gold = $stmt->fetchAll();
            if (!empty($suspicious_gold)) {
                $suspicious['suspicious_gold'] = $suspicious_gold;
            }
            
            // GM karakterlerinde şüpheli hareketler
            $db_common = Metin2DB::getDB('common');
            $stmt = $db_common->query("
                SELECT g.mAccount, g.mName, g.mAuthority,
                       p.name as char_name, p.level, p.gold
                FROM gmlist g
                LEFT JOIN player p ON g.mAccount = p.account_id
                WHERE p.gold > 1000000000 OR p.level > 105
            ");
            $gm_abuse = $stmt->fetchAll();
            if (!empty($gm_abuse)) {
                $suspicious['gm_abuse'] = $gm_abuse;
            }
            
        } catch (Exception $e) {
            $suspicious['error'] = $e->getMessage();
        }
        
        return $suspicious;
    }
    
    // ========== WEBHOOK BİLDİRİMLERİ ==========
    public static function sendWebhook($url, $message, $type = 'info') {
        $colors = [
            'info' => 3447003,
            'warning' => 15158332,
            'error' => 15158332,
            'success' => 3066993
        ];
        
        $payload = json_encode([
            'embeds' => [[
                'title' => 'MySQL Admin Bildirimi',
                'description' => $message,
                'color' => $colors[$type] ?? $colors['info'],
                'timestamp' => date('c'),
                'footer' => [
                    'text' => 'Metin2 Admin Panel'
                ]
            ]]
        ]);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        
        return $result !== false;
    }
    
    // ========== SQL SNIPPET KÜTÜPHANESİ ==========
    public static function saveSnippet($name, $query, $description = '') {
        try {
            $db = Metin2DB::getDB('information_schema');
            $db->exec("CREATE TABLE IF NOT EXISTS mysql_admin_snippets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100),
                query TEXT,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            $stmt = $db->prepare("INSERT INTO mysql_admin_snippets (name, query, description) 
                                  VALUES (?, ?, ?)");
            return $stmt->execute([$name, $query, $description]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    public static function getSnippets() {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->query("SELECT * FROM mysql_admin_snippets ORDER BY name");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== BAĞLANTI MONİTÖRÜ ==========
    public static function getConnectionStats() {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->query("SHOW STATUS LIKE 'Threads_%'");
            $threads = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            
            $stmt = $db->query("SHOW PROCESSLIST");
            $processes = $stmt->fetchAll();
            
            return [
                'threads' => $threads,
                'processes' => $processes,
                'active_connections' => count($processes)
            ];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    // ========== KAPASİTE PLANLAMASI ==========
    public static function getCapacityPlanning() {
        try {
            $db = Metin2DB::getDB('information_schema');
            
            // Mevcut boyut
            $stmt = $db->query("
                SELECT TABLE_SCHEMA, 
                       ROUND(SUM(DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024 / 1024, 2) as size_gb
                FROM TABLES
                WHERE TABLE_SCHEMA NOT IN ('information_schema', 'mysql', 'performance_schema', 'sys')
                GROUP BY TABLE_SCHEMA
            ");
            $current_sizes = $stmt->fetchAll();
            
            // Günlük büyüme hızı (son 7 gün)
            $growth_rates = [];
            foreach ($current_sizes as $db_info) {
                $db_name = $db_info['TABLE_SCHEMA'];
                try {
                    $stmt = $db->query("
                        SELECT AVG(growth_rate) as avg_growth
                        FROM (
                            SELECT 
                                DATE(UPDATE_TIME) as date,
                                (MAX(DATA_LENGTH + INDEX_LENGTH) - MIN(DATA_LENGTH + INDEX_LENGTH)) / 1024 / 1024 as growth_rate
                            FROM TABLES
                            WHERE TABLE_SCHEMA = '$db_name'
                            AND UPDATE_TIME > DATE_SUB(NOW(), INTERVAL 7 DAY)
                            GROUP BY DATE(UPDATE_TIME)
                        ) daily_growth
                    ");
                    $growth = $stmt->fetch();
                    if ($growth && $growth['avg_growth'] > 0) {
                        $growth_rates[$db_name] = [
                            'daily_growth_mb' => round($growth['avg_growth'], 2),
                            'monthly_projection_gb' => round($growth['avg_growth'] * 30 / 1024, 2)
                        ];
                    }
                } catch (Exception $e) {}
            }
            
            return [
                'current_sizes' => $current_sizes,
                'growth_rates' => $growth_rates
            ];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    // ========== VERİ SENKRONİZASYONU ==========
    public static function syncTable($source_db, $target_db, $table, $where = '') {
        try {
            $source = Metin2DB::getDB($source_db);
            $target = Metin2DB::getDB($target_db);
            
            // Verileri çek
            $sql = "SELECT * FROM `$table`";
            if ($where) $sql .= " WHERE $where";
            $stmt = $source->query($sql);
            $data = $stmt->fetchAll();
            
            if (empty($data)) {
                return ['success' => true, 'message' => 'No data to sync', 'count' => 0];
            }
            
            // Hedef tabloyu temizle veya birleştir
            $target->exec("TRUNCATE TABLE `$table`");
            
            // Verileri ekle
            $columns = array_keys($data[0]);
            $placeholders = array_fill(0, count($columns), '?');
            $insert_sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) 
                          VALUES (" . implode(', ', $placeholders) . ")";
            $insert_stmt = $target->prepare($insert_sql);
            
            $count = 0;
            foreach ($data as $row) {
                $insert_stmt->execute(array_values($row));
                $count++;
            }
            
            return ['success' => true, 'count' => $count];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    // ========== VERİTABANI KARŞILAŞTIRMA ==========
    public static function compareDatabases($db1, $db2) {
        $differences = [];
        
        try {
            // Tablo karşılaştırması
            $tables1 = Metin2DB::getTables($db1);
            $tables2 = Metin2DB::getTables($db2);
            
            $tables1_names = array_column($tables1, 'TABLE_NAME');
            $tables2_names = array_column($tables2, 'TABLE_NAME');
            
            $only_in_db1 = array_diff($tables1_names, $tables2_names);
            $only_in_db2 = array_diff($tables2_names, $tables1_names);
            
            if (!empty($only_in_db1)) {
                $differences['only_in_db1'] = $only_in_db1;
            }
            if (!empty($only_in_db2)) {
                $differences['only_in_db2'] = $only_in_db2;
            }
            
            // Ortak tabloların yapı karşılaştırması
            $common_tables = array_intersect($tables1_names, $tables2_names);
            foreach ($common_tables as $table) {
                $struct1 = Metin2DB::getTableStructure($db1, $table);
                $struct2 = Metin2DB::getTableStructure($db2, $table);
                
                if ($struct1 != $struct2) {
                    $differences['structure_diff'][$table] = [
                        'db1' => $struct1,
                        'db2' => $struct2
                    ];
                }
            }
            
            return $differences;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


    // ========== OYUNCU TAKİP SİSTEMİ ==========
    
    public static function getPlayerMovementHistory($player_id, $limit = 100) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT * FROM player_movement_log 
                WHERE player_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?
            ");
            $stmt->execute([$player_id, $limit]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getOnlinePlayersWithDetails() {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->query("
                SELECT p.id, p.name, p.level, p.job, p.x, p.y, p.map_index, 
                       p.hp, p.max_hp, p.playtime, p.last_play,
                       a.login as account_login, a.ip as account_ip
                FROM player p
                JOIN account.account a ON p.account_id = a.id
                WHERE p.last_play > DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                ORDER BY p.level DESC
            ");
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getPlayerPartyInfo($player_id) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT p.id, p.name, pm.leader_yn
                FROM party_member pm
                JOIN party_member pm2 ON pm.party_id = pm2.party_id
                JOIN player p ON pm2.player_id = p.id
                WHERE pm.player_id = ? AND pm2.player_id != ?
            ");
            $stmt->execute([$player_id, $player_id]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== EKONOMİ MONİTÖRÜ ==========
    
    public static function getEconomyStats() {
        $stats = [];
        try {
            $db = Metin2DB::getDB('player');
            
            // Toplam yang
            $stmt = $db->query("SELECT SUM(gold) as total FROM player");
            $stats['total_gold'] = $stmt->fetch()['total'] ?? 0;
            
            // Aktif yang
            $stmt = $db->query("
                SELECT SUM(gold) as active 
                FROM player 
                WHERE last_play > DATE_SUB(NOW(), INTERVAL 7 DAY)
            ");
            $stats['active_gold'] = $stmt->fetch()['active'] ?? 0;
            
            // En zenginler
            $stmt = $db->query("
                SELECT id, name, gold, level 
                FROM player 
                ORDER BY gold DESC 
                LIMIT 10
            ");
            $stats['richest'] = $stmt->fetchAll();
            
            // Son transferler
            $stmt = $db->query("
                SELECT * FROM yang_transfer_log 
                WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
                ORDER BY created_at DESC 
                LIMIT 50
            ");
            $stats['recent_transfers'] = $stmt->fetchAll();
            
        } catch (Exception $e) {}
        return $stats;
    }
    
    public static function getSuspiciousTransactions() {
        $suspicious = [];
        try {
            $db = Metin2DB::getDB('player');
            
            // Büyük transferler
            $stmt = $db->query("
                SELECT t.*, s.name as sender, r.name as receiver
                FROM yang_transfer_log t
                JOIN player s ON t.sender_id = s.id
                JOIN player r ON t.receiver_id = r.id
                WHERE t.yang_amount > 100000000
                AND t.created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
                ORDER BY t.yang_amount DESC
                LIMIT 20
            ");
            $suspicious['large'] = $stmt->fetchAll();
            
            // Hızlı transferler (aynı IP)
            $stmt = $db->query("
                SELECT sender_ip, COUNT(*) as count, SUM(yang_amount) as total
                FROM yang_transfer_log
                WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
                GROUP BY sender_ip
                HAVING COUNT(*) > 5
                ORDER BY COUNT(*) DESC
            ");
            $suspicious['rapid'] = $stmt->fetchAll();
            
        } catch (Exception $e) {}
        return $suspicious;
    }
    
    public static function getOfflineShopSales($limit = 50) {
        try {
            $db = Metin2DB::getDB('player');
            $stmt = $db->prepare("
                SELECT s.*, seller.name as seller_name, buyer.name as buyer_name,
                       ip.name as item_name
                FROM offline_shop_sale s
                JOIN player seller ON s.seller_id = seller.id
                LEFT JOIN player buyer ON s.buyer_id = buyer.id
                LEFT JOIN item_proto ip ON s.item_vnum = ip.vnum
                ORDER BY s.sold_at DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    // ========== ER DİYAGRAM ==========
    public static function getERDiagram($database) {
        try {
            $db = Metin2DB::getDB('information_schema');
            
            // Foreign key ilişkileri
            $stmt = $db->prepare("
                SELECT 
                    TABLE_NAME,
                    COLUMN_NAME,
                    REFERENCED_TABLE_NAME,
                    REFERENCED_COLUMN_NAME
                FROM KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ");
            $stmt->execute([$database]);
            $foreign_keys = $stmt->fetchAll();
            
            // Tablolar ve kolonlar
            $tables = [];
            $all_tables = Metin2DB::getTables($database);
            foreach ($all_tables as $table) {
                $structure = Metin2DB::getTableStructure($database, $table['TABLE_NAME']);
                $tables[$table['TABLE_NAME']] = [
                    'columns' => $structure,
                    'primary_key' => array_filter($structure, function($col) {
                        return $col['EXTRA'] == 'auto_increment';
                    })
                ];
            }
            
            return [
                'tables' => $tables,
                'relationships' => $foreign_keys
            ];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    // ========== STORED PROCEDURE YÖNETİMİ ==========
    public static function getProcedures($database) {
        try {
            $db = Metin2DB::getDB('information_schema');
            $stmt = $db->prepare("
                SELECT ROUTINE_NAME, ROUTINE_TYPE, CREATED, LAST_ALTERED
                FROM ROUTINES
                WHERE ROUTINE_SCHEMA = ?
            ");
            $stmt->execute([$database]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            return [];
        }
    }
    
    public static function getProcedureDetail($database, $procedure_name) {
        try {
            $db = Metin2DB::getDB($database);
            $stmt = $db->query("SHOW CREATE PROCEDURE `$procedure_name`");
            return $stmt->fetch();
        } catch (Exception $e) {
            return null;
        }
    }
    
    // ========== CSV/Excel İŞLEMLERİ ==========
    public static function exportToCSV($database, $table, $where = '') {
        try {
            $db = Metin2DB::getDB($database);
            $sql = "SELECT * FROM `$table`";
            if ($where) $sql .= " WHERE $where";
            $stmt = $db->query($sql);
            $data = $stmt->fetchAll();
            
            if (empty($data)) return null;
            
            $output = fopen('php://temp', 'r+');
            
            // Başlıklar
            fputcsv($output, array_keys($data[0]));
            
            // Veriler
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
            
            rewind($output);
            $csv = stream_get_contents($output);
            fclose($output);
            
            return $csv;
        } catch (Exception $e) {
            return null;
        }
    }
    
    public static function importFromCSV($database, $table, $csv_content, $skip_header = true) {
        try {
            $db = Metin2DB::getDB($database);
            $lines = explode("\n", trim($csv_content));
            $count = 0;
            
            $start = $skip_header ? 1 : 0;
            $columns = str_getcsv($lines[0]);
            
            $placeholders = array_fill(0, count($columns), '?');
            $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) 
                   VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = $db->prepare($sql);
            
            for ($i = $start; $i < count($lines); $i++) {
                if (empty(trim($lines[$i]))) continue;
                $row = str_getcsv($lines[$i]);
                $stmt->execute($row);
                $count++;
            }
            
            return ['success' => true, 'count' => $count];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
?>