<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $companyId = $input['company_id'] ?? null;

    if ($companyId) {
        // Replace with your database connection credentials
        include "../common/conn.php";

        // Check connection
        if ($conn->connect_error) {
            echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $$conn->connect_error]);
            exit;
        }

        // Prepare the SQL statement
        $stmt = $conn->prepare('SELECT company_id, email, status, name, phone, address, website, logo, crn, description FROM users join company_details on users.id = company_details.company_id where company_id = ?');
        if ($stmt) {
            $stmt->bind_param('i', $companyId); // 'i' specifies the type as integer
            $stmt->execute();
            $result = $stmt->get_result();

            // Fetch the company details
            if ($result->num_rows > 0) {
                $company = $result->fetch_assoc();
                if($company['logo'] === null){
                    $company['logo'] = '/internmarga/assets/img/companysvg.svg';
                }
                echo json_encode(['success' => true, 'company' => $company]);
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
