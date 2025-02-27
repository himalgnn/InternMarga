<?php
// No Content-Type header to allow flexible client-side handling

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Only POST is allowed.");
    }

    // Include database connection with error handling
    require_once "../common/conn.php";

    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Database connection failed: " . ($conn->connect_error ?? "Unknown error"));
    }

    // Sanitize and validate input parameters
    $sortType = isset($_POST['sortType']) ? filter_var($_POST['sortType'], FILTER_SANITIZE_STRING) : 'newest';
    $statusType = isset($_POST['statusType']) ? filter_var($_POST['statusType'], FILTER_SANITIZE_STRING) : '';
    $internshipQuery = isset($_POST['internshipQuery']) ? filter_var($_POST['internshipQuery'], FILTER_SANITIZE_STRING) : '';
    $from = isset($_POST['from']) ? filter_var($_POST['from'], FILTER_SANITIZE_STRING) : '';
    $companyId = isset($_POST['companyId']) ? filter_var($_POST['companyId'], FILTER_VALIDATE_INT) : 0;

    // Validate companyId
    if ($companyId <= 0) {
        throw new Exception("Invalid company ID");
    }

    // Determine sort parameters
    $sortColumn = 'a.applied_date';
    $sortOrder = 'DESC';

    $allowedSortTypes = ['newest', 'oldest', 'name-asc', 'name-desc'];
    if (!in_array($sortType, $allowedSortTypes)) {
        $sortType = 'newest'; // Default if invalid
    }

    switch ($sortType) {
        case 'oldest':
            $sortOrder = 'ASC';
            break;
        case 'name-asc':
            $sortColumn = 'id.iname';
            $sortOrder = 'ASC';
            break;
        case 'name-desc':
            $sortColumn = 'id.iname';
            $sortOrder = 'DESC';
            break;
    }

    // Prepare filters with proper parameter binding
    $params = [];
    $paramTypes = '';

    // Base query with placeholders
    $sql = "SELECT *, v.id AS vacancy_id
