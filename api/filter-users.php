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
    $userQuery = isset($_POST['userQuery']) ? filter_var($_POST['userQuery'], FILTER_SANITIZE_STRING) : '';
    $from = isset($_POST['from']) ? filter_var($_POST['from'], FILTER_SANITIZE_STRING) : '';
    
    // Determine sort parameters
    $sortColumn = 'users.updated_at';
    $sortOrder = 'DESC';

    $allowedSortTypes = ['newest', 'oldest', 'name-asc', 'name-desc'];
    if (!in_array($sortType, $allowedSortTypes)) {
        $sortType = 'newest'; // Default if invalid
    }

    // Define query based on $from parameter
    if ($from === 'company') {
        // Company query
        $sql = "SELECT company_id, email, status, name, phone, address, website, logo, crn, description, users.created_at as user_created_at 
                FROM users JOIN company_details ON users.id = company_details.company_id";
        
        switch ($sortType) {
            case 'oldest':
                $sortOrder = 'ASC';
                break;
            case 'name-asc':
                $sortColumn = 'company_details.name';
                $sortOrder = 'ASC';
                break;
            case 'name-desc':
                $sortColumn = 'company_details.name';
                $sortOrder = 'DESC';
                break;
        }
    } else {
        // Default intern query
        $sql = "SELECT intern_id, email, status, iname, phone, address, profileImage, resume, education, skills, users.created_at as user_created_at 
                FROM users JOIN intern_details ON users.id = intern_details.intern_id";
        
        switch ($sortType) {
            case 'oldest':
                $sortOrder = 'ASC';
                break;
            case 'name-asc':
                $sortColumn = 'intern_details.iname';
                $sortOrder = 'ASC';
                break;
            case 'name-desc':
                $sortColumn = 'intern_details.iname';
                $sortOrder = 'DESC';
                break;
        }
    }
    
    // Add WHERE clause only if we have filters
    $whereClause = [];
    $params = [];
    $paramTypes = '';

    // Add status filter if provided
    if (!empty($statusType)) {
        $whereClause[] = "status = ?";
        $paramTypes .= 's'; // String
        $params[] = $statusType;
    }

    // Add search filter if provided
    if (!empty($userQuery)) {
        $searchTerm = '%' . $userQuery . '%';
        
        if ($from === 'company') {
            $whereClause[] = "(company_details.name LIKE ? OR users.email LIKE ?)";
        } else {
            $whereClause[] = "(intern_details.iname LIKE ? OR users.email LIKE ?)";
        }
        
        $paramTypes .= 'ss'; // Two string parameters
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    // Combine WHERE clauses if any exist
    if (!empty($whereClause)) {
        $sql .= " WHERE " . implode(" AND ", $whereClause);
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

    // Check for results and build HTML response
    if ($result->num_rows < 1) {
        if ($from === 'company') {
            echo '<tr><td colspan="6" class="text-center pt-2">No Companies Found</td></tr>';
        } else {
            echo '<tr><td colspan="6" class="text-center pt-2">No Interns Found</td></tr>';
        }
    } else {
        $index = 0;
        
        if ($from === 'company') {
            // Company listing output
            while ($company = $result->fetch_assoc()) {
                $formattedDate = date('F j, Y h:i A', strtotime($company['user_created_at']));
                $website = $company['website'];
                
                echo "<tr class='bg-white border-b border-gray-300 hover:bg-gray-50 light:hover:bg-gray-600'>
    <td class='w-4 p-4 text-center'>
        " . ($index + 1) . "
    </td>
    <th scope='row' class='flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white'>
        <img class='w-14 h-14 rounded-lg' src=\"" . ($company['logo'] ? htmlspecialchars($company['logo'], ENT_QUOTES, 'UTF-8') : '/internmarga/assets/img/companysvg.svg') . "\"
                        alt=\"Company Logo\">
        <div class=\"ps-3\">
                        <div class=\"text-base font-semibold\">" . htmlspecialchars($company['name'], ENT_QUOTES, 'UTF-8') . "</div>
                        <div class=\"font-normal text-gray-500\">" . htmlspecialchars($company['email'], ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
    </th>
     <td class='px-6 py-4'>
                        <a class='text-blue-700' href='.$website.' target='_blank'>$website</a>
                        </td>              
    <td class='px-6 py-4'>
        " . $formattedDate . "
    </td>
    <td class='px-6 py-4'>
        <div class='flex items-center'>
            <div id='status-" . $company['company_id'] . "' class='flex items-center'>
                <div class='h-2.5 w-2.5 rounded-full " . ($company['status'] === 'pending' ? 'bg-yellow-500' : ($company['status'] === 'active' ? 'bg-green-500' : ($company['status'] === 'suspended' ? 'bg-red-500':'bg-gray-500'))) . " me-2'></div>
                <span class='capitalize'>" . htmlspecialchars($company['status'], ENT_QUOTES, 'UTF-8') . "</span>
            </div>
        </div>
    </td>
    <td class='px-6 py-4'>
        <button title='View Company' data-id='" . $company['company_id'] . "' class='view-details rounded-full mt-1 cursor-pointer bg-blue-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button'>
            <svg fill='#fff' enable-background='new 0 0 32 32' height='24px' width='20px' id='svg2' version='1.1' viewBox='0 0 32 32' width='32px' xml:space='preserve' xmlns='http://www.w3.org/2000/svg' xmlns:cc='http://creativecommons.org/ns#' xmlns:dc='http://purl.org/dc/elements/1.1/' xmlns:inkscape='http://www.inkscape.org/namespaces/inkscape' xmlns:rdf='http://www.w3.org/1999/02/22-rdf-syntax-ns#' xmlns:sodipodi='http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd' xmlns:svg='http://www.w3.org/2000/svg'><g id='background'><rect fill='none' height='32' width='32'/></g><g id='view'><circle cx='16' cy='16' r='6'/><path d='M16,6C6,6,0,15.938,0,15.938S6,26,16,26s16-10,16-10S26,6,16,6z M16,24c-8.75,0-13.5-8-13.5-8S7.25,8,16,8s13.5,8,13.5,8   S24.75,24,16,24z'/></g></svg>
        </button>
        
        <button title='Approve Company' data-id='" . $company['company_id'] . "' id='approve-btn-" . $company['company_id'] . "' " . (($company['status'] === 'active' || $company['status']==='inactive') ? 'style="display:none;"' : '') . " class='update-status rounded-full mt-1 cursor-pointer bg-green-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button' data-status='active'>
            <svg height='24px' width='18px' version='1.1' id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' 
            viewBox='0 0 344.963 344.963' xml:space='preserve'>
            <g>
                <path style='fill:#fff;' d='M321.847,86.242l-40.026-23.11l-23.104-40.02h-46.213l-40.026-23.11l-40.026,23.11H86.239
                    l-23.11,40.026L23.11,86.242v46.213L0,172.481l23.11,40.026v46.213l40.026,23.11l23.11,40.026h46.213l40.02,23.104l40.026-23.11
                    h46.213l23.11-40.026l40.026-23.11v-46.213l23.11-40.026l-23.11-40.026V86.242H321.847z M156.911,243.075
                    c-3.216,3.216-7.453,4.779-11.671,4.72c-4.219,0.06-8.455-1.504-11.671-4.72l-50.444-50.444c-6.319-6.319-6.319-16.57,0-22.889
                    l13.354-13.354c6.319-6.319,16.57-6.319,22.889,0l25.872,25.872l80.344-80.35c6.319-6.319,16.57-6.319,22.889,0l13.354,13.354
                    c6.319,6.319,6.319,16.57,0,22.889L156.911,243.075z'/>
            </g>
            </svg>
        </button>

        <button title='Reject Company' data-id='" . $company['company_id'] . "' id='reject-btn-" . $company['company_id'] . "' " . (($company['status'] === 'suspended' || $company['status']==='inactive') ? 'style="display:none;"' : '') . " class='update-status rounded-full mt-1 cursor-pointer bg-red-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button' data-status='suspended'>
            <svg fill='#fff' xmlns='http://www.w3.org/2000/svg' x='0px' y='0px' height='24px' width='18px' viewBox='0 0 50 50'>
            <path d='M25,2C12.317,2,2,12.318,2,25s10.317,23,23,23s23-10.318,23-23S37.683,2,25,2z M7,25c0-4.062,1.371-7.8,3.65-10.815 L35.815,39.35C32.8,41.629,29.062,43,25,43C15.075,43,7,34.925,7,25z M39.35,35.815L14.185,10.65C17.2,8.371,20.938,7,25,7 c9.925,0,18,8.075,18,18C43,29.062,41.629,32.8,39.35,35.815z'></path>
            </svg>
        </button>
    </td>
</tr>";

                $index++;
            }
        } else {
            // Intern listing output
            while ($intern = $result->fetch_assoc()) {
                $formattedDate = date('F j, Y h:i A', strtotime($intern['user_created_at']));
                
                echo "<tr class='bg-white border-b border-gray-300 hover:bg-gray-50 light:hover:bg-gray-600'>
    <td class='w-4 p-4 text-center'>
        " . ($index + 1) . "
    </td>
    <th scope='row' class='flex items-center px-6 py-4 text-gray-900 whitespace-nowrap light:text-white'>
        <img class='w-14 h-14 rounded-lg' src=\"" . ($intern['profileImage'] ? htmlspecialchars($intern['profileImage'], ENT_QUOTES, 'UTF-8') : '/internmarga/assets/img/internsvg.svg') . "\"
                        alt=\"Intern Logo\">
        <div class=\"ps-3\">
                        <div class=\"text-base font-semibold\">" . htmlspecialchars($intern['iname'], ENT_QUOTES, 'UTF-8') . "</div>
                        <div class=\"font-normal text-gray-500\">" . htmlspecialchars($intern['email'], ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
    </th>

    <td class='px-6 py-4'>
        " . $formattedDate . "
    </td>
    <td class='px-6 py-4'>
        <div class='flex items-center'>
            <div id='status-" . $intern['intern_id'] . "' class='flex items-center'>
                <div class='h-2.5 w-2.5 rounded-full " . ($intern['status'] === 'pending' ? 'bg-yellow-500' : ($intern['status'] === 'active' ? 'bg-green-500' : ($intern['status'] === 'suspended' ? 'bg-red-500':'bg-gray-500'))) . " me-2'></div>
                <span class='capitalize'>" . htmlspecialchars($intern['status'], ENT_QUOTES, 'UTF-8') . "</span>
            </div>
        </div>
    </td>
    <td class='px-6 py-4'>
        <button title='View Intern' idata-id='" . $intern['intern_id'] . "' class='iview-details rounded-full mt-1 cursor-pointer bg-blue-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-blue-700 focus:shadow-none active:bg-blue-700 hover:bg-blue-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button'>
            <svg fill='#fff' enable-background='new 0 0 32 32' height='24px' width='20px' id='svg2' version='1.1' viewBox='0 0 32 32' width='32px' xml:space='preserve' xmlns='http://www.w3.org/2000/svg' xmlns:cc='http://creativecommons.org/ns#' xmlns:dc='http://purl.org/dc/elements/1.1/' xmlns:inkscape='http://www.inkscape.org/namespaces/inkscape' xmlns:rdf='http://www.w3.org/1999/02/22-rdf-syntax-ns#' xmlns:sodipodi='http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd' xmlns:svg='http://www.w3.org/2000/svg'><g id='background'><rect fill='none' height='32' width='32'/></g><g id='view'><circle cx='16' cy='16' r='6'/><path d='M16,6C6,6,0,15.938,0,15.938S6,26,16,26s16-10,16-10S26,6,16,6z M16,24c-8.75,0-13.5-8-13.5-8S7.25,8,16,8s13.5,8,13.5,8   S24.75,24,16,24z'/></g></svg>
        </button>
        
        <button title='Approve Intern' data-id='" . $intern['intern_id'] . "' id='approve-btn-" . $intern['intern_id'] . "' " . (($intern['status'] === 'active' || $intern['status']==='inactive') ? 'style="display:none;"' : '') . " class='update-status rounded-full mt-1 cursor-pointer bg-green-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-green-700 focus:shadow-none active:bg-green-700 hover:bg-green-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button' data-status='active'>
            <svg height='24px' width='18px' version='1.1' id='Capa_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' 
            viewBox='0 0 344.963 344.963' xml:space='preserve'>
            <g>
                <path style='fill:#fff;' d='M321.847,86.242l-40.026-23.11l-23.104-40.02h-46.213l-40.026-23.11l-40.026,23.11H86.239
                    l-23.11,40.026L23.11,86.242v46.213L0,172.481l23.11,40.026v46.213l40.026,23.11l23.11,40.026h46.213l40.02,23.104l40.026-23.11
                    h46.213l23.11-40.026l40.026-23.11v-46.213l23.11-40.026l-23.11-40.026V86.242H321.847z M156.911,243.075
                    c-3.216,3.216-7.453,4.779-11.671,4.72c-4.219,0.06-8.455-1.504-11.671-4.72l-50.444-50.444c-6.319-6.319-6.319-16.57,0-22.889
                    l13.354-13.354c6.319-6.319,16.57-6.319,22.889,0l25.872,25.872l80.344-80.35c6.319-6.319,16.57-6.319,22.889,0l13.354,13.354
                    c6.319,6.319,6.319,16.57,0,22.889L156.911,243.075z'/>
            </g>
            </svg>
        </button>

        <button title='Reject Intern' data-id='" . $intern['intern_id'] . "' id='reject-btn-" . $intern['intern_id'] . "' " . (($intern['status'] === 'suspended' || $intern['status']==='inactive') ? 'style="display:none;"' : '') . " class='update-status rounded-full mt-1 cursor-pointer bg-red-600 px-2 p-1 border border-transparent text-center text-sm text-white transition-all shadow-xs hover:shadow-lg focus:bg-red-700 focus:shadow-none active:bg-red-700 hover:bg-red-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none' type='button' data-status='suspended'>
            <svg fill='#fff' xmlns='http://www.w3.org/2000/svg' x='0px' y='0px' height='24px' width='18px' viewBox='0 0 50 50'>
            <path d='M25,2C12.317,2,2,12.318,2,25s10.317,23,23,23s23-10.318,23-23S37.683,2,25,2z M7,25c0-4.062,1.371-7.8,3.65-10.815 L35.815,39.35C32.8,41.629,29.062,43,25,43C15.075,43,7,34.925,7,25z M39.35,35.815L14.185,10.65C17.2,8.371,20.938,7,25,7 c9.925,0,18,8.075,18,18C43,29.062,41.629,32.8,39.35,35.815z'></path>
            </svg>
        </button>
    </td>
</tr>";

                $index++;
            }
        }
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    // For XHR text response, provide a simple error message
    echo "<tr><td colspan='6' class='text-center text-red-500'>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</td></tr>";
}
?>