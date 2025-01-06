<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $categoryId = $input['category_id'] ?? null;

    if ($categoryId) {
        // Replace with your database connection credentials
        include "../common/conn.php";

        // Check connection
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $$conn->connect_error]);
            exit;
        }

        // Prepare the SQL statement
        $stmt = $conn->prepare('SELECT * from categories where category_id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $categoryId); // 'i' specifies the type as integer
            $stmt->execute();
            $result = $stmt->get_result();

            // Fetch the company details
            if ($result->num_rows > 0) {
                $category = $result->fetch_assoc();
              
                echo json_encode(['success' => true, 'category' => $category]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Company not found.']);
            }

            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to prepare SQL statement.']);
        }

        $conn->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    }
    exit;
}
