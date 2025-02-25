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

$internId = $input['intern_id'] ?? null;
$applicationId = $input['id'] ?? null;
$internshipId = $input['internship_id'] ?? null;
$status = $input['status'] ?? null;
$validStatuses = ['Pending', 'Interview','Selected', 'Not Selected'];
$interviewDate = $input['interview_date'] ?? null;

// Validate required fields
if (!$internId || !$applicationId || !$status) {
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

    // Fetch internship details
    $sql = "SELECT cd.name as company_name, cd.phone as company_phone, v.title as vacancy_title
            FROM applications a
            JOIN vacancies v ON a.internship_id = v.id
            JOIN company_details cd ON v.company_id = cd.company_id 
            WHERE a.internship_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $internshipId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Application not found');
    }
    
    $internshipDetails = $result->fetch_assoc();
    
    // Update application status
    $updateStmt = $conn->prepare("UPDATE applications SET astatus = ?, remarks = ? WHERE application_id = ?");
    $updateStmt->bind_param('ssi', $status,$interviewDate, $applicationId);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update application status');
    }
    
    // Insert notification if status is Interview, Selected or Not Selected
    if ($status !== 'Pending') {
        $notificationMessage = $status === 'Interview' 
            ? "You're invited for an interview for the position: <b>{$internshipDetails['vacancy_title']}</b> at <b>{$internshipDetails['company_name']}</b><br><br> Interview Date: <b>{$interviewDate}</b><br>Company Phone Number: {$internshipDetails['company_phone']} <br>Please bring the necessary documents. For more details please contact the company."
            : ($status === 'Selected' ? "Congratulations, you're selected as an intern for the position : <b>{$internshipDetails['vacancy_title']}</b> at <b>{$internshipDetails['company_name']}. Please contact the company for your joining date!</b>"
            : "Sorry, You're <b>not selected</b> as an intern at: {$internshipDetails['company_name']} for the position: {$internshipDetails['vacancy_title']}");
            
        $notifyStmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
        $notifyStmt->bind_param("iss", $internId, $notificationMessage, $status);
        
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