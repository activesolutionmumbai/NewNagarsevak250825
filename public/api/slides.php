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
            $stmt = $db->prepare("
                SELECT id, title_en as title, subtitle_en as subtitle, image, 
                       cta_text_en as cta_text, cta_link, order_index
                FROM hero_slides 
                WHERE is_active = 1 
                ORDER BY order_index ASC, created_at DESC
            ");
            $stmt->execute();
            $slides = $stmt->fetchAll();
            
            sendResponse(array("slides" => $slides));
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>