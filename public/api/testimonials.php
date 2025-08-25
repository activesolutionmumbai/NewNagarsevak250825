<?php
require_once 'config/database.php';

setCorsHeaders();

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    handleError("Database connection failed");
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            $lang = $_GET['lang'] ?? 'en';
            $limit = $_GET['limit'] ?? 10;
            
            $stmt = $db->prepare("
                SELECT 
                    id,
                    name,
                    COALESCE(content_{$lang}, content_en) as content,
                    rating,
                    location,
                    photo,
                    designation,
                    created_at
                FROM testimonials 
                WHERE is_approved = 1
                ORDER BY is_featured DESC, created_at DESC 
                LIMIT {$limit}
            ");
            
            $stmt->execute();
            $testimonials = $stmt->fetchAll();
            
            sendResponse(array("testimonials" => $testimonials));
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>