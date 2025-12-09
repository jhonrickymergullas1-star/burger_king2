<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');  // Change to your database username
define('DB_PASS', 'your_password');  // Change to your database password
define('DB_NAME', 'burger_hut_db');  // Change to your database name

class DatabaseConnector {
    private $connection;
    private static $instance = null;

    // Private constructor to prevent direct instantiation
    private function __construct() {
        $this->connect();
    }

    // Get the singleton instance
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new DatabaseConnector();
        }
        return self::$instance;
    }

    // Establish database connection
    private function connect() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->connection = new PDO($dsn, DB_USER, DB_PASS);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            // Test connection
            // echo "Database connected successfully!";
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Get the database connection
    public function getConnection() {
        return $this->connection;
    }

    // Execute a query with parameters
    public function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query failed: " . $e->getMessage());
            return false;
        }
    }

    // Fetch single row
    public function fetchSingle($sql, $params = []) {
        $stmt = $this->executeQuery($sql, $params);
        if ($stmt) {
            return $stmt->fetch();
        }
        return false;
    }

    // Fetch all rows
    public function fetchAll($sql, $params = []) {
        $stmt = $this->executeQuery($sql, $params);
        if ($stmt) {
            return $stmt->fetchAll();
        }
        return false;
    }

    // Get last inserted ID
    public function getLastInsertId() {
        return $this->connection->lastInsertId();
    }

    // Begin transaction
    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }

    // Commit transaction
    public function commit() {
        return $this->connection->commit();
    }

    // Rollback transaction
    public function rollback() {
        return $this->connection->rollBack();
    }

    // Close connection
    public function close() {
        $this->connection = null;
    }
}

// Helper function to get database instance
function getDB() {
    return DatabaseConnector::getInstance();
}

// Test connection (uncomment to test)
// $db = getDB();
// if ($db->getConnection()) {
//     echo "Database connected successfully!";
// }
?>