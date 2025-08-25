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
        case 'POST':
            $name = $_POST['name'] ?? '';
            $mobile = $_POST['mobile'] ?? '';
            $address = $_POST['address'] ?? '';
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $preferred_time = $_POST['preferred_time'] ?? null;
            
            if (empty($name) || empty($mobile) || empty($address) || empty($title) || empty($description)) {
                handleError("All required fields must be filled", 400);
            }
            
            // Handle photo upload
            $photo_path = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/problems/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $file_extension;
                $photo_path = $upload_dir . $filename;
                
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)) {
                    $photo_path = null;
                }
            }
            
            $stmt = $db->prepare("
                INSERT INTO problems (name, mobile, address, title, description, photo, preferred_time)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$name, $mobile, $address, $title, $description, $photo_path, $preferred_time]);
            $problem_id = $db->lastInsertId();
            
            // Send WhatsApp notification (you'll need to integrate with WhatsApp API)
            $whatsapp_message = "New problem reported by {$name}: {$title}. Problem ID: {$problem_id}";
            // Add WhatsApp API integration here
            
            sendResponse(array("problem_id" => $problem_id), "Problem submitted successfully");
            break;
            
        case 'GET':
            $status = $_GET['status'] ?? '';
            $limit = $_GET['limit'] ?? 10;
            
            $where_clause = '';
            $params = [];
            
            if (!empty($status)) {
                $where_clause = 'WHERE status = ?';
                $params[] = $status;
            }
            
            $stmt = $db->prepare("
                SELECT id, name, title, status, resolved_date, created_at
                FROM problems 
                {$where_clause}
                ORDER BY created_at DESC 
                LIMIT {$limit}
            ");
            
            $stmt->execute($params);
            $problems = $stmt->fetchAll();
            
            sendResponse(array("problems" => $problems));
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>