<?php
/**
 * Database Connection Class - UPDATED
 */

class Database {
    private $host;
    private $user;
    private $pass;
    private $dbname;
    private $connection;
    
    public function __construct() {
        $this->host = DB_HOST;
        $this->user = DB_USER;
        $this->pass = DB_PASS;
        $this->dbname = DB_NAME;
        
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $this->connection = new PDO($dsn, $this->user, $this->pass);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    // Query method returns PDOStatement
    public function query($sql) {
        return $this->connection->prepare($sql);
    }
    
    // Execute with proper parameter binding
    public function execute($stmt, $params = []) {
        foreach ($params as $key => $value) {
            // Determine parameter type
            if (is_int($value)) {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }
        }
        return $stmt->execute();
    }
    
    public function fetchAll($stmt, $params = []) {
        $this->execute($stmt, $params);
        return $stmt->fetchAll();
    }
    
    public function fetch($stmt, $params = []) {
        $this->execute($stmt, $params);
        return $stmt->fetch();
    }
    
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    // New method for LIMIT/OFFSET queries
    public function paginate($sql, $params = [], $limit = 10, $offset = 0) {
        $sql .= " LIMIT :limit OFFSET :offset";
        $stmt = $this->query($sql);
        
        // Bind limit and offset as integers
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        
        // Bind other parameters
        foreach ($params as $key => $value) {
            if (is_int($value)) {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value, PDO::PARAM_STR);
            }
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>