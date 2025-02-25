<?php
// Display errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('ACCESS_ALLOWED', true);
require './validation.php';
$pageTitle = "Edit Vacancy";
require '../common/dashnav.php';
require '../common/sidebar.php';

// Include the database connection file
require '../../common/conn.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Get all categories
$categories = [];
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Fetch company name
$companyId = $_SESSION['id'];
$sql = "SELECT name FROM company_details WHERE company_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $companyId);
$stmt->execute();
$result = $stmt->get_result();
$companyName = $result->fetch_assoc()['name'] ?? null;

// Initialize variables
$vacancyData = [
    'title' => '',
    'vdescription' => '',
    'location' => '',
    'salary_from' => '',
    'salary_to' => '',
    'employment_type' => '',
    'closing_date' => '',
    'requirements' => '',
    'status' => '',
    'category_id' => '',
    'numberof_vacancies' => '',
];
$errors = [];


$success = false;

// Check if editing (GET method with 'id')
if (isset($_GET['id'])) {
    $vacancyId = intval($_GET['id']);
    $sql = "SELECT * FROM vacancies WHERE id = ? AND company_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $vacancyId, $companyId);
    $stmt->execute();
    $result = $stmt->get_result();
    $vacancyData = $result->fetch_assoc();

    // Check if vacancy exists using the get parameter
    if(empty($vacancyData["title"]) && empty($vacancyData["numberof_vacancies"])){
        echo "<script>window.location.href='/internmarga/dashboard/company/vacancies'</script>";
        exit();
    }
    $salary_range = $vacancyData['salary_range'];
    $parts = explode('-', $salary_range);
    $min_salary = $parts[0];
    $max_salary = $parts[1];
    $vacancyData['salary_from'] = $min_salary;
    $vacancyData['salary_to'] = $max_salary;

    $closing = date('Y-m-d', strtotime($vacancyData['closing_date']));
    $vacancyData['closing_date'] = $closing;

    if (!$vacancyData) {
        die("Vacancy not found or unauthorized access.");
    }else{
        $namei = $vacancyData["title"];
        echo "<script>console.log('$namei')</script>";
    }
}else{
    echo "<script>window.location.href='/internmarga/dashboard/company/vacancies'</script>";
    exit();
}

// Handle form submission (POST method)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $vacancyData = array_map('sanitizeInput', $_POST);
    $errors = validateForm($conn, $vacancyData);

    if (empty($errors)) {
            // Edit vacancy
            $sql = "UPDATE vacancies SET 
                title = ?, vdescription = ?, location = ?, salary_range = ?, employment_type = ?, 
                closing_date = ?, requirements = ?, status = ?, category_id = ?, numberof_vacancies = ? 
                WHERE id = ? AND company_id = ?";
            $stmt = $conn->prepare($sql);
            $salaryRange = $vacancyData['salary_from'] . '-' . $vacancyData['salary_to'];
            $stmt->bind_param(
                "ssssssssiiii",
                $vacancyData['title'], $vacancyData['vdescription'], $vacancyData['location'],
                $salaryRange, $vacancyData['employment_type'], $vacancyData['closing_date'],
                $vacancyData['requirements'], $vacancyData['status'], $vacancyData['category_id'],
                $vacancyData['numberof_vacancies'], $vacancyId, $companyId
            );
        
        // Execute query
        if ($stmt->execute()) {
            $success = true;
            $errors['success'] = true;
            if (!isset($_GET['id'])) {
                $vacancyData = array_fill_keys(array_keys($vacancyData), ''); // Clear form for new addition
            }
        } else {
            $errors['database'] = "Database error: " . $stmt->error;
        }
    }
}


