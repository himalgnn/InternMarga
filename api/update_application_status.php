<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $applicationId = $input['id'] ?? null;
    $status = $input['status'] ?? null;

    if (!$applicationId || !in_array($status, ['Pending', 'Selected', 'Not Selected'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
        exit;
    }

    // Database connection (replace with your DB credentials)
    include "../common/conn.php";

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed']);
        exit;
    }

    // Update query
    $stmt = $conn->prepare("UPDATE applications SET astatus = ? WHERE application_id = ?");
    $stmt->bind_param('si', $status, $applicationId);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database update failed']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
