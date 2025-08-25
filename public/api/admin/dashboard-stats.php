<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    handleError("Unauthorized", 401);
}

setCorsHeaders();

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    handleError("Database connection failed");
}

try {
    // Get total problems
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM problems");
    $stmt->execute();
    $problems = $stmt->fetch()['count'];
    
    // Get resolved problems
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM problems WHERE status = 'resolved'");
    $stmt->execute();
    $resolved = $stmt->fetch()['count'];
    
    // Get volunteers
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM volunteers WHERE status = 'approved'");
    $stmt->execute();
    $volunteers = $stmt->fetch()['count'];
    
    // Get contact messages
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM contact_messages");
    $stmt->execute();
    $messages = $stmt->fetch()['count'];
    
    $stats = array(
        'problems' => (int)$problems,
        'resolved' => (int)$resolved,
        'volunteers' => (int)$volunteers,
        'messages' => (int)$messages
    );
    
    sendResponse($stats);
    
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>