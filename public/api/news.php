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
            $type = $_GET['type'] ?? '';
            
            $where_clause = 'WHERE is_published = 1';
            $params = [];
            
            if (!empty($type)) {
                $where_clause .= ' AND type = ?';
                $params[] = $type;
            }
            
            $stmt = $db->prepare("
                SELECT 
                    id,
                    COALESCE(title_{$lang}, title_en) as title,
                    COALESCE(content_{$lang}, content_en) as content,
                    COALESCE(excerpt_{$lang}, excerpt_en) as excerpt,
                    featured_image as image,
                    date,
                    type,
                    event_date,
                    event_location
                FROM news_events 
                {$where_clause}
                ORDER BY date DESC, created_at DESC 
                LIMIT {$limit}
            ");
            
            $stmt->execute($params);
            $news = $stmt->fetchAll();
            
            sendResponse(array("news" => $news));
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>