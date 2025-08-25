<?php
require_once 'config/database.php';

setCorsHeaders();

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    handleError("Database connection failed");
}

try {
    // Get project count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM development_work WHERE status = 'completed'");
    $stmt->execute();
    $projects = $stmt->fetch()['count'];
    
    // Get resolved problems count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM problems WHERE status = 'resolved'");
    $stmt->execute();
    $resolved = $stmt->fetch()['count'];
    
    // Get volunteer count
    $stmt = $db->prepare("SELECT COUNT(*) as count FROM volunteers WHERE status = 'approved'");
    $stmt->execute();
    $volunteers = $stmt->fetch()['count'];
    
    // Calculate beneficiaries (sum from social work)
    $stmt = $db->prepare("SELECT COALESCE(SUM(beneficiaries), 0) as total FROM social_work");
    $stmt->execute();
    $beneficiaries = $stmt->fetch()['total'];
    
    $stats = array(
        'projects' => (int)$projects,
        'beneficiaries' => (int)$beneficiaries,
        'volunteers' => (int)$volunteers,
        'resolved' => (int)$resolved
    );
    
    sendResponse(array("stats" => $stats));
    
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>