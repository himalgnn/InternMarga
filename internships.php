<?php
require 'common/conn.php';

// Initialize variables
$data = [];
$searchQuery = '';
$errorMessage = '';
$totalResults = 0;

// Sanitize and validate search input
if (isset($_GET["search_query"]) && !empty(trim($_GET["search_query"]))) {
    // Sanitize input to prevent SQL injection
    $searchQuery = mysqli_real_escape_string($conn, trim($_GET["search_query"]));
    
    // Improved search query with more flexible matching across multiple fields
    $sql = "SELECT v.*, c.name AS company_name 
    FROM vacancies v 
    JOIN company_details c ON v.company_id = c.company_id
    JOIN users u ON c.company_id = u.id
    WHERE u.status NOT IN ('suspended', 'pending', 'inactive') 
    AND (
        v.title LIKE ? 
        OR c.name LIKE ? 
        OR v.location LIKE ? 
        OR v.vdescription LIKE ?
    )
    AND v.status = 'active'
    AND v.closing_date >= CURDATE()
    ORDER BY v.posted_date DESC
    ;

    ";

    
    // Prepare statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, $sql);
    
    // Create search pattern with wildcards
    $searchPattern = "%{$searchQuery}%";
    
    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ssss", $searchPattern, $searchPattern, $searchPattern, $searchPattern);
    
    // Execute prepared statement
    mysqli_stmt_execute($stmt);
    
    // Get results
    $result = mysqli_stmt_get_result($stmt);
    
    // Count total results
    $totalResults = mysqli_num_rows($result);
    
    // Fetch results
    if ($totalResults > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    } else {
        $errorMessage = "No internships found matching your search.";
    }
    
    // Close statement
    mysqli_stmt_close($stmt);
} else {

    // If no search query, once fetch all vacancies and Check if any vacancies have expired and update their status accordingly
    $sql = "SELECT id,closing_date from vacancies";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $checkStatusId = $row['id'];
            if($row['closing_date'] <= date("Y-m-d H:i:s")){
                $sql = "UPDATE vacancies SET status = 'Inactive' WHERE id = $checkStatusId";
                mysqli_query($conn, $sql);
            }
        }
    }
    // If no search query, fetch all vacancies which are active and not expired
    $sql = "SELECT v.*, c.name AS company_name 
            FROM vacancies v 
            JOIN company_details c ON v.company_id = c.company_id
            JOIN users u ON c.company_id = u.id
            WHERE u.status NOT IN ('suspended', 'pending', 'inactive') 
            AND v.status = 'active'
            ORDER BY v.posted_date DESC
            ";

    
    $result = mysqli_query($conn, $sql);
    
    // Count total results
    $totalResults = mysqli_num_rows($result);
    
    if ($totalResults > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    } else {
        $errorMessage = "No internships available.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship View</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/output.css">
</head>
<body>
    <!-- Navbar -->
    <?php require 'common/navbar.php'; ?>

    <div class="content-body" style="min-height: 75vh;">
        <div class="container-fluid container mx-auto px-4 py-8">
            <div class="flex flex-wrap items-center bg-white rounded-3xl p-2 mb-6">
                <div class="w-full flex items-center justify-center md:flex max-lg:pt-2 max-lg:border-t border-gray-200 pe-0">
                    <form class="relative flex flex-wrap items-stretch w-3/4 ltr:ml-4 rtl:mr-4 max-lg:ml-0" action="" method="get">
                        <input 
                            name="search_query" 
                            type="text" 
                            class="flex-grow py-2 px-10 h-11 text-gray-800 outline-hidden border rounded-l-full" 
                            placeholder="Search internships by title, company, location, or description..." 
                            autocomplete="off" 
                            style="border-top-left-radius: 9999px;border-bottom-left-radius: 9999px;padding-left: 20px" 
                            autofocus
                            value="<?php echo htmlspecialchars($searchQuery); ?>"
                        >
                        <button 
                            type="submit" 
                            class="py-2.5 px-5 rounded-r-full bg-red-600 text-white border border-red-600 duration-300 hover:bg-red-700 text-sm font-medium inline-flex items-center"
                        >
                            Search<i class="ml-2 inline-block"></i>
                        </button>
                    </form>
                </div>
            </div>

            <?php if (!empty($searchQuery)): ?>
                <div class="text-center text-gray-600 mb-4">
                    <?php echo "Found {$totalResults} " . ($totalResults == 1 ? 'internship' : 'internships') . " matching: \"" . htmlspecialchars($searchQuery) . "\""; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMessage)): ?>
                <div class="text-center text-gray-600 mt-8">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>
            <div class="px-10 pt-10">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php foreach ($data as $row): ?>
                        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow-sm duration-300" style="border: 1px solid #e0e0e0;">
                            <div class="p-4 sm:p-7.5 text-center">
                                <div class="w-14 h-14 mx-auto mb-4">
                                    <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 71 71">
                                    <g transform="translate(-457 -443)">
                                    <rect width="71" height="71" rx="12" transform="translate(457 443)" fill="#c5c5c5"></rect>
                                    <g transform="translate(457 443)">
                                        <rect width="71" height="71" rx="12" fill="#2769ee"></rect>
                                        <circle cx="33" cy="38" r="18" fill="#fff"></circle>
                                        <circle cx="54" cy="33" r="11" fill="#ffe70c" style="mix-blend-mode: multiply;isolation: isolate"></circle>
                                    </g>
                                </g>
                                    </svg>
                                </div>
                                <h5 class="mb-1 text-lg font-semibold">
                                    <a href="/internmarga/internship-view?id=<?php echo htmlspecialchars($row['id']); ?>">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </a>
                                </h5>
                                <p class="text-primary text-xs text-blue-600 mb-2">
                                    <?php echo htmlspecialchars($row['company_name']); ?>
                                </p>
                                <div class="pt-2 space-y-1">
                                    <p class="text-gray-700">
                                        <i class="fas fa-map-marker-alt mr-2"></i>
                                        <?php echo htmlspecialchars($row['location']); ?>
                                    </p>
                                    <p class="text-gray-700">
                                        <i class="fas fa-comments-dollar mr-2"></i>
                                        <?php 
                                        $salary_range = $row['salary_range'];
                                        $parts = explode('-', $salary_range);
                                        $min_salary = $parts[0];
                                        $max_salary = $parts[1];
                                        echo 'NPR ' . htmlspecialchars($min_salary) . ' - NPR ' . htmlspecialchars($max_salary);
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php require 'common/footer.php' ?>
</body>
</html>