// Enhanced Date Validation Function
function validateClosingDate($closingDate) {
    // Validate if closing date is provided
    if (empty($closingDate)) {
        return "Last Date to Apply is required";
    }

    // Convert closing date and today's date to timestamps
    $closingTimestamp = strtotime($closingDate);
    $todayTimestamp = strtotime(date('Y-m-d')); // Current date at midnight

    // Scenarios to check:
    // 1. Invalid date format
    if ($closingTimestamp === false) {
        return "Invalid date format";
    }

    // 2. Date is in the past
    if ($closingTimestamp < $todayTimestamp) {
        return "Last Date to Apply must be in the future";
    }

    // 3. Optional: Set a maximum future date (e.g., not more than 1 year from now)
    $maxFutureTimestamp = strtotime('+1 year');
    if ($closingTimestamp > $maxFutureTimestamp) {
        return "Last Date to Apply cannot be more than one year in the future";
    }

    // If all checks pass, return null (no error)
    return null;
}
function validateForm($conn, $data) {
    $errors = [];

     // Position Validation
     if (empty($data['title'])) {
        $errors['title'] = "Position is required";
    } elseif (strlen($data['title']) > 100) {
        $errors['title'] = "Position cannot exceed 100 characters";
    }elseif(is_numeric($data["title"])){
        $errors['title'] = "Position cannot be numeric.";
    } 

    // Description Validation
    if (empty($data['vdescription'])) {
        $errors['vdescription'] = "Description is required";
    } elseif (strlen($data['vdescription']) < 50) {
        $errors['vdescription'] = "Description must be at least 50 characters long";
    }

    // Location Validation
    if (empty($data['location'])) {
        $errors['location'] = "Location is required";
    }

    // Salary Range Validation
    if (empty($data['salary_from']) || empty($data['salary_to'])) {
        $errors['salary_range'] = "Salary range is required";
    } else {
        // Create salary range string
        $salary_range = $data['salary_from'] . '-' . $data['salary_to'];
    }

    //internship category
    if (empty($data['category_id']) || $data['category_id'] === 'Choose...') {
        $errors['category_id'] = 'Internship category is required';
    }

    // Employment Type Validation
    if (empty($data['employment_type']) || $data['employment_type'] === 'Choose...') {
        $errors['employment_type'] = "Employment type is required";
    }

    // Closing Date Validation
    $closingDateError = validateClosingDate($data['closing_date']);
    if ($closingDateError !== null) {
        $errors['closing_date'] = $closingDateError;
    }

    //number of vacancies validation
    if (empty($data['numberof_vacancies']) || $data['numberof_vacancies'] < 1) {
        $errors['numberof_vacancies'] = "Number of vacancies is required";
    }

    //Minimum salary validation
    if (empty($data["salary_from"]) || $data["salary_from"] < 1) {
        $errors["salary_from"] = "Minimum salary is required";
    }

    //Maximum salary validation
    if (empty($data["salary_to"]) || $data["salary_to"] < 1) {
        $errors["salary_to"] = "Maximum salary is required";
    }

    //if Minimum salary is greater than Maximum salary
    if ($data["salary_from"]>$data["salary_to"]) {
        $errors["salary_to"] = "Maximum salary must be greater than Minimum salary";

    }


    // Requirements Validation
    if (empty($data['requirements'])) {
        $errors['requirements'] = "Education level is required";
    }

    // Status Validation
    if (empty($data["status"])){
        $errors["status"] = "Status is required";
    }
    return $errors;
}


// Sanitization function (from previous script)
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

?>

