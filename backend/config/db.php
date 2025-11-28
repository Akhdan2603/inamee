<?php
// backend/config/db.php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    public $conn;

    public function __construct() {
        $this->loadEnv();
    }

    private function loadEnv() {
        $envFile = __DIR__ . '/../.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '#') === 0) continue;
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                putenv("$key=$value");
            }
        }
        
        $this->host = 'sql110.infinityfree.com';
        $this->db_name = 'if0_40543103_db_portfolio';
        $this->username = 'if0_40543103';
        $this->password = 'CIJmP4nFoTu8TA';
        // $this->host = getenv('DB_HOST') ?: 'sql110.infinityfree.com';
        // $this->db_name = getenv('DB_NAME') ?: 'if0_40543103_db_portfolio';
        // $this->username = getenv('DB_USER') ?: 'if0_40543103';
        // $this->password = getenv('DB_PASS') ?: 'CIJmP4nFoTu8TA';
    }

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            // For production, log this instead of showing it
            echo json_encode(["error" => "Connection error: " . $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
