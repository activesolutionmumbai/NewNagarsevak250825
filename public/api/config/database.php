<?php
// Database configuration for cPanel hosting
class Database {
    private $host = 'localhost';
    private $db_name = 'your_database_name'; // Update with your cPanel database name
    private $username = 'your_db_username'; // Update with your cPanel database username
    private $password = 'your_db_password'; // Update with your cPanel database password
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                )
            );
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}

// CORS headers for frontend integration
function setCorsHeaders() {
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Max-Age: 3600");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

// Error handler
function handleError($message, $code = 500) {
    http_response_code($code);
    echo json_encode(array("error" => $message));
    exit();
}

// Success response
function sendResponse($data, $message = "Success") {
    echo json_encode(array(
        "status" => "success",
        "message" => $message,
        "data" => $data
    ));
}
?>