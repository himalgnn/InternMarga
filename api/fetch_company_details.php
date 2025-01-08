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

        //fetch the number of internships of the company
        $sql = "SELECT count(*) as total_internships FROM vacancies where company_id = $companyId";
        $result = mysqli_query($conn, $sql);
        $totalInternships = 0;
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $totalInternships = $row["total_internships"] ?? null;
        }

        // Prepare the SQL statement
        $stmt = $conn->prepare('
        SELECT company_id, 
            email, 
            status, 
            name, 
            phone, 
            address, 
            website, 
            logo, 
            crn, 
            description 
        FROM users 
        join company_details on users.id = company_details.company_id 
        where company_details.company_id = ?');
        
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
                $company['total_internships'] = $totalInternships;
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
