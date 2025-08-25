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
            $input = json_decode(file_get_contents('php://input'), true);
            
            $name = $input['name'] ?? '';
            $email = $input['email'] ?? '';
            $mobile = $input['mobile'] ?? '';
            $subject = $input['subject'] ?? '';
            $message = $input['message'] ?? '';
            
            if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                handleError("All required fields must be filled", 400);
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                handleError("Invalid email format", 400);
            }
            
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
            
            $stmt = $db->prepare("
                INSERT INTO contact_messages (name, email, mobile, subject, message, ip_address)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([$name, $email, $mobile, $subject, $message, $ip_address]);
            $message_id = $db->lastInsertId();
            
            // Send email notification to admin (optional)
            // mail('admin@nagarsevak.com', 'New Contact Message: ' . $subject, $message);
            
            sendResponse(array("message_id" => $message_id), "Message sent successfully");
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>