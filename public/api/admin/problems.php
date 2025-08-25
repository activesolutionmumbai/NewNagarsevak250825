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

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Get single problem
                $problem_id = $_GET['id'];
                $stmt = $db->prepare("SELECT * FROM problems WHERE id = ?");
                $stmt->execute([$problem_id]);
                $problem = $stmt->fetch();
                
                if (!$problem) {
                    handleError("Problem not found", 404);
                }
                
                sendResponse(array("problem" => $problem));
            } else {
                // Get all problems with optional filters
                $status = $_GET['status'] ?? '';
                $limit = $_GET['limit'] ?? 50;
                $offset = $_GET['offset'] ?? 0;
                
                $where_clause = '';
                $params = [];
                
                if (!empty($status)) {
                    $where_clause = 'WHERE status = ?';
                    $params[] = $status;
                }
                
                $stmt = $db->prepare("
                    SELECT id, name, mobile, address, title, description, status, 
                           preferred_time, created_at, updated_at, resolved_date
                    FROM problems 
                    {$where_clause}
                    ORDER BY created_at DESC 
                    LIMIT {$limit} OFFSET {$offset}
                ");
                
                $stmt->execute($params);
                $problems = $stmt->fetchAll();
                
                sendResponse(array("problems" => $problems));
            }
            break;
            
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            
            $problem_id = $input['id'] ?? 0;
            $status = $input['status'] ?? '';
            $admin_notes = $input['admin_notes'] ?? '';
            
            if (empty($problem_id) || empty($status)) {
                handleError("Problem ID and status are required", 400);
            }
            
            $resolved_date = $status === 'resolved' ? date('Y-m-d H:i:s') : null;
            
            $stmt = $db->prepare("
                UPDATE problems 
                SET status = ?, admin_notes = ?, resolved_date = ?, updated_at = NOW()
                WHERE id = ?
            ");
            
            $stmt->execute([$status, $admin_notes, $resolved_date, $problem_id]);
            
            if ($stmt->rowCount() > 0) {
                sendResponse(array("updated" => true), "Problem updated successfully");
            } else {
                handleError("Problem not found or no changes made", 404);
            }
            break;
            
        case 'DELETE':
            $problem_id = $_GET['id'] ?? 0;
            
            if (empty($problem_id)) {
                handleError("Problem ID is required", 400);
            }
            
            $stmt = $db->prepare("DELETE FROM problems WHERE id = ?");
            $stmt->execute([$problem_id]);
            
            if ($stmt->rowCount() > 0) {
                sendResponse(array("deleted" => true), "Problem deleted successfully");
            } else {
                handleError("Problem not found", 404);
            }
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>