FROM applications a
JOIN users u ON a.user_id = u.id
JOIN intern_details id ON u.id = id.intern_id
JOIN vacancies v ON a.internship_id = v.id
WHERE v.company_id = ?
AND u.status NOT IN ('suspended', 'pending')";

    // Modify the astatus filter based on whether $from is set
    if (isset($from) && !empty($from)) {
        // If $from is set, we want to show only Interview and Selected statuses
        $sql .= " AND a.astatus NOT IN ('Pending','Not selected')";
    } else {
        // Default behavior - exclude Interview and Selected
        $sql .= " AND a.astatus NOT IN ('Interview', 'Selected')";
    }

    $paramTypes .= 'i'; // Integer for companyId
    $params[] = $companyId;

    // Add status filter if provided
    if (!empty($statusType)) {
        $sql .= " AND a.astatus = ?";
        $paramTypes .= 's'; // String
        $params[] = $statusType;
    }

    // Add search filter if provided
    if (!empty($internshipQuery)) {
        $searchTerm = '%' . $internshipQuery . '%';
        $sql .= " AND (id.iname LIKE ? OR u.email LIKE ? OR v.title LIKE ?)";
        $paramTypes .= 'sss'; // Three string parameters
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    // Add sorting
    $sql .= " ORDER BY $sortColumn $sortOrder";

    // Prepare and execute statement
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }

    if (!empty($params)) {
        $stmt->bind_param($paramTypes, ...$params);
    }

    if (!$stmt->execute()) {
        throw new Exception("Query execution failed: " . $stmt->error);
    }

    $result = $stmt->get_result();

    // Determine the status update class based on whether $from exists
    $statusUpdateClass = (isset($from) && !empty($from)) ? 'update-results-status' : 'update-application-status';

    // Determine the data status based on whether $from exists
    $dataStatus = (isset($from) && !empty($from)) ? 'Selected' : 'Not Selected';


    // Check for results and build HTML response
    if ($result->num_rows < 1) {
        echo '<tr><td colspan="6" class="text-center pt-2">No Internship Applicants Found</td></tr>';
    } else {
        $index = 0;
        while ($intern = $result->fetch_assoc()) {
            // Determine status class
            $statusClass = 'bg-gray-500'; // Default
            if ($intern['astatus'] === 'Pending') {
                $statusClass = 'bg-yellow-500';
            } else if ($intern['astatus'] === 'Interview') {
                $statusClass = 'bg-purple-700';
            } else if ($intern['astatus'] === 'Selected') {
                $statusClass = 'bg-green-500';
            } else if ($intern['astatus'] === 'Not Selected') {
                $statusClass = 'bg-red-500';
            }

            // Show/hide buttons based on status
            $showApproveBtn = $intern['astatus'] !== 'Selected' ? '' : 'style="display:none;"';
            $showRejectBtn = ($intern['astatus'] !== 'Not Selected' && $intern['astatus'] !== 'Selected')? '' : 'style="display:none;"';

            // Make sure the output matches exactly the original HTML structure
            echo "<tr
                class=\"bg-white border-b border-gray-300 light:bg-gray-800 light:border-gray-700 hover:bg-gray-50 light:hover:bg-gray-600\">
                <td class=\"w-4 p-4 text-center\">
                    " . ($index + 1) . "
                </td>
                <th scope=\"row\"
                    class=\"flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white\">
                    <img class=\"w-14 h-14 rounded-lg\"
                        src=\"" . ($intern['profileImage'] ? htmlspecialchars($intern['profileImage'], ENT_QUOTES, 'UTF-8') : '/internmarga/assets/img/internsvg.svg') . "\"
                        alt=\"intern Logo\">
                    <div class=\"ps-3\">
                        <div class=\"text-base font-semibold\">" . htmlspecialchars($intern['iname'], ENT_QUOTES, 'UTF-8') . "</div>
                        <div class=\"font-normal text-gray-500\">" . htmlspecialchars($intern['email'], ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
                </th>
                <td class=\"px-6 py-4\">
                    " . htmlspecialchars($intern['title'], ENT_QUOTES, 'UTF-8') . "
                </td>
                <td class=\"px-6 py-4\">
                    " . date('F j, Y h:i A', strtotime($intern['applied_date'])) . "
                </td>
                <td class=\"px-6 py-4\">
                    <div class=\"flex items-center\">
                        <div id=\"status-" . htmlspecialchars($intern['application_id'], ENT_QUOTES, 'UTF-8') . "\" class=\"flex items-center\">
                            <div
                                class=\"h-2.5 w-2.5 rounded-full cursor-pointer " . $statusClass . " me-2\">
                            </div>
                            <span
                                class=\"capitalize\">" . htmlspecialchars($intern['astatus'].' ('.$intern['remarks'].')', ENT_QUOTES, 'UTF-8') . "</span>
                        </div>
                    </div>
                </td>
                <td class=\"px-6 py-4\">
                    <!-- View Button -->
                    <button title=\"View intern\" idata-id=\"" . htmlspecialchars($intern['user_id'], ENT_QUOTES, 'UTF-8') . "\"
                        class=\"iview-details rounded-full cursor-pointer bg-blue-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none\"
                        type=\"button\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 64 64\">
                            <circle cx=\"32\" cy=\"32\" r=\"28\" fill=\"#3b82f6\" stroke=\"#2563eb\" stroke-width=\"2\" />
                            <!-- Eye symbol -->
                            <g fill=\"white\">
                                <circle cx=\"32\" cy=\"32\" r=\"8\" />
                                <path
                                    d=\"M32,16c-12,0-20,16-20,16s8,16,20,16s20-16,20-16S44,16,32,16z M32,44c-10,0-16-12-16-12s6-12,16-12s16,12,16,12S42,44,32,44z\" />
                            </g>
                        </svg>
                    </button>

                    <!-- Approve Button -->
                    <button data-status=\"$dataStatus\" title=\"Approve Application\"
                        internship-id=\"" . htmlspecialchars($intern['vacancy_id'], ENT_QUOTES, 'UTF-8') . "\" idata-id=\"" . htmlspecialchars($intern['user_id'], ENT_QUOTES, 'UTF-8') . "\"
                        data-id=\"" . htmlspecialchars($intern['application_id'], ENT_QUOTES, 'UTF-8') . "\"
                        id=\"approve-btn-" . htmlspecialchars($intern['application_id'], ENT_QUOTES, 'UTF-8') . "\" " . $showApproveBtn . "
                        class=\"" . $statusUpdateClass . " rounded-full cursor-pointer bg-green-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none\"
                        type=\"button\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 64 64\">
                            <circle cx=\"32\" cy=\"32\" r=\"28\" fill=\"#22c55e\" stroke=\"#16a34a\" stroke-width=\"2\" />
                            <path d=\"M16 34L28 46L48 26\" stroke=\"white\" stroke-width=\"4\" stroke-linecap=\"round\"
                                stroke-linejoin=\"round\" fill=\"none\" />
                        </svg>
                    </button>

                    <!-- Reject Button -->
                    <button data-status=\"Not Selected\" title=\"Reject Application\"
                        internship-id=\"" . htmlspecialchars($intern['vacancy_id'], ENT_QUOTES, 'UTF-8') . "\" idata-id=\"" . htmlspecialchars($intern['user_id'], ENT_QUOTES, 'UTF-8') . "\"
                        data-id=\"" . htmlspecialchars($intern['application_id'], ENT_QUOTES, 'UTF-8') . "\"
                        id=\"reject-btn-" . htmlspecialchars($intern['application_id'], ENT_QUOTES, 'UTF-8') . "\" " . $showRejectBtn . "
                        class=\"" . $statusUpdateClass . " rounded-full cursor-pointer bg-red-600 p-2 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none\"
                        type=\"button\">
                        <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"28\" height=\"28\" viewBox=\"0 0 64 64\">
                            <circle cx=\"32\" cy=\"32\" r=\"28\" fill=\"#dc2626\" stroke=\"#b91c1c\" stroke-width=\"2\" />
                            <!-- X symbol -->
                            <path d=\"M20 20L44 44M44 20L20 44\" stroke=\"white\" stroke-width=\"4\"
                                stroke-linecap=\"round\" stroke-linejoin=\"round\" />
                        </svg>
                    </button>
                </td>
            </tr>";

            $index++;
        }
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // For XHR text response, provide a simple error message
    echo "<tr><td colspan='6' class='text-center text-red-500'>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</td></tr>";
}
?>