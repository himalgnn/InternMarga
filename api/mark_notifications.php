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
$notificationId = $input['notifid'] ?? null;
$validStatuses = ['read', 'unread'];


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
    $updateStmt = $conn->prepare("UPDATE notifications SET status = ? WHERE user_id = ? AND (id = ? OR ? IS NULL)");
    $updateStmt->bind_param('siii', $status, $userId, $notificationId, $notificationId);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update notification status');
    }

    
    // Commit transaction
    $conn->commit();
    sendResponse(true, null, ['message' => 'Notification Status updated successfully']);
    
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