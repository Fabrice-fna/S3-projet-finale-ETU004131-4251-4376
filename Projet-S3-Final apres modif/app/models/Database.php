<?php
class Database {
    private static $instance = null;
    private $connection;
    
    // Configuration de la base de données
    private $host = 'localhost';
    private $dbname = 'bngrc_dons';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    /**
     * Constructeur privé (Singleton pattern)
     */
    private function __construct() {
        // Try XAMPP socket first
        $socket = '/opt/lampp/var/mysql/mysql.sock';
        if (file_exists($socket)) {
            $this->connection = new mysqli('localhost', 'root', '', '', 0, $socket);
        }
        
        // Try system socket
        if (!isset($this->connection) || $this->connection->connect_error) {
            $socket = '/var/run/mysqld/mysqld.sock';
            if (file_exists($socket)) {
                $this->connection = new mysqli('localhost', 'root', '', '', 0, $socket);
            }
        }
        
        // Try TCP connection
        if (!isset($this->connection) || $this->connection->connect_error) {
            $this->connection = new mysqli('127.0.0.1', 'root', '', 'bngrc_dons');
        }
        
        if ($this->connection->connect_error) {
            error_log("Erreur de connexion à la base de données: " . $this->connection->connect_error);
            throw new Exception("Erreur de connexion à la base de données");
        }
        
        // Select database
        if (!$this->connection->select_db($this->dbname)) {
            // Try to create the database
            $this->connection->query("CREATE DATABASE IF NOT EXISTS {$this->dbname}");
            $this->connection->select_db($this->dbname);
        }
        
        $this->connection->set_charset($this->charset);

        // Ensure minimal schema exists (auto-create if missing)
        $this->connection->query("
            CREATE TABLE IF NOT EXISTS utilisateurs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nom VARCHAR(255) NOT NULL UNIQUE,
                date_derniere_connexion DATETIME NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

    }
    
    /**
     * Obtenir l'instance de la base de données (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Obtenir la connexion mysqli
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Convert PDO named parameters to mysqli positional parameters
     */
    private function convertParams($sql, $params) {
        if (empty($params)) {
            return ['sql' => $sql, 'params' => []];
        }
        
        // Check if using named parameters (:param)
        if (strpos($sql, ':') !== false) {
            $newParams = [];
            foreach ($params as $key => $value) {
                // Remove colon from key if present
                $cleanKey = ltrim($key, ':');
                $newParams[] = $value;
                // Replace :key with ?
                $sql = str_replace(':' . $cleanKey, '?', $sql);
            }
            return ['sql' => $sql, 'params' => $newParams];
        }
        
        return ['sql' => $sql, 'params' => array_values($params)];
    }
    
    /**
     * Préparer une requête avec protection contre les injections SQL
     */
    public function prepare($sql, $params = []) {
        try {
            $converted = $this->convertParams($sql, $params);
            $stmt = $this->connection->prepare($converted['sql']);
            
            if (!$stmt) {
                throw new Exception("Erreur de préparation: " . $this->connection->error);
            }
            
            if (!empty($converted['params'])) {
                $types = '';
                $values = [];
                foreach ($converted['params'] as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                    $values[] = $param;
                }
                
                if ($types) {
                    $stmt->bind_param($types, ...$values);
                }
            }
            
            $stmt->execute();
            return $stmt;
        } catch (Exception $e) {
            error_log("Erreur SQL: " . $e->getMessage() . " - SQL: " . $sql);
            throw new Exception("Erreur lors de l'exécution de la requête: " . $e->getMessage());
        }
    }
    
    /**
     * Exécuter une requête et retourner toutes les lignes
     */
    public function query($sql, $params = []) {
        try {
            if (empty($params)) {
                $result = $this->connection->query($sql);
                if (!$result) {
                    throw new Exception("Erreur SQL: " . $this->connection->error);
                }
                
                $rows = [];
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
                return $rows;
            } else {
                $converted = $this->convertParams($sql, $params);
                $stmt = $this->connection->prepare($converted['sql']);
                
                if (!$stmt) {
                    throw new Exception("Erreur de préparation: " . $this->connection->error);
                }
                
                if (!empty($converted['params'])) {
                    $types = '';
                    $values = [];
                    foreach ($converted['params'] as $param) {
                        if (is_int($param)) {
                            $types .= 'i';
                        } elseif (is_float($param)) {
                            $types .= 'd';
                        } else {
                            $types .= 's';
                        }
                        $values[] = $param;
                    }
                    
                    if ($types) {
                        $stmt->bind_param($types, ...$values);
                    }
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                $rows = [];
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
                return $rows;
            }
        } catch (Exception $e) {
            error_log("Erreur SQL: " . $e->getMessage() . " - SQL: " . $sql);
            throw new Exception("Erreur lors de l'exécution de la requête: " . $e->getMessage());
        }
    }
    
    /**
     * Exécuter une requête et retourner une seule ligne
     */
    public function queryOne($sql, $params = []) {
        try {
            if (empty($params)) {
                $result = $this->connection->query($sql);
                if (!$result) {
                    throw new Exception("Erreur SQL: " . $this->connection->error);
                }
                return $result->fetch_assoc();
            } else {
                $converted = $this->convertParams($sql, $params);
                $stmt = $this->connection->prepare($converted['sql']);
                
                if (!$stmt) {
                    throw new Exception("Erreur de préparation: " . $this->connection->error);
                }
                
                if (!empty($converted['params'])) {
                    $types = '';
                    $values = [];
                    foreach ($converted['params'] as $param) {
                        if (is_int($param)) {
                            $types .= 'i';
                        } elseif (is_float($param)) {
                            $types .= 'd';
                        } else {
                            $types .= 's';
                        }
                        $values[] = $param;
                    }
                    
                    if ($types) {
                        $stmt->bind_param($types, ...$values);
                    }
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                return $result->fetch_assoc();
            }
        } catch (Exception $e) {
            error_log("Erreur SQL: " . $e->getMessage() . " - SQL: " . $sql);
            throw new Exception("Erreur lors de l'exécution de la requête: " . $e->getMessage());
        }
    }
    
    /**
     * Obtenir le dernier ID inséré
     */
    public function lastInsertId() {
        return $this->connection->insert_id;
    }
    
    /**
     * Démarrer une transaction
     */
    public function beginTransaction() {
        return $this->connection->begin_transaction();
    }
    
    /**
     * Valider une transaction
     */
    public function commit() {
        return $this->connection->commit();
    }
    
    /**
     * Annuler une transaction
     */
    public function rollBack() {
        return $this->connection->rollback();
    }
    
    /**
     * Empêcher le clonage (Singleton)
     */
    private function __clone() {}
    
    /**
     * Empêcher la désérialisation (Singleton)
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
