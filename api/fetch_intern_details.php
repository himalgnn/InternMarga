<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $internId = $input['intern_id'] ?? null;

    if ($internId) {
        // Replace with your database connection credentials
        include "../common/conn.php";

        // Check connection
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $$conn->connect_error]);
            exit;
        }

        // Prepare the SQL statement
        $stmt = $conn->prepare('SELECT intern_id, email, status, iname, phone, address, profileImage, resume, education, skills FROM users join intern_details on users.id = intern_details.intern_id where intern_id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $internId); // 'i' specifies the type as integer
            $stmt->execute();
            $result = $stmt->get_result();

            // Fetch the intern details
            if ($result->num_rows > 0) {
                $intern = $result->fetch_assoc();
                if($intern['profileImage'] === null){
                    $intern['profileImage'] = '/internmarga/assets/img/internsvg.svg';
                }
                echo json_encode(['success' => true, 'intern' => $intern]);
            } else {
                echo json_encode(['success' => false, 'error' => 'intern not found.']);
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