<div class="content-body" style="min-height: 75vh;">
<div class="container-fluid" style="margin-top: 4.5rem">
        <?php if (isset($errors['success'])): ?>
                 <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-sm relative mb-6' role='alert'>
                     <strong class='font-bold'>Success!</strong>
                     <span class='block sm:inline'>Vacancy edited successfully!</span>
                     <span onclick='return this.parentNode.remove();' class='absolute top-0 bottom-0 right-0 py-3'>
                         <svg class='fill-current h-5 w-6 text-green-500' role='button' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 15 15'><title>Close</title><path d='M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z'/></svg>
                     </span>
                 </div>
            <?php endif; ?>

    <div id="addnewMsg" class="hidden"></div>
    <div class="grid grid-cols-1">
        <div class="w-full">
            <form class="bg-white rounded-lg border border-gray-200" method="post" action="<?php $_SERVER['PHP_SELF']?>">
                <div class="p-4 sm:p-7.5 flex-1" >
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Company Name
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo $companyName; ?>"
                                disabled
                                style="cursor:not-allowed"
                                type="text" 
                                placeholder="Name" 
                                class="w-full px-4 py-2 border border-gray-300 bg-gray-100 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Position
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($vacancyData['title']) ? $vacancyData['title'] : ''; ?>"
                                name="title"
                                type="text" 
                                placeholder="Position" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['title'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['title']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Category
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>
                                <?php foreach($categories as $category): ?>
                                    <?php if($category['category_id'] == $vacancyData['category_id']) :?>
                                        <option selected value="<?php echo $category['category_id'] ?>"><?php echo $category['category_name'] ?></option>
                                        <?php continue?>
                                    <?php endif; ?>
                                    <option value="<?php echo $category['category_id'] ?>"><?php echo $category['category_name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($errors['category_id'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['category_id']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Internship Type
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <select name="employment_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300">
                                <option>Choose...</option>

                                <option value="Part-Time" <?php echo $vacancyData['employment_type']=='Part-Time'? 'selected':''?>>Part-Time</option>
                                <option value="Full-Time" <?php echo $vacancyData['employment_type']=='Full-Time'? 'selected':''?>>Full-Time</option>
                                <option value="Remote" <?php echo $vacancyData['employment_type']=='Remote'? 'selected':''?>>Remote</option>
                            </select>
                            <?php if(isset($errors['employment_type'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['employment_type']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Number of Vacancies
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input
                                value = "<?php echo isset($vacancyData['numberof_vacancies']) ? $vacancyData['numberof_vacancies'] : ''; ?>"
                                name = "numberof_vacancies" 
                                type="number" 
                                placeholder="Vacancies" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['numberof_vacancies'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['numberof_vacancies']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Last Date to Apply
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    value = "<?php echo isset($vacancyData['closing_date']) ? $vacancyData['closing_date'] : ''; ?>"
                                    min="<?php echo date('Y-m-d'); ?>"
                                    name = "closing_date"
                                    type="date" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                                />
                                <?php if(isset($errors['closing_date'])): ?>
                                    <p class="text-red-500 text-sm mt-1"><?php echo $errors['closing_date']; ?></p>
                                <?php endif; ?>

                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Minimum Salary
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($vacancyData['salary_from']) ? $vacancyData['salary_from'] : ''; ?>"
                                name = "salary_from"
                                type="text" 
                                placeholder="NPR" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['salary_from'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['salary_from']; ?></p>
                            <?php endif; ?>

                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Maximum Salary
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($vacancyData['salary_to']) ? $vacancyData['salary_to'] : ''; ?>"
                                name = "salary_to"
                                type="text" 
                                placeholder="NPR" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['salary_to'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['salary_to']; ?></p>
                            <?php endif; ?>
                        </div>
                        
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Location
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($vacancyData['location']) ? $vacancyData['location'] : ''; ?>"
                                name="location"
                                type="text" 
                                placeholder="Enter the desired location for the internship" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['location'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['location']; ?></p>
                            <?php endif; ?>

                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">
                                Education Level
                                <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                            </label>
                            <input 
                                value = "<?php echo isset($vacancyData['requirements']) ? $vacancyData['requirements'] : ''; ?>"
                                name = "requirements"
                                type="text" 
                                placeholder="Required Education Level" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300"
                            >
                            <?php if(isset($errors['requirements'])): ?>
                                <p class="text-red-500 text-sm mt-1"><?php echo $errors['requirements']; ?></p>
                            <?php endif; ?>

                        </div>
                    </div>

                    <div class="mb-4 w-full">
                        <label class="block text-gray-700 mb-2">
                            Description
                            <span class="text-red-500 text-sm align-super ltr:ml-1 rtl:mr-1">*</span>
                        </label>
                        <textarea 
                            value="<?php echo isset($vacancyData['vdescription']) ? $vacancyData['vdescription'] : ''; ?>"
                            name = "vdescription"
                            rows="5" 
                            placeholder="Enter Internship description" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300 resize-y"
                        ><?php echo isset($vacancyData['vdescription']) ? $vacancyData['vdescription'] : ''; ?></textarea>
                    </textarea>
                        <?php if(isset($errors['vdescription'])): ?>
                            <p class="text-red-500 text-sm mt-1"><?php echo $errors['vdescription']; ?></p>
                        <?php endif; ?>

                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-700 mb-2">Status:</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="activeStatus" 
                                    class="form-radio text-blue-500"
                                    value = "Active"
                                    <?php echo ($vacancyData['status']=='Active') ? 'checked':''?>
                                >
                                <label for="activeStatus" class="ml-2 text-gray-700">Active</label>
                            </div>
                            <div class="flex items-center">
                                <input 
                                    type="radio" 
                                    name="status" 
                                    id="inactiveStatus" 
                                    class="form-radio text-blue-500"
                                    value = "Inactive"
                                    <?php echo ($vacancyData['status']=='Inactive') ? 'checked':''?>
                                >
                                <label for="inactiveStatus" class="ml-2 text-gray-700">Inactive</label>
                            </div>
                            <?php if(isset($errors['status'])): ?>
                                 <p class="text-red-500 text-sm mt-1"><?php echo $errors['status']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 px-4 py-6 flex justify-end space-x-4">
                    <button class="px-4 py-2 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition duration-300">
                        <a href="vacancies">Close</a>
                    </button>
                    <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700 transition duration-300">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


<?php require '../common/footer.php' ?>