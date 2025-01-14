<?php
header('Content-Type: application/json');

// Include database connection
require_once "../common/conn.php";

// Function to send JSON response
function sendResponse($success, $error = null, $data = null) {
    $response = ['success' => $success];
    if ($error) $response['error'] = $error;
    if ($data) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method');
}

// Parse and validate input
$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    sendResponse(false, 'Invalid JSON payload');
}

$userId = $input['id'] ?? null;
$status = $input['status'] ?? null;
$validStatuses = ['pending', 'active', 'suspended'];

// Validate required fields
if (!$userId || !$status) {
    sendResponse(false, 'Missing required fields');
}

// Validate status value
if (!in_array($status, $validStatuses)) {
    sendResponse(false, 'Invalid status value');
}

try {
    // Check database connection
    if ($conn->connect_error) {
        throw new Exception('Database connection failed');
    }

    // Start transaction
    $conn->begin_transaction();
    
    // Update application status
    $updateStmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $updateStmt->bind_param('si', $status, $userId);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update user status');
    }
    
    // Insert notification if status is made active or suspended
    if ($status !== 'Pending') {
        $notificationMessage = $status === 'active' 
            ? "Your account has been approved by admin. You can perform all the actions now."
            : "Your account has been suspended by admin. Please contact support for more information.";
            
        $notifyStmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
        $notifyStmt->bind_param("iss", $userId, $notificationMessage, $status);
        
        if (!$notifyStmt->execute()) {
            throw new Exception('Failed to create notification');
        }
    }
    
    // Commit transaction
    $conn->commit();
    sendResponse(true, null, ['message' => 'Status updated successfully']);
    
} catch (Exception $e) {
    // Rollback transaction on error
    if ($conn->connect_error === false) {
        $conn->rollback();
    }
    sendResponse(false, $e->getMessage());
    
} finally {
    // Close all statements and connection
    if (isset($stmt)) $stmt->close();
    if (isset($updateStmt)) $updateStmt->close();
    if (isset($notifyStmt)) $notifyStmt->close();
    if (isset($conn)) $conn->close();
}